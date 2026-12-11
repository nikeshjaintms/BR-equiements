<?php

namespace App\Http\Controllers;

use App\Models\Brochure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class BrochureController extends Controller
{
    private const MAX_PDF_BYTES = 134217728; // 128 MB

    public function index()
    {
        $brochures = Brochure::latest()->get();
        return view('admin.display_brochures', compact('brochures'));
    }

    public function create()
    {
        return view('admin.add_brochure');
    }

    public function uploadChunk(Request $request)
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'chunk_index' => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1|max:500',
            'chunk' => 'required|file|max:8192',
        ]);

        $uploadId = $validated['upload_id'];
        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];

        if ($chunkIndex >= $totalChunks) {
            return response()->json(['message' => 'Invalid chunk index.'], 422);
        }

        $chunkDir = storage_path('app/brochure_chunks/' . $uploadId);
        if (!file_exists($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $chunkFile = $chunkDir . DIRECTORY_SEPARATOR . 'chunk_' . $chunkIndex;
        $request->file('chunk')->move($chunkDir, 'chunk_' . $chunkIndex);

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json([
                'done' => false,
                'chunk_index' => $chunkIndex,
            ]);
        }

        // Verify all chunks exist before assembling
        for ($i = 0; $i < $totalChunks; $i++) {
            if (!file_exists($chunkDir . DIRECTORY_SEPARATOR . 'chunk_' . $i)) {
                $this->cleanupChunkDir($chunkDir);
                return response()->json(['message' => 'Upload incomplete: missing chunk ' . $i . '.'], 422);
            }
        }

        $assembledPath = $chunkDir . DIRECTORY_SEPARATOR . 'assembled.pdf';
        $totalBytes = $this->assembleChunks($chunkDir, $totalChunks, $assembledPath);

        if ($totalBytes <= 0 || $totalBytes > self::MAX_PDF_BYTES) {
            $this->cleanupChunkDir($chunkDir);
            return response()->json(['message' => 'The brochure PDF must be between 1 byte and 128MB.'], 422);
        }

        if (!$this->isValidPdfFile($assembledPath)) {
            $this->cleanupChunkDir($chunkDir);
            return response()->json(['message' => 'The uploaded file is not a valid PDF document.'], 422);
        }

        $targetDir = $this->ensureBrochuresDir();
        $finalName = $this->generateFileName();
        $finalPath = $targetDir . DIRECTORY_SEPARATOR . $finalName;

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'uploaded_file_name' => ['nullable', 'string', 'regex:/^brochure_[0-9]+_[0-9]+\.pdf$/'],
            'file' => 'required_without:uploaded_file_name|nullable|file|mimes:pdf|max:131072',
            'is_active' => 'nullable|boolean',
        ], [
            'file.required_without' => 'Please choose a PDF brochure file to upload.',
            'file.mimes' => 'The uploaded brochure must be a PDF file.',
            'file.max' => 'The brochure PDF must not exceed 128MB.',
            'file.uploaded' => 'File upload failed on the server. Please retry with JavaScript enabled.',
        ]);

        $fileName = $this->resolveStoredFileName($request, $validated['uploaded_file_name'] ?? null);
        if (!$fileName) {
            return back()->withInput()->withErrors(['file' => 'Please upload a valid PDF brochure file.']);
        }

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            Brochure::where('is_active', true)->update(['is_active' => false]);
        }

        Brochure::create([
            'title' => $validated['title'] ?? null,
            'file' => $fileName,
            'is_active' => $isActive,
        ]);

        return redirect()->route('brochures.index')->with('success', 'Brochure uploaded successfully.');
    }

    public function edit(Brochure $brochure)
    {
        return view('admin.edit_brochure', compact('brochure'));
    }

    public function update(Request $request, Brochure $brochure)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'uploaded_file_name' => ['nullable', 'string', 'regex:/^brochure_[0-9]+_[0-9]+\.pdf$/'],
            'file' => 'nullable|file|mimes:pdf|max:131072',
            'is_active' => 'nullable|boolean',
        ], [
            'file.mimes' => 'The uploaded brochure must be a PDF file.',
            'file.max' => 'The brochure PDF must not exceed 128MB.',
            'file.uploaded' => 'File upload failed on the server. Please retry with JavaScript enabled.',
        ]);

        $newFileName = $this->resolveStoredFileName($request, $validated['uploaded_file_name'] ?? null);
        if ($newFileName) {
            $oldFile = $brochure->file;
            $brochure->file = $newFileName;
            $this->deletePdfFile($oldFile);
        }

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            Brochure::where('id', '!=', $brochure->id)->where('is_active', true)->update(['is_active' => false]);
        }

        $brochure->title = $validated['title'] ?? null;
        $brochure->is_active = $isActive;
        $brochure->save();

        return redirect()->route('brochures.index')->with('success', 'Brochure updated successfully.');
    }

    public function activate(Brochure $brochure)
    {
        Brochure::where('is_active', true)->update(['is_active' => false]);
        $brochure->is_active = true;
        $brochure->save();

        return redirect()->route('brochures.index')->with('success', 'Active brochure updated.');
    }

    public function destroy(Brochure $brochure)
    {
        $this->deletePdfFile($brochure->file);
        $brochure->delete();

        return redirect()->route('brochures.index')->with('success', 'Brochure deleted successfully.');
    }

    private function resolveStoredFileName(Request $request, ?string $preUploadedName): ?string
    {
        if (!empty($preUploadedName)) {
            $safeName = basename($preUploadedName);
            $path = public_path('brochures/' . $safeName);
            if (file_exists($path) && $this->isValidPdfFile($path)) {
                return $safeName;
            }
            return null;
        }

        if ($request->hasFile('file')) {
            return $this->storeUploadedPdf($request->file('file'));
        }

        return null;
    }

    private function ensureBrochuresDir(): string
    {
        $dir = public_path('brochures');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    private function generateFileName(): string
    {
        return 'brochure_' . time() . '_' . rand(1000, 9999) . '.pdf';
    }

    private function storeUploadedPdf(UploadedFile $uploadedFile): string
    {
        $dir = $this->ensureBrochuresDir();
        $fileName = $this->generateFileName();
        $uploadedFile->move($dir, $fileName);
        return $fileName;
    }

    private function assembleChunks(string $chunkDir, int $totalChunks, string $outputPath): int
    {
        $out = fopen($outputPath, 'wb');
        if (!$out) {
            return 0;
        }

        $totalBytes = 0;
        for ($i = 0; $i < $totalChunks; $i++) {
            $chunkPath = $chunkDir . DIRECTORY_SEPARATOR . 'chunk_' . $i;
            $in = fopen($chunkPath, 'rb');
            if (!$in) {
                fclose($out);
                return 0;
            }
            while (!feof($in)) {
                $buffer = fread($in, 65536);
                if ($buffer === false) {
                    break;
                }
                $written = fwrite($out, $buffer);
                if ($written !== false) {
                    $totalBytes += $written;
                }
            }
            fclose($in);
        }

        fclose($out);
        return $totalBytes;
    }

    private function isValidPdfFile(string $path): bool
    {
        if (!is_file($path)) {
            return false;
        }
        $fh = fopen($path, 'rb');
        if (!$fh) {
            return false;
        }
        $head = fread($fh, 1024) ?: '';
        fclose($fh);
        return str_contains($head, '%PDF-');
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

    private function deletePdfFile(?string $fileName): void
    {
        if (empty($fileName)) {
            return;
        }

        $path = public_path('brochures/' . $fileName);
        if (file_exists($path)) {
            @unlink($path);
        }
    }
}
