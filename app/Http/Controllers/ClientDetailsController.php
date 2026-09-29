<?php

namespace App\Http\Controllers;

use App\Models\ClientDetails;
use App\Models\ClientCategory;
use App\Models\ClientSubCategory;
use Illuminate\Http\Request;

class ClientDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientDetails = ClientDetails::with(['getCategory', 'getSubcategory'])->get();
        return view('admin.display_client_details', compact('clientDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientCategories = ClientCategory::all();
        $clientSubCategories = ClientSubCategory::all();
        return view('admin.add_client_details', compact('clientCategories', 'clientSubCategories'));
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
        $validated = $request->validate([
            'category' => 'required|exists:client_categories,id',
            'sub_category' => 'required|exists:client_sub_categories,id',
            'logo_name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ], [
            'category.required' => 'Please select the industry sector.',
            'category.exists' => 'The selected industry sector is invalid.',
            'sub_category.required' => 'Please select the regional cluster zone.',
            'sub_category.exists' => 'The selected regional cluster is invalid.',
            'logo_name.required' => 'Please enter the client / enterprise name.',
            'image.required' => 'Please upload a client logo image.',
            'image.image' => 'The uploaded file must be an image (PNG, JPG, SVG, WebP).',
            'image.max' => 'The logo file size must not exceed 5MB.',
        ]);

        $imgName = 'p_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('clients/'), $imgName);

        $client = new ClientDetails();
        $client->category = $validated['category'];
        $client->sub_category = $validated['sub_category'];
        $client->logo_name = trim($validated['logo_name']);
        $client->image = $imgName;
        $client->save();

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
        $clientCategories = ClientCategory::all();
        $clientSubCategories = ClientSubCategory::where('category_id', $clientDetail->category)->get();
        return view('admin.edit_client_details', compact('clientDetail', 'clientCategories', 'clientSubCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientDetails $clientDetail)
    {
        $validated = $request->validate([
            'category' => 'required|exists:client_categories,id',
            'sub_category' => 'required|exists:client_sub_categories,id',
            'logo_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ], [
            'category.required' => 'Please select the industry sector.',
            'category.exists' => 'The selected industry sector is invalid.',
            'sub_category.required' => 'Please select the regional cluster zone.',
            'sub_category.exists' => 'The selected regional cluster is invalid.',
            'logo_name.required' => 'Please enter the client / enterprise name.',
            'image.image' => 'The uploaded file must be an image (PNG, JPG, SVG, WebP).',
            'image.max' => 'The logo file size must not exceed 5MB.',
        ]);

        $clientDetail->category = $validated['category'];
        $clientDetail->sub_category = $validated['sub_category'];
        $clientDetail->logo_name = trim($validated['logo_name']);

        if ($request->hasFile('image')) {
            $existingImage = $clientDetail->image;
            $imgName = 'p_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('clients/'), $imgName);
            $clientDetail->image = $imgName;

            if (!empty($existingImage) && file_exists(public_path("clients/$existingImage"))) {
                @unlink(public_path("clients/$existingImage"));
            }
        }

        $clientDetail->save();

        return redirect()->route('client_details.index')->with('success', 'Client details updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClientDetails $clientDetail)
    {
        $existingImage = $clientDetail->image;
        if (!empty($existingImage) && file_exists(public_path("clients/$existingImage"))) {
            @unlink(public_path("clients/$existingImage"));
        }

        $clientDetail->delete();
        return redirect()->route('client_details.index')->with('danger', 'Client details deleted successfully.');
    }
}
