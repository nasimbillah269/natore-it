<?php

namespace App\Support;

/**
 * Serves smaller WebP copies of large uploaded images (logo, software screenshots).
 *
 * A copy is made once per width, the first time it is asked for, and stored in
 * public/images/cache/{width}/. It is remade when the original file changes.
 * If anything fails (GD missing, unreadable file, ...), the original image URL is used.
 */
class Img
{
    /** URL of a WebP copy of $path (relative to /public), at most $width px wide. */
    public static function url($path, $width)
    {
        $path = ltrim((string) $path, '/');
        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $src = public_path($path);
        $original = asset($path);
        if (!is_file($src) || !function_exists('imagewebp')) {
            return $original;
        }

        $name = pathinfo($path, PATHINFO_FILENAME) . '-' . substr(md5($path), 0, 6) . '.webp';
        $rel = 'images/cache/' . (int) $width . '/' . $name;
        $dest = public_path($rel);

        if (!is_file($dest) || filemtime($dest) < filemtime($src)) {
            if (!self::make($src, $dest, (int) $width)) {
                return $original;
            }
        }

        return asset($rel) . '?v=' . filemtime($dest);
    }

    /** "url 640w, url 1000w, ..." for the srcset attribute. */
    public static function srcset($path, array $widths)
    {
        $parts = [];
        foreach ($widths as $w) {
            $parts[] = self::url($path, $w) . ' ' . $w . 'w';
        }
        return implode(', ', $parts);
    }

    private static function make($src, $dest, $width)
    {
        try {
            $info = @getimagesize($src);
            if (!$info) {
                return false;
            }
            switch ($info[2]) {
                case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($src); break;
                case IMAGETYPE_PNG:  $im = @imagecreatefrompng($src); break;
                case IMAGETYPE_WEBP: $im = @imagecreatefromwebp($src); break;
                case IMAGETYPE_GIF:  $im = @imagecreatefromgif($src); break;
                default: return false;
            }
            if (!$im) {
                return false;
            }

            if (!imageistruecolor($im)) {
                imagepalettetotruecolor($im);
            }
            imagealphablending($im, true);
            imagesavealpha($im, true);

            $w = imagesx($im);
            $h = imagesy($im);
            if ($w > $width) {
                $nh = (int) round($h * $width / $w);
                $out = imagecreatetruecolor($width, $nh);
                imagealphablending($out, false);
                imagesavealpha($out, true);
                imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
                imagecopyresampled($out, $im, 0, 0, 0, 0, $width, $nh, $w, $h);
                imagedestroy($im);
                $im = $out;
            }

            if (!is_dir(dirname($dest))) {
                @mkdir(dirname($dest), 0755, true);
            }
            $tmp = $dest . '.' . uniqid() . '.tmp';
            $ok = imagewebp($im, $tmp, 82);
            imagedestroy($im);
            if (!$ok || !@rename($tmp, $dest)) {
                @unlink($tmp);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
