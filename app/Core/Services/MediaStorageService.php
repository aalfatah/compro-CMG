<?php

namespace App\Core\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use InvalidArgumentException;

class MediaStorageService
{
    /**
     * Allowed image extensions and MIME types for CMS media uploads.
     * SVG is excluded by default from arbitrary uploads to prevent stored XSS, unless strictly sanitized.
     */
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Store an uploaded image inside public/uploads/{folder} and delete the old uploaded file if applicable.
     */
    public function replaceImage(?UploadedFile $file, string $folder, ?string $oldPath = null, int $maxSizeKb = 4096): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $this->validateImage($file, $maxSizeKb);

        $safeFolder = trim(preg_replace('/[^a-z0-9\-_]/i', '', $folder), '/');
        $mime = $file->getMimeType();
        $ext = self::ALLOWED_MIMES[$mime] ?? strtolower($file->getClientOriginalExtension());
        $filename = Str::uuid()->toString().'.'.$ext;

        $relativeDir = "uploads/{$safeFolder}";
        $targetDir = public_path($relativeDir);
        if (! File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $file->move($targetDir, $filename);

        if ($oldPath) {
            $this->deleteIfUploaded($oldPath);
        }

        return "{$relativeDir}/{$filename}";
    }

    /**
     * Delete a previously uploaded file only if it resides in public/uploads/ (never deletes static seeded assets).
     */
    public function deleteIfUploaded(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (! str_starts_with($normalized, 'uploads/')) {
            return;
        }

        $fullPath = public_path($normalized);
        $uploadsRoot = realpath(public_path('uploads'));
        $resolvedTarget = realpath($fullPath);

        if ($uploadsRoot && $resolvedTarget && str_starts_with($resolvedTarget, $uploadsRoot) && File::isFile($resolvedTarget)) {
            File::delete($resolvedTarget);
        }
    }

    private function validateImage(UploadedFile $file, int $maxSizeKb): void
    {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('Uploaded file is invalid.');
        }

        $sizeKb = ($file->getSize() ?? 0) / 1024;
        if ($sizeKb > $maxSizeKb) {
            throw new InvalidArgumentException("Image exceeds maximum allowed size of {$maxSizeKb} KB.");
        }

        $mime = $file->getMimeType();
        if (! array_key_exists((string) $mime, self::ALLOWED_MIMES)) {
            throw new InvalidArgumentException('Unsupported image format. Allowed: JPG, PNG, WebP.');
        }

        if (@getimagesize($file->getRealPath()) === false) {
            throw new InvalidArgumentException('Uploaded file is not a valid image binary.');
        }
    }
}
