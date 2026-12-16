<?php
namespace App\Support;
class Media
{
    /** Resolve a stored image path to a public URL. Seeded assets live in public/images,
        admin uploads live on the public storage disk. */
    public static function url(?string $path, ?string $fallback = 'images/gallery-1.jpg'): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return asset($fallback);
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }
        return asset('storage/' . $path);
    }
}
