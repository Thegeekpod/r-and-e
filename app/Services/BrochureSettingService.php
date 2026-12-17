<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrochureSettingService
{
    /**
     * Handle brochure file upload and optional removal for a page module.
     *
     * @return list<string> Field keys handled by this helper so callers skip them in text loops.
     */
    public static function handle(Request $request, string $prefix, string $folder, string $group): array
    {
        $fileKey = "{$prefix}_brochure_file";
        $removeKey = "remove_{$prefix}_brochure_file";

        $request->validate([
            $fileKey => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:20480'],
        ], [
            "{$fileKey}.mimes" => 'Brochure must be a PDF, DOC, DOCX, or image file.',
            "{$fileKey}.max"   => 'Brochure file size must not exceed 20 MB.',
        ]);

        $uploadPath = public_path("uploads/{$folder}");
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if ($request->hasFile($fileKey)) {
            self::deletePreviousFile(SiteSetting::get($fileKey), $folder);

            $file = $request->file($fileKey);
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $base = $base !== '' ? Str::limit($base, 60, '') : $fileKey;
            $filename = time() . '_' . $base . '.' . $ext;
            $file->move($uploadPath, $filename);

            SiteSetting::set($fileKey, "uploads/{$folder}/{$filename}", 'file', $group);
        } elseif ($request->boolean($removeKey)) {
            self::deletePreviousFile(SiteSetting::get($fileKey), $folder);
            SiteSetting::set($fileKey, '', 'file', $group);
        }

        return [$fileKey, $removeKey];
    }

    private static function deletePreviousFile(?string $relativePath, string $folder): void
    {
        if (!$relativePath || !str_starts_with($relativePath, "uploads/{$folder}/")) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
