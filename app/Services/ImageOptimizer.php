<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Throwable;

/**
 * Mengecilkan foto yang diunggah agar tidak menyimpan gambar kamera berukuran
 * besar apa adanya. Kompresi di browser (public/js/app.js) sudah menangani
 * sebagian besar kasus; kelas ini menjadi pengaman di sisi server untuk
 * unggahan langsung, API, atau browser yang tidak mendukung canvas.
 */
class ImageOptimizer
{
    public function __construct(private int $maxDimension = 1200) {}

    public function optimize(?UploadedFile $file): ?UploadedFile
    {
        if (! $file || ! function_exists('imagecreatefromstring')) {
            return $file;
        }

        $path = $file->getRealPath();

        if (! $path || ! is_file($path)) {
            return $file;
        }

        $info = @getimagesize($path);

        if (! $info || empty($info[0]) || empty($info[1])) {
            return $file;
        }

        [$width, $height] = $info;

        if (max($width, $height) <= $this->maxDimension) {
            return $file;
        }

        $contents = @file_get_contents($path);
        $source = $contents !== false ? @imagecreatefromstring($contents) : false;

        if (! $source) {
            return $file;
        }

        $scale = $this->maxDimension / max($width, $height);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $mime = $info['mime'] ?? $file->getMimeType() ?? 'image/jpeg';
        $extension = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $temporary = tempnam(sys_get_temp_dir(), 'artega-foto-');

        if ($temporary === false) {
            imagedestroy($source);
            imagedestroy($canvas);

            return $file;
        }

        $saved = match ($mime) {
            'image/png' => imagepng($canvas, $temporary, 8),
            'image/webp' => function_exists('imagewebp')
                ? imagewebp($canvas, $temporary, 82)
                : imagejpeg($canvas, $temporary, 82),
            default => imagejpeg($canvas, $temporary, 82),
        };

        imagedestroy($source);
        imagedestroy($canvas);

        if (! $saved) {
            @unlink($temporary);

            return $file;
        }

        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME).'.'.$extension;

        try {
            return new UploadedFile($temporary, $name, $mime, null, true);
        } catch (Throwable) {
            @unlink($temporary);

            return $file;
        }
    }
}
