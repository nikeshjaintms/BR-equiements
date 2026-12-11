<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChunkedImageUploader
{
    private const MAX_DEFAULT_BYTES = 15728640; // 15 MB

    /**
     * Handle one 1MB image chunk and assemble/validate into public/{$destSubDir} on the final chunk.
     */
    public static function handle(
        Request $request,
        string $chunkSubDir,
        string $destSubDir,
        string $filePrefix = 'img_',
        int $maxBytes = self::MAX_DEFAULT_BYTES
    ): JsonResponse {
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

        $chunkDir = storage_path('app/' . trim($chunkSubDir, '/\\') . '/' . $uploadId);
        if (!file_exists($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $request->file('chunk')->move($chunkDir, 'chunk_' . $chunkIndex);

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json(['done' => false, 'chunk_index' => $chunkIndex]);
        }

        for ($i = 0; $i < $totalChunks; $i++) {
            if (!file_exists($chunkDir . DIRECTORY_SEPARATOR . 'chunk_' . $i)) {
                self::cleanupDir($chunkDir);
                return response()->json(['message' => 'Upload incomplete: missing chunk ' . $i . '.'], 422);
            }
        }

        $ext = strtolower(pathinfo((string) ($validated['original_name'] ?? ''), PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        $tmpExt = in_array($ext, $allowedExts, true) ? $ext : 'jpg';
        $assembledPath = $chunkDir . DIRECTORY_SEPARATOR . 'assembled.' . $tmpExt;

        $totalBytes = self::assembleChunks($chunkDir, $totalChunks, $assembledPath);
        if ($totalBytes <= 0 || $totalBytes > $maxBytes) {
            self::cleanupDir($chunkDir);
            return response()->json(['message' => 'Each image must be under ' . round($maxBytes / 1048576) . 'MB.'], 422);
        }

        $detectedExt = self::detectValidImageExtension($assembledPath, $tmpExt);
        if (!$detectedExt) {
            self::cleanupDir($chunkDir);
            return response()->json(['message' => 'Uploaded file is not a valid image (JPG, PNG, GIF, WebP, SVG).'], 422);
        }

        $destDir = public_path(trim($destSubDir, '/\\'));
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $finalName = $filePrefix . time() . '_' . rand(1000, 9999) . '_' . Str::random(4) . '.' . $detectedExt;
        $finalPath = $destDir . DIRECTORY_SEPARATOR . $finalName;

        if (!@rename($assembledPath, $finalPath)) {
            copy($assembledPath, $finalPath);
            @unlink($assembledPath);
        }

        self::cleanupDir($chunkDir);

        return response()->json([
            'done' => true,
            'file_name' => $finalName,
        ]);
    }

    private static function assembleChunks(string $chunkDir, int $totalChunks, string $outputPath): int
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

    private static function detectValidImageExtension(string $path, string $fallbackExt): ?string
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

    private static function cleanupDir(string $chunkDir): void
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
}
