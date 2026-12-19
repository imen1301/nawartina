<?php
namespace App\Support;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media {
    public static function disk(): string { return config('shop.disk', 'public'); }

    public static function url(?string $path): ?string {
        if (!$path) return null;
        if (self::disk() === 'public') return secure_asset('storage/' . ltrim($path, '/')); 
        return Storage::disk(self::disk())->url($path);
    }

    /** Redimensionne (max 1600 px), compresse (WebP/JPEG) et enregistre l'image. */
    public static function store(UploadedFile $file, string $dir): string {
        [$binary, $ext] = self::optimize($file);
        $name = trim($dir, '/') . '/' . Str::random(32) . '.' . $ext;
        Storage::disk(self::disk())->put($name, $binary);
        return $name;
    }

    public static function delete(?string $path): void {
        if ($path) Storage::disk(self::disk())->delete($path);
    }

    private static function optimize(UploadedFile $file): array {
        $raw = file_get_contents($file->getRealPath());
        $ext = strtolower($file->guessExtension() ?: 'jpg');
        if ($ext === 'jpeg') $ext = 'jpg';
        if (!function_exists('imagecreatefromstring')) return [$raw, $ext];
        $img = @imagecreatefromstring($raw);
        if (!$img) return [$raw, $ext];

        // orientation EXIF (photos de téléphone)
        if ($ext === 'jpg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file->getRealPath());
            $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
            if ($angle) { $rot = imagerotate($img, $angle, 0); if ($rot) { imagedestroy($img); $img = $rot; } }
        }
        if (!imageistruecolor($img)) imagepalettetotruecolor($img);

        $w = imagesx($img); $h = imagesy($img); $max = 1600;
        if (max($w, $h) > $max) {
            $r = $max / max($w, $h);
            $nw = (int) round($w * $r); $nh = (int) round($h * $r);
            $res = imagecreatetruecolor($nw, $nh);
            imagealphablending($res, false); imagesavealpha($res, true);
            imagefill($res, 0, 0, imagecolorallocatealpha($res, 0, 0, 0, 127));
            imagecopyresampled($res, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img); $img = $res;
        }
        ob_start();
        if (function_exists('imagewebp')) {
            imagealphablending($img, false); imagesavealpha($img, true);
            imagewebp($img, null, 82); $ext = 'webp';
        } else {
            imagejpeg($img, null, 85); $ext = 'jpg';
        }
        $out = ob_get_clean();
        imagedestroy($img);
        return [$out, $ext];
    }
}
