<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.display_blogs', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_blog');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'author' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'is_published' => 'nullable|boolean',
        ], [
            'title.required' => 'Please provide a title for the blog article.',
            'description.required' => 'The article content / description cannot be empty.',
            'image.image' => 'The uploaded file must be a valid image file.',
            'image.max' => 'The image size cannot exceed 10MB.',
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $blog = new Blog();
        $blog->title = trim($validated['title']);
        $blog->slug = $slug;
        $blog->category = $validated['category'] ? trim($validated['category']) : 'Hydraulic Engineering';
        $blog->author = $validated['author'] ? trim($validated['author']) : 'VERTIS Technical Team';
        $blog->short_description = $validated['short_description'] ? trim($validated['short_description']) : null;
        $blog->description = $validated['description'];
        $blog->meta_title = $validated['meta_title'] ?? null;
        $blog->meta_description = $validated['meta_description'] ?? null;
        $blog->meta_keywords = $validated['meta_keywords'] ?? null;
        $blog->is_published = $request->has('is_published') ? (bool) $request->input('is_published') : true;

        if ($request->hasFile('image')) {
            $imgName = 'blog_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('uploads/blogs/'), $imgName);
            $blog->image = $imgName;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog article published successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('admin.edit_blog', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'author' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'is_published' => 'nullable|boolean',
        ], [
            'title.required' => 'Please provide a title for the blog article.',
            'description.required' => 'The article content / description cannot be empty.',
            'image.image' => 'The uploaded file must be a valid image file.',
            'image.max' => 'The image size cannot exceed 10MB.',
        ]);

        if ($blog->title !== trim($validated['title'])) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $blog->slug = $slug;
        }

        $blog->title = trim($validated['title']);
        $blog->category = $validated['category'] ? trim($validated['category']) : 'Hydraulic Engineering';
        $blog->author = $validated['author'] ? trim($validated['author']) : 'VERTIS Technical Team';
        $blog->short_description = $validated['short_description'] ? trim($validated['short_description']) : null;
        $blog->description = $validated['description'];
        $blog->meta_title = $validated['meta_title'] ?? null;
        $blog->meta_description = $validated['meta_description'] ?? null;
        $blog->meta_keywords = $validated['meta_keywords'] ?? null;
        $blog->is_published = $request->has('is_published') ? (bool) $request->input('is_published') : 1;

        if ($request->hasFile('image')) {
            $existingImage = $blog->image;
            $imgName = 'blog_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('uploads/blogs/'), $imgName);
            $blog->image = $imgName;

            if (!empty($existingImage) && file_exists(public_path("uploads/blogs/$existingImage"))) {
                @unlink(public_path("uploads/blogs/$existingImage"));
            }
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $existingImage = $blog->image;
        if (!empty($existingImage) && file_exists(public_path("uploads/blogs/$existingImage"))) {
            @unlink(public_path("uploads/blogs/$existingImage"));
        }

        $blog->delete();
        return redirect()->route('blogs.index')->with('danger', 'Blog article deleted successfully.');
    }
}
