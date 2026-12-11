<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Image paths stored on content models are either:
 *  - a full URL (https://...),
 *  - a file shipped in public/ (e.g. images/partners/partner-1.svg), or
 *  - an upload on the "public" disk (e.g. uploads/partners/abc.png).
 */
class Media
{
    public const UPLOAD_DIR = 'uploads';

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, self::UPLOAD_DIR.'/')) {
            return Storage::disk('public')->url($path);
        }

        return asset($path);
    }

    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store(self::UPLOAD_DIR.'/'.$folder, 'public');
    }

    /** Deletes the file only if it is one of our uploads (never files shipped in public/). */
    public static function delete(?string $path): void
    {
        if ($path && Str::startsWith($path, self::UPLOAD_DIR.'/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
