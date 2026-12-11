<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    private const MAX_IMAGE_BYTES = 15728640; // 15 MB per image

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::with('images')->get();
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
     * Upload a product image in 1MB chunks to bypass small PHP upload limits.
     */
    public function uploadImageChunk(Request $request)
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'chunk_index' => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1|max:100',
            'original_name' => 'nullable|string|max:255',
            'chunk' => 'required|file|max:8192',
        ]);

        $uploadId = $validated['upload_id'];
        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];

        if ($chunkIndex >= $totalChunks) {
            return response()->json(['message' => 'Invalid chunk index.'], 422);
        }

        $chunkDir = storage_path('app/product_image_chunks/' . $uploadId);
        if (!file_exists($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $request->file('chunk')->move($chunkDir, 'chunk_' . $chunkIndex);

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json(['done' => false, 'chunk_index' => $chunkIndex]);
        }

        for ($i = 0; $i < $totalChunks; $i++) {
            if (!file_exists($chunkDir . DIRECTORY_SEPARATOR . 'chunk_' . $i)) {
                $this->cleanupChunkDir($chunkDir);
                return response()->json(['message' => 'Upload incomplete: missing chunk ' . $i . '.'], 422);
            }
        }

        $ext = strtolower(pathinfo((string) ($validated['original_name'] ?? ''), PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        $tmpExt = in_array($ext, $allowedExts, true) ? $ext : 'jpg';
        $assembledPath = $chunkDir . DIRECTORY_SEPARATOR . 'assembled.' . $tmpExt;

        $totalBytes = $this->assembleChunks($chunkDir, $totalChunks, $assembledPath);
        if ($totalBytes <= 0 || $totalBytes > self::MAX_IMAGE_BYTES) {
            $this->cleanupChunkDir($chunkDir);
            return response()->json(['message' => 'Each image must be under 15MB.'], 422);
        }

        $detectedExt = $this->detectValidImageExtension($assembledPath, $tmpExt);
        if (!$detectedExt) {
            $this->cleanupChunkDir($chunkDir);
            return response()->json(['message' => 'Uploaded file is not a valid image (JPG, PNG, GIF, WebP, SVG).'], 422);
        }

        $destDir = public_path('uploads/products');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $finalName = 'prod_' . time() . '_' . rand(1000, 9999) . '_' . Str::random(4) . '.' . $detectedExt;
        $finalPath = $destDir . DIRECTORY_SEPARATOR . $finalName;

        if (!@rename($assembledPath, $finalPath)) {
            copy($assembledPath, $finalPath);
            @unlink($assembledPath);
        }

        $this->cleanupChunkDir($chunkDir);

        return response()->json([
            'done' => true,
            'file_name' => $finalName,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $product = new Products();
        $this->fillAndSaveProduct($product, $validated);
        $this->storePreuploadedImages($request, $product);
        $this->storeUploadedImages($request, $product);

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
        $product->load('images');
        return view('admin.edit_product', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $product)
    {
        $validated = $this->validateProduct($request, $product->id);

        $this->fillAndSaveProduct($product, $validated);
        $this->updateExistingImages($request, $product);
        $this->storePreuploadedImages($request, $product);
        $this->storeUploadedImages($request, $product);

        return redirect()->route('products.index')->with('success', 'Product and SEO settings updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $product)
    {
        $product->load('images');
        foreach ($product->images as $img) {
            $this->deleteUploadedImageFile($img->image);
        }

        $product->delete();
        return redirect()->route('products.index')->with('danger', 'Product deleted successfully.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId
            ? 'required|string|max:255|unique:products,product_name,' . $ignoreId
            : 'required|string|max:255|unique:products,product_name';

        return $request->validate([
            'product_name' => $uniqueRule,
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:15360',
            'uploaded_images' => 'nullable|array',
            'uploaded_images.*.file' => ['required', 'string', 'regex:/^prod_[0-9]+_[0-9]+_[a-zA-Z0-9]+\.(jpg|jpeg|png|gif|webp|svg)$/'],
            'uploaded_images.*.alt' => 'nullable|string|max:255',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer',
            'sort_orders' => 'nullable|array',
            'sort_orders.*' => 'nullable|integer|min:0|max:9999',
            'alt_texts' => 'nullable|array',
            'alt_texts.*' => 'nullable|string|max:255',
        ], [
            'product_name.required' => 'Please enter the product name.',
            'product_name.unique' => $ignoreId
                ? 'Another product with this name already exists.'
                : 'A product with this name already exists in the catalog.',
            'images.*.image' => 'Each uploaded file must be a valid image.',
            'images.*.max' => 'Each product image must not exceed 15MB.',
        ]);
    }

    private function fillAndSaveProduct(Products $product, array $validated): void
    {
        $product->product_name = trim($validated['product_name']);
        $product->slug = Str::slug($validated['product_name']);
        $product->description = $validated['description'] ?? null;
        $product->meta_title = $validated['meta_title'] ?? null;
        $product->meta_description = $validated['meta_description'] ?? null;
        $product->meta_keywords = $validated['meta_keywords'] ?? null;
        $product->save();
    }

    private function updateExistingImages(Request $request, Products $product): void
    {
        $removeIds = array_map('intval', $request->input('remove_images', []));
        $sortOrders = $request->input('sort_orders', []);
        $altTexts = $request->input('alt_texts', []);

        $existingImages = ProductImage::where('product_id', $product->id)->get();
        foreach ($existingImages as $img) {
            if (in_array((int) $img->id, $removeIds, true)) {
                $this->deleteUploadedImageFile($img->image);
                $img->delete();
                continue;
            }

            if (array_key_exists($img->id, $sortOrders)) {
                $img->sort_order = (int) ($sortOrders[$img->id] ?? 0);
            }
            if (array_key_exists($img->id, $altTexts)) {
                $img->alt_text = $altTexts[$img->id] !== null ? trim((string) $altTexts[$img->id]) : null;
            }
            $img->save();
        }
    }

    private function storePreuploadedImages(Request $request, Products $product): void
    {
        $items = $request->input('uploaded_images', []);
        if (empty($items) || !is_array($items)) {
            return;
        }

        $nextOrder = (int) ProductImage::where('product_id', $product->id)->max('sort_order');

        foreach ($items as $item) {
            $safeName = basename((string) ($item['file'] ?? ''));
            if (empty($safeName) || !file_exists(public_path('uploads/products/' . $safeName))) {
                continue;
            }

            $nextOrder++;
            $alt = isset($item['alt']) && trim((string) $item['alt']) !== ''
                ? trim((string) $item['alt'])
                : $product->product_name;

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $safeName,
                'alt_text' => $alt,
                'sort_order' => $nextOrder,
            ]);
        }
    }

    private function storeUploadedImages(Request $request, Products $product): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $dir = public_path('uploads/products');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $nextOrder = (int) ProductImage::where('product_id', $product->id)->max('sort_order');

        foreach ($request->file('images') as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $nextOrder++;
            $imgName = 'prod_' . time() . '_' . rand(1000, 9999) . '_' . Str::random(4) . '.' . $file->extension();
            $file->move($dir, $imgName);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $imgName,
                'alt_text' => $product->product_name,
                'sort_order' => $nextOrder,
            ]);
        }
    }

    private function assembleChunks(string $chunkDir, int $totalChunks, string $outputPath): int
    {
        $out = fopen($outputPath, 'wb');
        if (!$out) {
            return 0;
        }

        $totalBytes = 0;
        for ($i = 0; $i < $totalChunks; $i++) {
            $in = fopen($chunkDir . DIRECTORY_SEPARATOR . 'chunk_' . $i, 'rb');
            if (!$in) {
                fclose($out);
                return 0;
            }
            while (!feof($in)) {
                $buf = fread($in, 65536);
                if ($buf === false) {
                    break;
                }
                $written = fwrite($out, $buf);
                if ($written !== false) {
                    $totalBytes += $written;
                }
            }
            fclose($in);
        }

        fclose($out);
        return $totalBytes;
    }

    private function detectValidImageExtension(string $path, string $fallbackExt): ?string
    {
        $mime = function_exists('mime_content_type') ? (mime_content_type($path) ?: '') : '';
        $map = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
        ];
        if (isset($map[$mime])) {
            return $map[$mime];
        }

        if ($fallbackExt === 'svg') {
            $head = strtolower(file_get_contents($path, false, null, 0, 512) ?: '');
            return str_contains($head, '<svg') ? 'svg' : null;
        }

        return @getimagesize($path) ? $fallbackExt : null;
    }

    private function cleanupChunkDir(string $chunkDir): void
    {
        if (!is_dir($chunkDir)) {
            return;
        }
        foreach (scandir($chunkDir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            @unlink($chunkDir . DIRECTORY_SEPARATOR . $entry);
        }
        @rmdir($chunkDir);
    }

    private function deleteUploadedImageFile(?string $imagePath): void
    {
        if (empty($imagePath) || str_starts_with($imagePath, 'img/')) {
            return;
        }

        $fullPath = public_path('uploads/products/' . $imagePath);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
    }
}
