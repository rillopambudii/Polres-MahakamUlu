<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

/**
 * Upload gambar terstandar (PRD §7): re-encode WebP, nama UUID, crop opsional.
 * Selalu re-render gambar sehingga metadata/script berbahaya ikut terbuang.
 */
class ImageUploadService
{
    /**
     * Simpan gambar ke disk public. Jika $width & $height diisi → crop "cover".
     *
     * @return string Path relatif di disk public (mis. "articles/uuid.webp")
     */
    public function store(UploadedFile $file, string $dir, ?int $width = null, ?int $height = null, int $quality = 82): string
    {
        $manager = new ImageManager(new GdDriver);
        $img = $manager->read($file->getRealPath());

        if ($width && $height) {
            $img->cover($width, $height);          // crop rasio tetap
        } elseif ($width) {
            $img->scaleDown($width);               // batasi lebar, jaga rasio
        }

        $path = trim($dir, '/').'/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, (string) $img->toWebp($quality));

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
