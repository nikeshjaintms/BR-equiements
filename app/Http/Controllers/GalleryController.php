<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('admin.display_gallery', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_gallery');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ], [
            'image_name.required' => 'Please enter a title / system description for the photo.',
            'image.required' => 'Please choose an installation photo to upload.',
            'image.image' => 'The uploaded file must be a valid image (PNG, JPG, WebP).',
            'image.max' => 'The image file size must not exceed 10MB.',
        ]);

        $imgName = 'ver_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('gallery/'), $imgName);

        $gallery = new Gallery();
        $gallery->image_name = trim($validated['image_name']);
        $gallery->image = $imgName;
        $gallery->save();

        return redirect()->route('galleries.index')->with('success', 'Installation photo uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        return view('admin.edit_gallery', compact('gallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'image_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ], [
            'image_name.required' => 'Please enter a title / system description for the photo.',
            'image.image' => 'The uploaded file must be a valid image (PNG, JPG, WebP).',
            'image.max' => 'The image file size must not exceed 10MB.',
        ]);

        $gallery->image_name = trim($validated['image_name']);

        if ($request->hasFile('image')) {
            $existingImage = $gallery->image;
            $imgName = 'ver_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('gallery/'), $imgName);
            $gallery->image = $imgName;

            if (!empty($existingImage) && file_exists(public_path("gallery/$existingImage"))) {
                @unlink(public_path("gallery/$existingImage"));
            }
        }

        $gallery->save();

        return redirect()->route('galleries.index')->with('success', 'Installation photo updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        $existingImage = $gallery->image;
        if (!empty($existingImage) && file_exists(public_path("gallery/$existingImage"))) {
            @unlink(public_path("gallery/$existingImage"));
        }

        $gallery->delete();
        return redirect()->route('galleries.index')->with('danger', 'Installation photo deleted successfully.');
    }
}
