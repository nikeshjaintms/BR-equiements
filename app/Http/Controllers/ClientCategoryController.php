<?php

namespace App\Http\Controllers;

use App\Models\ClientCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientCategories = ClientCategory::all();
        return view('admin.display_client_categories', compact('clientCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_client_categories');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255|unique:client_categories,category_name',
        ], [
            'category_name.required' => 'Please enter the industry sector name.',
            'category_name.unique' => 'This industry sector name already exists.',
        ]);
  
        $clientCategory = new ClientCategory();
        $clientCategory->category_name = trim($validated['category_name']);
        $clientCategory->slug = Str::slug($validated['category_name']);
        $clientCategory->save();
     
        return redirect()->route('client_categories.index')->with('success', 'Industry sector added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClientCategory $clientCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClientCategory $clientCategory)
    {
        return view('admin.edit_client_categories', compact('clientCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientCategory $clientCategory)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255|unique:client_categories,category_name,' . $clientCategory->id,
        ], [
            'category_name.required' => 'Please enter the industry sector name.',
            'category_name.unique' => 'Another sector with this name already exists.',
        ]);

        $clientCategory->category_name = trim($validated['category_name']);
        $clientCategory->slug = Str::slug($validated['category_name']);
        $clientCategory->save();
     
        return redirect()->route('client_categories.index')->with('success', 'Industry sector updated successfully.');
    }

    /**
     * Remove the specified resource from storage.  
     */
    public function destroy(ClientCategory $clientCategory)
    {
        $clientCategory->delete();
        return redirect()->route('client_categories.index')->with('danger', 'Industry sector deleted successfully.');
    }
}
