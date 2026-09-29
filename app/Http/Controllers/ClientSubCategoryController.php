<?php

namespace App\Http\Controllers;

use App\Models\ClientSubCategory;
use App\Models\ClientCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientSubCategories = ClientSubCategory::with('getCategory')->get();
        return view('admin.display_client_sub_categories', compact('clientSubCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientCategories = ClientCategory::all();
        return view('admin.add_client_sub_categories', compact('clientCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|exists:client_categories,id',
            'sub_category' => 'required|string|max:255',
        ], [
            'category.required' => 'Please select the parent industry sector.',
            'category.exists' => 'The selected industry sector is invalid.',
            'sub_category.required' => 'Please enter the regional cluster / zone name.',
        ]);
  
        $subCategory = new ClientSubCategory();
        $subCategory->category_id = $validated['category'];
        $subCategory->sub_category = trim($validated['sub_category']);
        $subCategory->slug = Str::slug($validated['sub_category']);
        $subCategory->save();
     
        return redirect()->route('client_sub_categories.index')->with('success', 'Industrial cluster added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClientSubCategory $clientSubCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClientSubCategory $clientSubCategory)
    {
        $clientCategories = ClientCategory::all();
        return view('admin.edit_client_sub_categories', compact('clientSubCategory', 'clientCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientSubCategory $clientSubCategory)
    {
        $validated = $request->validate([
            'category' => 'required|exists:client_categories,id',
            'sub_category' => 'required|string|max:255',
        ], [
            'category.required' => 'Please select the parent industry sector.',
            'category.exists' => 'The selected industry sector is invalid.',
            'sub_category.required' => 'Please enter the regional cluster / zone name.',
        ]);

        $clientSubCategory->category_id = $validated['category'];
        $clientSubCategory->sub_category = trim($validated['sub_category']);
        $clientSubCategory->slug = Str::slug($validated['sub_category']);
        $clientSubCategory->save();
     
        return redirect()->route('client_sub_categories.index')->with('success', 'Industrial cluster updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClientSubCategory $clientSubCategory)
    {
        $clientSubCategory->delete();
        return redirect()->route('client_sub_categories.index')->with('danger', 'Industrial cluster deleted successfully.');
    }
}
