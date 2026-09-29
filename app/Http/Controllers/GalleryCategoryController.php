<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleryCategories = GalleryCategory::all();
        return view('admin.display_gallery_categories', compact('galleryCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_gallery_categories');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string',
        ]);
  
        $requestData = $request->except(['_token']);
        $galleryCategories = GalleryCategory::create($requestData);
        $galleryCategories->category_name = $request->category_name ?? $galleryCategories->category_name;
        $galleryCategories->slug = Str::slug($request->category_name);

        $galleryCategories->save();
     
        return redirect()->route('gallery_categories.index')->with('success','Category Added Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(GalleryCategory $galleryCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GalleryCategory $galleryCategory)
    {
        return view('admin.edit_gallery_categories', compact('galleryCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GalleryCategory $galleryCategory)
    {
        $request->validate([
            'category_name' => 'required|string',
            'slug' => 'required|string',
        ]);
        $galleryCategory->category_name = $request->category_name ?? $galleryCategory->category_name;
        $galleryCategory->slug =  Str::slug($request->category_name);
  
        $galleryCategory->save();
     
        return redirect()->route('gallery_categories.index')->with('success','Category Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GalleryCategory $galleryCategory)
    {
        $galleryCategory->delete();
        return redirect()->route('gallery_categories.index')->with('danger','Category Deleted Successfully.');
    }
}
