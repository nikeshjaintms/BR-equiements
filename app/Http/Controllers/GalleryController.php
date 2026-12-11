<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Services\ChunkedImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleryAlbums = Gallery::groupedAlbums();
        $galleries = Gallery::orderedQuery()->get();
        $hasOrderColumns = Gallery::hasOrderColumns();
        return view('admin.display_gallery', compact('galleryAlbums', 'galleries', 'hasOrderColumns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $existingTitles = Gallery::select('image_name')
            ->whereNotNull('image_name')
            ->distinct()
            ->orderBy('image_name')
            ->pluck('image_name');
        $prefillTitle = trim((string) $request->query('title', ''));
        $hasOrderColumns = Gallery::hasOrderColumns();
        $albumsByTitle = [];
        $nextAlbumOrder = 1;

        if ($hasOrderColumns) {
            $albums = Gallery::groupedAlbums();
            foreach ($albums as $album) {
                $albumsByTitle[$album['key']] = [
                    'album_order' => (int) ($album['album_order'] ?? 0),
                    'next_sort_order' => count($album['photos']) + 1,
                ];
            }
            $maxAlbumOrder = (int) Gallery::max('album_order');
            $nextAlbumOrder = $maxAlbumOrder > 0 ? $maxAlbumOrder + 1 : 1;
        }

        return view('admin.add_gallery', compact(
            'existingTitles',
            'prefillTitle',
            'hasOrderColumns',
            'albumsByTitle',
            'nextAlbumOrder'
        ));
    }

    /**
     * Handle 1MB chunked gallery photo uploads.
     */
    public function uploadChunk(Request $request)
    {
        return ChunkedImageUploader::handle($request, 'gallery_chunks', 'gallery', 'ver_');
    }

    /**
     * Store one or multiple newly uploaded gallery photos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_name' => 'nullable|string|max:255',
            'album_order' => 'nullable|integer|min:0|max:99999',
            'uploaded_images' => 'nullable|array',
            'uploaded_images.*.file' => ['required', 'string', 'regex:/^ver_[0-9]+_[0-9]+_[a-zA-Z0-9]+\.(jpg|jpeg|png|gif|webp|svg)$/'],
            'uploaded_images.*.title' => 'nullable|string|max:255',
            'uploaded_images.*.sort_order' => 'nullable|integer|min:0|max:99999',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:15360',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:15360',
        ], [
            'images.*.image' => 'Each uploaded file must be a valid image (PNG, JPG, GIF, SVG, WebP).',
            'images.*.max' => 'Each image file size must not exceed 15MB.',
            'image.image' => 'The uploaded file must be a valid image (PNG, JPG, GIF, SVG, WebP).',
            'image.max' => 'The image file size must not exceed 15MB.',
        ]);

        $defaultTitle = trim((string) ($validated['image_name'] ?? ''));
        $requestedAlbumOrder = isset($validated['album_order']) && $validated['album_order'] !== ''
            ? (int) $validated['album_order']
            : null;
        $hasOrderColumns = Gallery::hasOrderColumns();
        $createdCount = 0;

        // Track next album/sort orders per normalized title during this batch.
        $titleOrderState = [];
        $nextGlobalAlbumOrder = $hasOrderColumns ? (((int) Gallery::max('album_order')) + 1) : 1;

        $resolveOrder = function (string $resolvedTitle, ?int $explicitSortOrder) use (
            $hasOrderColumns,
            $requestedAlbumOrder,
            &$titleOrderState,
            &$nextGlobalAlbumOrder
        ): array {
            if (!$hasOrderColumns) {
                return [];
            }

            $key = mb_strtolower(Gallery::normalizeTitle($resolvedTitle));
            if (!isset($titleOrderState[$key])) {
                $existingRows = Gallery::all()->filter(function ($row) use ($key) {
                    return mb_strtolower(Gallery::normalizeTitle($row->image_name)) === $key;
                });

                if ($existingRows->isNotEmpty()) {
                    $existingAlbumOrder = $requestedAlbumOrder ?? (int) $existingRows->min('album_order');
                    if ($requestedAlbumOrder !== null) {
                        foreach ($existingRows as $existingRow) {
                            $existingRow->album_order = $existingAlbumOrder;
                            $existingRow->save();
                        }
                    }
                    $nextSort = ((int) $existingRows->max('sort_order')) + 1;
                } else {
                    $existingAlbumOrder = $requestedAlbumOrder ?? $nextGlobalAlbumOrder++;
                    $nextSort = 1;
                }

                $titleOrderState[$key] = [
                    'album_order' => $existingAlbumOrder,
                    'next_sort' => $nextSort,
                ];
            }

            if ($explicitSortOrder !== null) {
                $sortOrder = $explicitSortOrder;
                if ($sortOrder >= $titleOrderState[$key]['next_sort']) {
                    $titleOrderState[$key]['next_sort'] = $sortOrder + 1;
                }
            } else {
                $sortOrder = $titleOrderState[$key]['next_sort']++;
            }

            return [
                'album_order' => $titleOrderState[$key]['album_order'],
                'sort_order' => $sortOrder,
            ];
        };

        $preUploaded = $validated['uploaded_images'] ?? [];
        foreach ($preUploaded as $item) {
            $safeName = basename((string) ($item['file'] ?? ''));
            if (empty($safeName) || !file_exists(public_path('gallery/' . $safeName))) {
                continue;
            }

            $title = trim((string) ($item['title'] ?? ''));
            $resolvedTitle = $title !== '' ? $title : ($defaultTitle !== '' ? $defaultTitle : 'Hydraulic Goods Lift');
            $explicitSort = isset($item['sort_order']) && $item['sort_order'] !== ''
                ? (int) $item['sort_order']
                : null;

            Gallery::create(array_merge([
                'image_name' => $resolvedTitle,
                'image' => $safeName,
            ], $resolveOrder($resolvedTitle, $explicitSort)));
            $createdCount++;
        }

        $directFiles = $request->file('images', []);
        if ($request->hasFile('image')) {
            $directFiles[] = $request->file('image');
        }

        if (!empty($directFiles)) {
            $destDir = public_path('gallery');
            if (!file_exists($destDir)) {
                mkdir($destDir, 0755, true);
            }

            foreach ($directFiles as $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $imgName = 'ver_' . time() . '_' . rand(1000, 9999) . '_' . Str::random(4) . '.' . $file->extension();
                $file->move($destDir, $imgName);

                $fallbackName = pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME);
                $fallbackName = trim(str_replace(['_', '-'], ' ', $fallbackName));
                $resolvedTitle = $defaultTitle !== '' ? $defaultTitle : ($fallbackName !== '' ? $fallbackName : 'Hydraulic Goods Lift');

                Gallery::create(array_merge([
                    'image_name' => $resolvedTitle,
                    'image' => $imgName,
                ], $resolveOrder($resolvedTitle, null)));
                $createdCount++;
            }
        }

        if ($createdCount === 0) {
            return back()->withInput()->withErrors([
                'images' => 'Please select at least one installation photo to upload.',
            ]);
        }

        $msg = $createdCount === 1
            ? 'Installation photo uploaded successfully.'
            : "{$createdCount} installation photos uploaded successfully.";

        return redirect()->route('galleries.index')->with('success', $msg);
    }

    /**
     * Save bulk card and photo ordering from the gallery list view.
     */
    public function updateOrder(Request $request)
    {
        if (!Gallery::hasOrderColumns()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Gallery ordering columns are not migrated yet. Please run database migrations first.',
                ], 422);
            }
            return redirect()->route('galleries.index')
                ->with('error', 'Gallery ordering columns are not migrated yet. Please run database migrations first.');
        }

        $validated = $request->validate([
            'album_orders' => 'nullable|array',
            'album_orders.*' => 'nullable|integer|min:0|max:99999',
            'sort_orders' => 'nullable|array',
            'sort_orders.*' => 'nullable|integer|min:0|max:99999',
        ]);

        $rawAlbumOrders = $validated['album_orders'] ?? [];
        $albumOrdersByKey = [];
        foreach ($rawAlbumOrders as $encodedKey => $orderVal) {
            $decodedKey = base64_decode((string) $encodedKey, true);
            if ($decodedKey !== false && $orderVal !== null && $orderVal !== '') {
                $albumOrdersByKey[$decodedKey] = (int) $orderVal;
            }
        }

        $sortOrders = $validated['sort_orders'] ?? [];

        DB::transaction(function () use ($albumOrdersByKey, $sortOrders) {
            $rows = Gallery::all();
            foreach ($rows as $row) {
                $key = mb_strtolower(Gallery::normalizeTitle($row->image_name));
                $dirty = false;

                if (array_key_exists($key, $albumOrdersByKey)) {
                    $newAlbumOrder = $albumOrdersByKey[$key];
                    if ((int) $row->album_order !== $newAlbumOrder) {
                        $row->album_order = $newAlbumOrder;
                        $dirty = true;
                    }
                }

                if (array_key_exists($row->id, $sortOrders) && $sortOrders[$row->id] !== null && $sortOrders[$row->id] !== '') {
                    $newSortOrder = (int) $sortOrders[$row->id];
                    if ((int) $row->sort_order !== $newSortOrder) {
                        $row->sort_order = $newSortOrder;
                        $dirty = true;
                    }
                }

                if ($dirty) {
                    $row->save();
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Gallery image order updated successfully.',
            ]);
        }

        return redirect()->route('galleries.index')->with('success', 'Gallery image order updated successfully.');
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
        $hasOrderColumns = Gallery::hasOrderColumns();
        return view('admin.edit_gallery', compact('gallery', 'hasOrderColumns'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'image_name' => 'required|string|max:255',
            'album_order' => 'nullable|integer|min:0|max:99999',
            'sort_order' => 'nullable|integer|min:0|max:99999',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:15360',
        ], [
            'image_name.required' => 'Please enter a title / system description for the photo.',
            'image.image' => 'The uploaded file must be a valid image (PNG, JPG, WebP).',
            'image.max' => 'The image file size must not exceed 15MB.',
        ]);

        $normalizedTitle = Gallery::normalizeTitle($validated['image_name']);
        $gallery->image_name = $normalizedTitle;

        if (Gallery::hasOrderColumns()) {
            if (array_key_exists('sort_order', $validated) && $validated['sort_order'] !== null && $validated['sort_order'] !== '') {
                $gallery->sort_order = (int) $validated['sort_order'];
            }
            if (array_key_exists('album_order', $validated) && $validated['album_order'] !== null && $validated['album_order'] !== '') {
                $albumOrder = (int) $validated['album_order'];
                $gallery->album_order = $albumOrder;

                // Keep all photos in the same card aligned on album_order.
                $targetKey = mb_strtolower($normalizedTitle);
                Gallery::where('id', '!=', $gallery->id)->get()->each(function ($other) use ($targetKey, $albumOrder) {
                    if (mb_strtolower(Gallery::normalizeTitle($other->image_name)) === $targetKey) {
                        $other->album_order = $albumOrder;
                        $other->save();
                    }
                });
            }
        }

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
