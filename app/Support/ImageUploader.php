<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Простая обработка загружаемых изображений средствами GD:
 * обрезка по центру и приведение к размерам вёрстки.
 */
class ImageUploader
{
    public static function store(
        UploadedFile $file,
        string $directory = 'gods',
        int $width = 900,
        int $height = 600
    ): string {
        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if ($source === false) {
            throw new RuntimeException('Не удалось прочитать загруженное изображение.');
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        // Обрезаем исходник по центру под пропорции карточки.
        $targetRatio = $width / $height;
        $sourceRatio = $sourceWidth / $sourceHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($sourceHeight * $targetRatio);
            $sourceX = (int) (($sourceWidth - $cropWidth) / 2);
            $sourceY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth / $targetRatio);
            $sourceX = 0;
            $sourceY = (int) (($sourceHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($width, $height);
        if ($canvas === false) {
            throw new RuntimeException('Не удалось создать изображение.');
        }

        // Прозрачные PNG заливаем светлым фоном в тон вёрстки.
        $background = imagecolorallocate($canvas, 240, 230, 216);
        imagefill($canvas, 0, 0, $background);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $sourceX,
            $sourceY,
            $width,
            $height,
            $cropWidth,
            $cropHeight
        );

        $path = trim($directory, '/').'/'.Str::random(24).'.jpg';

        ob_start();
        imagejpeg($canvas, null, 88);
        $contents = (string) ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        Storage::disk('public')->put($path, $contents);

        return $path;
    }
}
