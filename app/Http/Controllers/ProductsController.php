<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Products;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::all();
        return view('admin.display_product', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_product');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255|unique:products,product_name',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
        ], [
            'product_name.required' => 'Please enter the product name.',
            'product_name.unique' => 'A product with this name already exists in the catalog.',
        ]);
  
        $product = new Products();
        $product->product_name = trim($validated['product_name']);
        $product->slug = Str::slug($validated['product_name']);
        $product->description = $validated['description'] ?? null;
        $product->meta_title = $validated['meta_title'] ?? null;
        $product->meta_description = $validated['meta_description'] ?? null;
        $product->meta_keywords = $validated['meta_keywords'] ?? null;
        $product->save();
     
        return redirect()->route('products.index')->with('success', 'Product and SEO configuration added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Products $product)
    {
        return view('admin.edit_product', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $product)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255|unique:products,product_name,' . $product->id,
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
        ], [
            'product_name.required' => 'Please enter the product name.',
            'product_name.unique' => 'Another product with this name already exists.',
        ]);

        $product->product_name = trim($validated['product_name']);
        $product->slug = Str::slug($validated['product_name']);
        $product->description = $validated['description'] ?? null;
        $product->meta_title = $validated['meta_title'] ?? null;
        $product->meta_description = $validated['meta_description'] ?? null;
        $product->meta_keywords = $validated['meta_keywords'] ?? null;
        $product->save();
     
        return redirect()->route('products.index')->with('success', 'Product and SEO settings updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('danger', 'Product deleted successfully.');
    }
}
