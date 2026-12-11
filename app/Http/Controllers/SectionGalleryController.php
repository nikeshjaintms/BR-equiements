<?php

namespace App\Http\Controllers;

use App\Models\SectionGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SectionGalleryController extends Controller
{
    public function index(Request $request)
    {
        $sections = SectionGallery::SECTIONS;
        $selectedSection = $request->query('section');

        $query = SectionGallery::query()
            ->orderBy('section_key')
            ->orderByDesc('is_cover')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($selectedSection && array_key_exists($selectedSection, $sections)) {
            $query->where('section_key', $selectedSection);
        } else {
            $selectedSection = null;
        }

        $items = $query->get();
        $counts = SectionGallery::selectRaw('section_key, COUNT(*) as total')
            ->groupBy('section_key')
            ->pluck('total', 'section_key');

        if ($request->filled('uploaded') && (int) $request->query('uploaded') > 0) {
            $uploadedCount = (int) $request->query('uploaded');
            $targetLabel = $selectedSection ? $sections[$selectedSection]['label'] : 'Section Galleries';
            session()->now('success', "{$uploadedCount} image(s) uploaded to {$targetLabel}.");
        }

        return view('admin.display_section_galleries', compact('items', 'sections', 'selectedSection', 'counts'));
    }

    public function create(Request $request)
    {
        $sections = SectionGallery::SECTIONS;
        $preselectedSection = $request->query('section');
        if (!array_key_exists((string) $preselectedSection, $sections)) {
            $preselectedSection = array_key_first($sections);
        }

        $maxBySection = SectionGallery::selectRaw('section_key, COALESCE(MAX(sort_order), 0) as max_sort')
            ->groupBy('section_key')
            ->pluck('max_sort', 'section_key');
        $nextSortBySection = [];
        foreach (array_keys($sections) as $key) {
            $nextSortBySection[$key] = ((int) ($maxBySection[$key] ?? 0)) + 1;
        }

        return view('admin.add_section_gallery', compact('sections', 'preselectedSection', 'nextSortBySection'));
    }

    public function store(Request $request)
    {
        $validKeys = implode(',', array_keys(SectionGallery::SECTIONS));

        $validated = $request->validate([
            'section_key' => "required|in:{$validKeys}",
            'title' => 'nullable|string|max:255',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_cover' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ], [
            'images.required' => 'Please select at least one image to upload.',
            'images.*.image' => 'Each uploaded file must be a valid image (JPG, PNG, WebP, GIF, SVG).',
            'images.*.max' => 'Each image must not exceed 10MB.',
        ]);

        $destDir = public_path('uploads/section_galleries');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $sectionKey = $validated['section_key'];
        $baseSort = (int) ($validated['sort_order'] ?? ((SectionGallery::where('section_key', $sectionKey)->max('sort_order') ?? 0) + 1));
        $setCover = $request->boolean('is_cover');
        $isActive = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($setCover) {
            SectionGallery::where('section_key', $sectionKey)->update(['is_cover' => false]);
        }

        $uploadedFiles = $request->file('images');
        foreach ($uploadedFiles as $idx => $file) {
            $imgName = 'sec_' . time() . '_' . rand(1000, 9999) . '_' . $idx . '.' . $file->extension();
            $file->move($destDir, $imgName);

            SectionGallery::create([
                'section_key' => $sectionKey,
                'title' => !empty($validated['title']) ? trim($validated['title']) : null,
                'image' => 'uploads/section_galleries/' . $imgName,
                'sort_order' => $baseSort + $idx,
                'is_cover' => $setCover && $idx === 0,
                'is_active' => $isActive,
            ]);
        }

        $count = count($uploadedFiles);
        $redirectUrl = route('section_galleries.index', ['section' => $sectionKey]);
        $message = "{$count} image(s) uploaded to " . SectionGallery::SECTIONS[$sectionKey]['label'] . '.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'count' => $count,
                'message' => $message,
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl)->with('success', $message);
    }

    public function edit(SectionGallery $section_gallery)
    {
        $sections = SectionGallery::SECTIONS;
        return view('admin.edit_section_gallery', compact('section_gallery', 'sections'));
    }

    public function update(Request $request, SectionGallery $section_gallery)
    {
        $validKeys = implode(',', array_keys(SectionGallery::SECTIONS));

        $validated = $request->validate([
            'section_key' => "required|in:{$validKeys}",
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_cover' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $sectionKey = $validated['section_key'];
        $setCover = $request->boolean('is_cover');
        $isActive = $request->boolean('is_active');

        if ($setCover) {
            SectionGallery::where('section_key', $sectionKey)
                ->where('id', '!=', $section_gallery->id)
                ->update(['is_cover' => false]);
        }

        if ($request->hasFile('image')) {
            $destDir = public_path('uploads/section_galleries');
            if (!file_exists($destDir)) {
                mkdir($destDir, 0755, true);
            }

            $oldPath = $section_gallery->image;
            $imgName = 'sec_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move($destDir, $imgName);
            $section_gallery->image = 'uploads/section_galleries/' . $imgName;

            $this->deleteUploadedFileIfOwned($oldPath);
        }

        $section_gallery->section_key = $sectionKey;
        $section_gallery->title = !empty($validated['title']) ? trim($validated['title']) : null;
        $section_gallery->sort_order = (int) ($validated['sort_order'] ?? 0);
        $section_gallery->is_cover = $setCover;
        $section_gallery->is_active = $isActive;
        $section_gallery->save();

        return redirect()
            ->route('section_galleries.index', ['section' => $sectionKey])
            ->with('success', 'Section photo updated successfully.');
    }

    public function destroy(SectionGallery $section_gallery)
    {
        $sectionKey = $section_gallery->section_key;
        $this->deleteUploadedFileIfOwned($section_gallery->image);
        $section_gallery->delete();

        return redirect()
            ->route('section_galleries.index', ['section' => $sectionKey])
            ->with('success', 'Section photo deleted successfully.');
    }

    public function clear(Request $request)
    {
        $sectionKey = $request->input('section');
        $query = SectionGallery::query();

        if ($sectionKey && array_key_exists($sectionKey, SectionGallery::SECTIONS)) {
            $query->where('section_key', $sectionKey);
        } else {
            $sectionKey = null;
        }

        $items = $query->get();
        foreach ($items as $item) {
            $this->deleteUploadedFileIfOwned($item->image);
        }

        $deletedCount = $items->count();
        if ($sectionKey) {
            SectionGallery::where('section_key', $sectionKey)->delete();
            $label = SectionGallery::SECTIONS[$sectionKey]['label'];
            return redirect()
                ->route('section_galleries.index', ['section' => $sectionKey])
                ->with('success', "Removed {$deletedCount} photo(s) from {$label}.");
        }

        SectionGallery::truncate();
        return redirect()
            ->route('section_galleries.index')
            ->with('success', "Removed all {$deletedCount} section photo(s).");
    }

    public function setCover(SectionGallery $section_gallery)
    {
        SectionGallery::where('section_key', $section_gallery->section_key)->update(['is_cover' => false]);
        $section_gallery->is_cover = true;
        $section_gallery->is_active = true;
        $section_gallery->save();

        return redirect()
            ->route('section_galleries.index', ['section' => $section_gallery->section_key])
            ->with('success', 'Cover image updated for ' . (SectionGallery::SECTIONS[$section_gallery->section_key]['label'] ?? $section_gallery->section_key) . '.');
    }

    public function toggleActive(SectionGallery $section_gallery)
    {
        $section_gallery->is_active = !$section_gallery->is_active;
        $section_gallery->save();

        return redirect()
            ->route('section_galleries.index', ['section' => $section_gallery->section_key])
            ->with('success', 'Image visibility updated.');
    }

    /**
     * Save bulk sort orders from the section galleries list view.
     */
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'sort_orders' => 'required|array',
            'sort_orders.*' => 'nullable|integer|min:0|max:99999',
            'section' => 'nullable|string',
        ]);

        $sortOrders = $validated['sort_orders'] ?? [];
        DB::transaction(function () use ($sortOrders) {
            $ids = array_keys($sortOrders);
            $items = SectionGallery::whereIn('id', $ids)->get();
            foreach ($items as $item) {
                $val = $sortOrders[$item->id] ?? null;
                if ($val === null || $val === '') {
                    continue;
                }
                $newOrder = (int) $val;
                if ((int) $item->sort_order !== $newOrder) {
                    $item->sort_order = $newOrder;
                    $item->save();
                }
            }
        });

        $sectionKey = $validated['section'] ?? null;
        $routeParams = ($sectionKey && array_key_exists($sectionKey, SectionGallery::SECTIONS))
            ? ['section' => $sectionKey]
            : [];

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Section photo order updated successfully.',
            ]);
        }

        return redirect()
            ->route('section_galleries.index', $routeParams)
            ->with('success', 'Section photo order updated successfully.');
    }

    private function deleteUploadedFileIfOwned(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }
        $normalized = str_replace('\\', '/', ltrim($relativePath, '/'));
        if (str_starts_with($normalized, 'uploads/section_galleries/') && file_exists(public_path($normalized))) {
            @unlink(public_path($normalized));
        }
    }
}
