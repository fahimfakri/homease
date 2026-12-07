<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageProcessor
{
    public const MAX_WIDTH = 1280;

    public const MAX_FILE_SIZE = 300 * 1024;

    private const QUALITY_STEPS = [82, 70, 55, 40, 25, 15];

    /**
     * Process an uploaded photo: downscale to MAX_WIDTH and compress as JPEG
     * (or PNG when the alpha channel is used), targeting MAX_FILE_SIZE.
     *
     * @return array{data: string, mime_type: string}
     */
    public function process(UploadedFile $file): array
    {
        $source = $this->createImage($file);

        if ($source === false) {
            throw new ImageProcessingException('The photo could not be processed as an image.');
        }

        if (! $this->applyExifOrientation($file, $source)) {
            imagedestroy($source);
            throw new ImageProcessingException('The photo could not be processed as an image.');
        }

        $hasAlpha = $this->hasTransparency($source);
        [$width, $height] = [imagesx($source), imagesy($source)];

        if ($width > self::MAX_WIDTH) {
            $scaled = imagescale($source, self::MAX_WIDTH, (int) round($height * self::MAX_WIDTH / $width), IMG_BICUBIC);

            if ($scaled !== false) {
                imagedestroy($source);
                $source = $scaled;
            }
        }

        try {
            if ($hasAlpha) {
                // JPEG has no alpha: keep transparency by falling back to PNG,
                // which compresses flat-color images well.
                return ['data' => $this->toPng($source), 'mime_type' => 'image/png'];
            }

            foreach (self::QUALITY_STEPS as $quality) {
                $jpeg = $this->toJpeg($source, $quality);

                if (strlen($jpeg) <= self::MAX_FILE_SIZE) {
                    return ['data' => $jpeg, 'mime_type' => 'image/jpeg'];
                }
            }

            // Extremely rare (tiny dimensions would fit earlier): accept the smallest JPEG.
            return ['data' => $jpeg, 'mime_type' => 'image/jpeg'];
        } finally {
            imagedestroy($source);
        }
    }

    /**
     * @return resource|false
     */
    private function createImage(UploadedFile $file): \GdImage|bool
    {
        $content = file_get_contents($file->getRealPath());

        if ($content === false) {
            return false;
        }

        return match ($file->getMimeType()) {
            'image/webp' => @imagecreatefromwebp($content) !== false ? imagecreatefromwebp($content) : false,
            default => @imagecreatefromstring($content),
        };
    }

    /**
     * Rotate/flip the image according to its EXIF orientation tag, so photos
     * taken on phones appear upright. Needs the exif extension; JPEG only.
     *
     * @return bool false when the image could not be re-created.
     */
    private function applyExifOrientation(UploadedFile $file, \GdImage &$image): bool
    {
        if (
            ! function_exists('exif_read_data')
            || ! in_array($file->getMimeType(), ['image/jpeg', 'image/jpg'], true)
        ) {
            return true;
        }

        try {
            $exif = @exif_read_data($file->getRealPath());
        } catch (\Throwable) {
            $exif = false;
        }

        $orientation = is_array($exif) && isset($exif['Orientation'])
            ? (int) $exif['Orientation']
            : 1;

        if ($orientation <= 1 || $orientation > 8) {
            return true;
        }

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image, // 2, 4, 5, 7 (mirrored variants) are rare on phones.
        };

        if ($rotated === false) {
            return false;
        }

        if ($rotated !== $image) {
            imagedestroy($image);
            $image = $rotated;
        }

        return true;
    }

    private function hasTransparency(\GdImage $image): bool
    {
        $width = imagesx($image);
        $height = imagesy($image);

        // Sampling: full scan would be far too slow for large photos.
        $step = max(1, (int) floor(sqrt(($width * $height) / 10000)));

        for ($x = 0; $x < $width; $x += $step) {
            for ($y = 0; $y < $height; $y += $step) {
                if ((imagecolorat($image, $x, $y) >> 24) & 0x7F) {
                    return true;
                }
            }
        }

        return false;
    }

    private function toJpeg(\GdImage $image, int $quality): string
    {
        $width = imagesx($image);
        $height = imagesy($image);

        // imagecreatefromwebp may return palette or truecolor; JPEG write
        // needs truecolor. imageistruecolor is unavailable for re-creation,
        // so always re-create via a truecolor canvas copy.
        $truecolor = imagecreatetruecolor($width, $height);
        imagecopy($truecolor, $image, 0, 0, 0, 0, $width, $height);
        imagealphablending($truecolor, false);
        imagesavealpha($truecolor, true);

        ob_start();
        imagejpeg($truecolor, null, $quality);
        imagedestroy($truecolor);

        return (string) ob_get_clean();
    }

    private function toPng(\GdImage $image): string
    {
        ob_start();
        imagepng($image, null, 6);
        $png = (string) ob_get_clean();

        // A PNG of a photo is almost always larger than the budget; if so,
        // transparency is lost but size is kept: composite onto white as JPEG.
        if (strlen($png) > self::MAX_FILE_SIZE) {
            $width = imagesx($image);
            $height = imagesy($image);

            $canvas = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefill($canvas, 0, 0, $white);
            imagecopy($canvas, $image, 0, 0, 0, 0, $width, $height);

            foreach (self::QUALITY_STEPS as $quality) {
                $jpeg = $this->toJpeg($canvas, $quality);

                if (strlen($jpeg) <= self::MAX_FILE_SIZE) {
                    imagedestroy($canvas);

                    return $jpeg;
                }
            }

            imagedestroy($canvas);

            return $jpeg;
        }

        return $png;
    }
}
