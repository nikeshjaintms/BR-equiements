<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Products;
use App\Models\ProductDetails;

class ProductDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productDetails = ProductDetails::with('getProduct')->get();
        return view('admin.display_product_details', compact('productDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Products::all();
        return view('admin.add_product_details', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product' => 'required|exists:products,id',
            'description' => 'required|string',
            'meta_description' => 'nullable|string',
        ], [
            'product.required' => 'Please select a product model.',
            'product.exists' => 'The selected product does not exist.',
            'description.required' => 'Please provide the introductory description / summary.',
        ]);
  
        $productDetails = new ProductDetails();
        $productDetails->product = $validated['product'];
        $productDetails->description = $validated['description'];
        $productDetails->meta_description = $validated['meta_description'] ?? '';
        $productDetails->save();
        
        return redirect()->route('product_details.index')->with('success', 'Product specifications added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductDetails $productDetails)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductDetails $productDetail)
    {
        $products = Products::all();
        return view('admin.edit_product_details', compact('productDetail', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductDetails $productDetail)
    {
        $validated = $request->validate([
            'product' => 'required|exists:products,id',
            'description' => 'required|string',
            'meta_description' => 'nullable|string',
        ], [
            'product.required' => 'Please select a product model.',
            'product.exists' => 'The selected product does not exist.',
            'description.required' => 'Please provide the introductory description / summary.',
        ]);

        $productDetail->product = $validated['product'];
        $productDetail->description = $validated['description'];
        $productDetail->meta_description = $validated['meta_description'] ?? '';
        $productDetail->save();
     
        return redirect()->route('product_details.index')->with('success', 'Product specifications updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductDetails $productDetail)
    {
        $productDetail->delete();
        return redirect()->route('product_details.index')->with('danger', 'Product specifications deleted successfully.');
    }
}
