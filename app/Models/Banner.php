<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class Banner extends Model
{
    use HasFactory;
    protected $guarded = [];

    public const UPLOAD_DIR = 'public/uploads/banner/';

    public function category()
    {
        return $this->hasOne(BannerCategory::class, 'id', 'category_id')->select('id', 'name', 'placement');
    }

    /**
     * Store an uploaded banner image with a sanitized, length-bounded filename under public/uploads/banner/.
     */
    public static function storeUploadedImage(UploadedFile $file, string $prefix): string
    {
        $uploadPath = self::UPLOAD_DIR;
        if (!File::isDirectory($uploadPath)) {
            File::makeDirectory($uploadPath, 0775, true);
        }

        $originalName = $file->getClientOriginalName();
        $rawBase = pathinfo($originalName, PATHINFO_FILENAME);
        $safeBase = trim((string) preg_replace('/[^a-zA-Z0-9_-]+/', '-', (string) $rawBase), '-_');
        $safeBase = substr($safeBase !== '' ? $safeBase : 'banner', 0, 60);

        $rawExt = strtolower((string) ($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg'));
        $safeExt = preg_replace('/[^a-z0-9]/', '', $rawExt) ?: 'jpg';

        $safePrefix = trim((string) preg_replace('/[^a-zA-Z0-9_-]+/', '-', $prefix), '-_');
        $safePrefix = substr($safePrefix !== '' ? $safePrefix : 'img', 0, 30);

        $name = time() . '-' . $safePrefix . '-' . $safeBase . '.' . $safeExt;
        if (File::exists($uploadPath . $name)) {
            $name = time() . '-' . $safePrefix . '-' . $safeBase . '-' . substr(str_replace('.', '', uniqid('', true)), -6) . '.' . $safeExt;
        }

        $file->move($uploadPath, $name);

        return $uploadPath . $name;
    }

    /**
     * Delete existing banner files from disk if present.
     *
     * @param  array<int, string|null>  $paths
     */
    public static function deleteUploadedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (is_string($path) && $path !== '' && File::exists($path)) {
                File::delete($path);
            }
        }
    }
}
