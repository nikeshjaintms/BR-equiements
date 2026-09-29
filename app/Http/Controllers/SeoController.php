<?php

namespace App\Http\Controllers;

use App\Models\PageSeo;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Display a listing of page SEO configurations.
     */
    public function index()
    {
        $pageSeos = PageSeo::orderBy('id', 'asc')->get();
        return view('admin.display_seo', compact('pageSeos'));
    }

    /**
     * Show the form for creating a new SEO configuration for a page.
     */
    public function create()
    {
        return view('admin.edit_seo', [
            'pageSeo' => new PageSeo(),
            'isNew' => true,
        ]);
    }

    /**
     * Store a newly created SEO configuration.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_name' => 'required|string|max:100|unique:page_seos,page_name',
            'page_label' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|url|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
        ], [
            'page_name.required' => 'Please enter a unique page identifier (e.g. about_us).',
            'page_name.unique' => 'An SEO configuration for this page identifier already exists.',
            'page_label.required' => 'Please enter a page label.',
            'meta_title.required' => 'Please enter the Meta Title for search engines.',
            'meta_description.required' => 'Please enter the Meta Description.',
        ]);

        $pageSeo = PageSeo::create($validated);

        return redirect()->route('seo.index')->with('success', 'SEO configuration for "' . $pageSeo->page_label . '" created successfully.');
    }

    /**
     * Show the form for editing the specified SEO configuration.
     * Supports either ID or page_name slug (e.g. /admin/seo/about_us/edit or /admin/seo/1/edit).
     */
    public function edit($id)
    {
        if (is_numeric($id)) {
            $pageSeo = PageSeo::findOrFail($id);
        } else {
            $pageSeo = PageSeo::where('page_name', $id)->firstOrFail();
        }

        return view('admin.edit_seo', compact('pageSeo'));
    }

    /**
     * Update the specified SEO configuration.
     */
    public function update(Request $request, $id)
    {
        if (is_numeric($id)) {
            $pageSeo = PageSeo::findOrFail($id);
        } else {
            $pageSeo = PageSeo::where('page_name', $id)->firstOrFail();
        }

        $validated = $request->validate([
            'page_label' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|url|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
        ], [
            'page_label.required' => 'Please enter a page label.',
            'meta_title.required' => 'Please enter the Meta Title for search engines.',
            'meta_description.required' => 'Please enter the Meta Description.',
        ]);

        $pageSeo->update($validated);

        return redirect()->route('seo.index')->with('success', 'SEO settings for "' . $pageSeo->page_label . '" updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pageSeo = PageSeo::findOrFail($id);
        
        // Prevent deleting essential core page
        if ($pageSeo->page_name === 'about_us' || $pageSeo->page_name === 'home') {
            return redirect()->route('seo.index')->with('danger', 'Core system pages cannot be deleted.');
        }

        $pageSeo->delete();
        return redirect()->route('seo.index')->with('success', 'SEO configuration deleted successfully.');
    }
}
