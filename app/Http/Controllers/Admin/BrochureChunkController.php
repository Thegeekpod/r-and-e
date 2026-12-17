<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrochureChunkController extends Controller
{
    private const ALLOWED_FOLDERS = ['finance', 'education', 'placement'];
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'];
    private const MAX_TOTAL_BYTES = 26214400; // 25 MB

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'chunk'         => ['required', 'file', 'max:900'], // <= 900 KB per chunk (safe under 1 MB nginx limit)
            'upload_id'     => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{8,64}$/'],
            'chunk_index'   => ['required', 'integer', 'min:0', 'max:199'],
            'total_chunks'  => ['required', 'integer', 'min:1', 'max:200'],
            'original_name' => ['required', 'string', 'max:255'],
            'folder'        => ['required', 'string', Rule::in(self::ALLOWED_FOLDERS)],
        ]);

        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        if ($chunkIndex >= $totalChunks) {
            return response()->json(['message' => 'Invalid chunk index.'], 422);
        }

        $ext = strtolower(pathinfo($validated['original_name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            return response()->json([
                'message' => 'Brochure must be a PDF, DOC, DOCX, or image file.',
            ], 422);
        }

        $folder = $validated['folder'];
        $chunkDir = storage_path('app/brochure_chunks/' . $validated['upload_id']);
        if (!is_dir($chunkDir) && !mkdir($chunkDir, 0755, true) && !is_dir($chunkDir)) {
            return response()->json(['message' => 'Unable to initialize upload directory.'], 500);
        }

        $chunkFile = $request->file('chunk');
        $chunkPath = $chunkDir . '/part_' . str_pad((string) $chunkIndex, 4, '0', STR_PAD_LEFT);
        $chunkFile->move($chunkDir, basename($chunkPath));

        // Guard cumulative size across chunks
        $accumulatedSize = 0;
        foreach (glob($chunkDir . '/part_*') ?: [] as $part) {
            $accumulatedSize += (int) filesize($part);
        }
        if ($accumulatedSize > self::MAX_TOTAL_BYTES) {
            $this->cleanupDir($chunkDir);
            return response()->json(['message' => 'Brochure file size must not exceed 25 MB.'], 422);
        }

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json([
                'completed' => false,
                'chunk_index' => $chunkIndex,
            ]);
        }

        // Verify all chunks exist before assembling
        for ($i = 0; $i < $totalChunks; $i++) {
            if (!is_file($chunkDir . '/part_' . str_pad((string) $i, 4, '0', STR_PAD_LEFT))) {
                $this->cleanupDir($chunkDir);
                return response()->json(['message' => 'Missing upload chunk; please retry.'], 422);
            }
        }

        $uploadDir = public_path("uploads/{$folder}");
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $this->cleanupDir($chunkDir);
            return response()->json(['message' => 'Unable to prepare destination directory.'], 500);
        }

        $base = Str::slug(pathinfo($validated['original_name'], PATHINFO_FILENAME));
        $base = $base !== '' ? Str::limit($base, 60, '') : 'brochure';
        $finalFilename = time() . '_' . $base . '.' . $ext;
        $finalAbsPath = $uploadDir . '/' . $finalFilename;

        $out = fopen($finalAbsPath, 'wb');
        if ($out === false) {
            $this->cleanupDir($chunkDir);
            return response()->json(['message' => 'Failed to write brochure file.'], 500);
        }

        try {
            for ($i = 0; $i < $totalChunks; $i++) {
                $partFile = $chunkDir . '/part_' . str_pad((string) $i, 4, '0', STR_PAD_LEFT);
                $in = fopen($partFile, 'rb');
                if ($in === false) {
                    throw new \RuntimeException('Failed reading uploaded chunk.');
                }
                stream_copy_to_stream($in, $out);
                fclose($in);
            }
        } finally {
            fclose($out);
            $this->cleanupDir($chunkDir);
        }

        $relativePath = "uploads/{$folder}/{$finalFilename}";

        return response()->json([
            'completed' => true,
            'path'      => $relativePath,
            'filename'  => $finalFilename,
            'url'       => asset($relativePath),
        ]);
    }

    private function cleanupDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        foreach (glob($dir . '/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        @rmdir($dir);
    }
}
