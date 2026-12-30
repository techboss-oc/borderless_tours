<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Secure image handling.
 *
 * Every upload is verified with getimagesize(), decoded and RE-ENCODED with GD (this strips any
 * embedded payload/metadata), resized to a sensible maximum and stored together with responsive
 * variants (480 / 960 / 1440 px) that <x-media> exposes through srcset.
 * SVG and other non-raster formats are deliberately rejected.
 */
class ImageService
{
    public const WIDTHS = [480, 960, 1440];

    public const MAX_WIDTH = 2000;

    public const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    public static function variant(string $path, int $width): string
    {
        return preg_replace('/(\.[a-z0-9]+)$/i', '-'.$width.'$1', $path);
    }

    public function store(UploadedFile $file, string $dir = 'uploads', ?int $maxWidth = null): string
    {
        return $this->process($file->getRealPath(), $dir, $maxWidth ?? self::MAX_WIDTH);
    }

    /** Import a trusted file from disk (used by seeders). */
    public function storeFromPath(string $absolutePath, string $dir = 'uploads', ?int $maxWidth = null, ?string $preferredName = null): string
    {
        return $this->process($absolutePath, $dir, $maxWidth ?? self::MAX_WIDTH, $preferredName);
    }

    public function delete(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http', '/'])) {
            return;
        }
        $disk = Storage::disk('public');
        $disk->delete($path);
        if (! app()->runningUnitTests()) {
            @unlink(public_path('media/'.ltrim($path, '/')));
        }
        foreach (self::WIDTHS as $w) {
            $variant = self::variant($path, $w);
            $disk->delete($variant);
            if (! app()->runningUnitTests()) {
                @unlink(public_path('media/'.ltrim($variant, '/')));
            }
        }
    }

    protected function process(string $file, string $dir, int $maxWidth, ?string $preferredName = null): string
    {
        if (! function_exists('imagecreatefromstring')) {
            throw new RuntimeException('The PHP GD extension is required for image uploads.');
        }
        @ini_set('memory_limit', '512M');

        $info = @getimagesize($file);
        if (! $info || ! in_array($info['mime'], self::ALLOWED_MIMES, true)) {
            throw new RuntimeException('Unsupported or invalid image. Allowed: JPG, PNG, WebP.');
        }

        $source = @imagecreatefromstring((string) file_get_contents($file));
        if (! $source) {
            throw new RuntimeException('The image could not be processed.');
        }

        $source = $this->fixOrientation($source, $file, $info['mime']);
        $hasAlpha = $info['mime'] !== 'image/jpeg';
        [$ext, $writer] = $this->encoder($hasAlpha);

        $base = $preferredName !== null && trim($preferredName) !== ''
            ? Str::slug($preferredName)
            : Str::lower(Str::random(24));
        if ($base === '') {
            $base = Str::lower(Str::random(24));
        }

        $name = trim($dir, '/').'/'.$base.'.'.$ext;
        $disk = Storage::disk('public');

        $w = imagesx($source);
        $h = imagesy($source);

        $main = $this->resize($source, $w, $h, min($w, $maxWidth), $hasAlpha);
        $mainBytes = $this->encode($main, $writer);
        $disk->put($name, $mainBytes);
        $this->mirrorToPublic($name, $mainBytes);

        foreach (self::WIDTHS as $target) {
            $variant = $this->resize($source, $w, $h, min($w, $target), $hasAlpha);
            $variantPath = self::variant($name, $target);
            $variantBytes = $this->encode($variant, $writer);
            $disk->put($variantPath, $variantBytes);
            $this->mirrorToPublic($variantPath, $variantBytes);
            imagedestroy($variant);
        }
        imagedestroy($main);
        imagedestroy($source);

        return $name;
    }

    protected function mirrorToPublic(string $relativePath, string $bytes): void
    {
        if (app()->runningUnitTests()) {
            return;
        }
        $target = public_path('media/'.ltrim($relativePath, '/'));
        $folder = dirname($target);
        if (! is_dir($folder)) {
            @mkdir($folder, 0755, true);
        }
        @file_put_contents($target, $bytes);
    }

    protected function resize($src, int $w, int $h, int $targetW, bool $alpha)
    {
        $targetH = (int) round($h * ($targetW / $w));
        $dst = imagecreatetruecolor($targetW, $targetH);
        if ($alpha) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $w, $h);

        return $dst;
    }

    /** @return array{0:string,1:string} */
    protected function encoder(bool $alpha): array
    {
        if (function_exists('imagewebp')) {
            return ['webp', 'webp'];
        }

        return $alpha ? ['png', 'png'] : ['jpg', 'jpeg'];
    }

    protected function encode($image, string $writer): string
    {
        ob_start();
        match ($writer) {
            'webp' => imagewebp($image, null, 82),
            'png' => imagepng($image, null, 6),
            default => imagejpeg($image, null, 84),
        };

        return (string) ob_get_clean();
    }

    protected function fixOrientation($image, string $file, string $mime)
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return $image;
        }
        $exif = @exif_read_data($file);
        $orientation = $exif['Orientation'] ?? 1;
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated ?: $image;
    }
}

