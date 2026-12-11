<?php

namespace App\Http\Controllers;

use App\Models\ClientCategory;
use App\Models\ClientDetails;
use App\Models\ClientSubCategory;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class ClientDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientDetails = ClientDetails::with(['getCategory', 'getSubcategory', 'subCategories'])->latest('id')->get();
        return view('admin.display_client_details', compact('clientDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientCategories = ClientCategory::all();
        $subCategoriesByCategory = $this->groupedSubCategories();
        return view('admin.add_client_details', compact('clientCategories', 'subCategoriesByCategory'));
    }

    public function getSubcategories(ClientCategory $category)
    {
        $clientSubCategories = $category->getSubcategory()->pluck('sub_category', 'id');
        return response()->json($clientSubCategories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateClient($request, true);
        $validCityIds = $this->filterCityIdsForCategory((int) $validated['category'], $validated['sub_categories']);

        if (empty($validCityIds)) {
            return back()->withInput()->withErrors([
                'sub_categories' => 'Please select at least one valid city for the chosen industry sector.',
            ]);
        }

        $client = new ClientDetails();
        $client->category = (int) $validated['category'];
        $client->sub_category = $validCityIds[0];
        $client->logo_name = trim($validated['logo_name']);
        $client->image = $this->storeLogoFile($request->file('image'));
        $client->save();

        $client->subCategories()->sync($validCityIds);

        return redirect()->route('client_details.index')->with('success', 'Client logo added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClientDetails $clientDetails)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, ClientDetails $clientDetail)
    {
        $clientDetail->load('subCategories');
        $clientCategories = ClientCategory::all();
        $subCategoriesByCategory = $this->groupedSubCategories();
        return view('admin.edit_client_details', compact('clientDetail', 'clientCategories', 'subCategoriesByCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientDetails $clientDetail)
    {
        $validated = $this->validateClient($request, false);
        $validCityIds = $this->filterCityIdsForCategory((int) $validated['category'], $validated['sub_categories']);

        if (empty($validCityIds)) {
            return back()->withInput()->withErrors([
                'sub_categories' => 'Please select at least one valid city for the chosen industry sector.',
            ]);
        }

        $clientDetail->category = (int) $validated['category'];
        $clientDetail->sub_category = $validCityIds[0];
        $clientDetail->logo_name = trim($validated['logo_name']);

        if ($request->hasFile('image')) {
            $existingImage = $clientDetail->image;
            $clientDetail->image = $this->storeLogoFile($request->file('image'));
            $this->deleteUnusedLogo($existingImage, $clientDetail->id);
        }

        $clientDetail->save();
        $clientDetail->subCategories()->sync($validCityIds);

        return redirect()->route('client_details.index')->with('success', 'Client details updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClientDetails $clientDetail)
    {
        $this->deleteUnusedLogo($clientDetail->image, $clientDetail->id);
        $clientDetail->delete();

        return redirect()->route('client_details.index')->with('danger', 'Client details deleted successfully.');
    }

    private function groupedSubCategories()
    {
        return ClientSubCategory::orderBy('sub_category')
            ->get()
            ->groupBy('category_id')
            ->map(function ($items) {
                return $items->map(function ($sub) {
                    return [
                        'id' => (int) $sub->id,
                        'name' => $sub->sub_category,
                    ];
                })->values();
            });
    }

    private function validateClient(Request $request, bool $imageRequired): array
    {
        if (!$request->has('sub_categories') && $request->filled('sub_category')) {
            $request->merge(['sub_categories' => [$request->input('sub_category')]]);
        }

        return $request->validate([
            'category' => 'required|exists:client_categories,id',
            'sub_categories' => 'required|array|min:1',
            'sub_categories.*' => 'integer|exists:client_sub_categories,id',
            'logo_name' => 'required|string|max:255',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ], [
            'category.required' => 'Please select the industry sector.',
            'category.exists' => 'The selected industry sector is invalid.',
            'sub_categories.required' => 'Please select at least one city / regional cluster.',
            'sub_categories.min' => 'Please select at least one city / regional cluster.',
            'logo_name.required' => 'Please enter the client / enterprise name.',
            'image.required' => 'Please upload a client logo image.',
            'image.image' => 'The uploaded file must be an image (PNG, JPG, SVG, WebP).',
            'image.max' => 'The logo file size must not exceed 5MB.',
        ]);
    }

    private function filterCityIdsForCategory(int $categoryId, array $rawCityIds): array
    {
        $ids = array_values(array_unique(array_map('intval', $rawCityIds)));
        if (empty($ids)) {
            return [];
        }

        return ClientSubCategory::where('category_id', $categoryId)
            ->whereIn('id', $ids)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();
    }

    private function storeLogoFile(UploadedFile $file): string
    {
        $dir = public_path('clients');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $imgName = 'p_' . time() . '_' . rand(1000, 9999) . '.' . $file->extension();
        $file->move($dir, $imgName);

        return $imgName;
    }

    private function deleteUnusedLogo(?string $fileName, int $ignoreId): void
    {
        if (empty($fileName)) {
            return;
        }

        $stillUsed = ClientDetails::where('id', '!=', $ignoreId)->where('image', $fileName)->exists();
        if ($stillUsed) {
            return;
        }

        $path = public_path('clients/' . $fileName);
        if (file_exists($path)) {
            @unlink($path);
        }
    }
}
