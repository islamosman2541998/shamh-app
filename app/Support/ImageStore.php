<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

/**
 * Uploaded images become WebP variants on the "public" disk.
 *
 * The stored "base" encodes the source size, e.g. "services/01J…_1000x600",
 * so URLs, srcset and width/height are computed without touching the disk.
 * Files: {base}-{width}.webp for each width in WIDTHS that fits the source
 * (or one file at the source width when it is smaller than all of them).
 *
 * Bases that are absolute URLs (seed placeholders) or plain asset paths
 * ("images/brand/logo.png") pass through.
 */
class ImageStore
{
    public const WIDTHS = [480, 960, 1600];

    public const DISK = 'public';

    public static function store(UploadedFile $file, string $dir): string
    {
        self::ensureMemory('256M'); // a decoded 12 MP phone photo needs ~50 MB per copy

        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decodePath($file->getRealPath())->orient();
        $w = $image->width();
        $h = $image->height();

        $base = trim($dir, '/').'/'.Str::lower((string) Str::ulid()).'_'.$w.'x'.$h;
        $quality = max(1, min(100, (int) settings('performance.image_quality', 80)));

        // Largest first, each smaller copy derived from the previous one: never two full-size copies in memory.
        $widths = array_reverse(self::widthsFor($w));
        foreach ($widths as $width) {
            $image->scaleDown(width: $width);
            Storage::disk(self::DISK)->put("$base-$width.webp", (string) $image->encode(new WebpEncoder(quality: $quality, strip: true)));
        }

        return $base;
    }

    /** Raise memory_limit to at least $min (never lowers it; -1 = unlimited stays). */
    public static function ensureMemory(string $min): void
    {
        $current = self::bytes((string) ini_get('memory_limit'));
        if ($current !== -1 && $current < self::bytes($min)) {
            @ini_set('memory_limit', $min);
        }
    }

    public static function bytes(string $value): int
    {
        $value = trim($value);
        if ($value === '-1') {
            return -1;
        }
        $n = (int) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => $n * 1024 ** 3,
            'm' => $n * 1024 ** 2,
            'k' => $n * 1024,
            default => $n,
        };
    }

    /** @return array<string, string> width => path, for a stored base */
    public static function variants(?string $base): array
    {
        $size = self::size($base);
        if (! $size) {
            return [];
        }

        $out = [];
        foreach (self::widthsFor($size[0]) as $w) {
            $out[(string) $w] = "$base-$w.webp";
        }

        return $out;
    }

    /** @return array{0:int,1:int}|null intrinsic width/height of a stored base */
    public static function size(?string $base): ?array
    {
        if ($base && preg_match('/_(\d+)x(\d+)$/', $base, $m)) {
            return [(int) $m[1], (int) $m[2]];
        }

        return null;
    }

    public static function url(?string $base, int $w = 960): ?string
    {
        if ($base === null || $base === '') {
            return null;
        }
        if (self::isRemote($base)) {
            return $base;
        }

        $variants = self::variants($base);
        if (! $variants) {
            return asset($base);
        }

        $pick = null;
        foreach ($variants as $width => $path) {
            if ((int) $width >= $w) {
                $pick = $path;
                break;
            }
        }

        return Storage::disk(self::DISK)->url($pick ?? end($variants));
    }

    public static function srcset(?string $base): string
    {
        if (! $base) {
            return '';
        }

        if (self::isRemote($base)) {
            if (! str_contains($base, 'images.unsplash.com')) {
                return '';
            }

            return collect(self::WIDTHS)
                ->map(fn ($w) => preg_replace('/([?&])w=\d+/', '${1}w='.$w, $base).' '.$w.'w')
                ->implode(', ');
        }

        return collect(self::variants($base))
            ->map(fn ($path, $w) => Storage::disk(self::DISK)->url($path).' '.$w.'w')
            ->implode(', ');
    }

    public static function delete(?string $base): void
    {
        if (! $base || self::isRemote($base)) {
            return;
        }

        $paths = array_values(self::variants($base));
        if ($paths) {
            Storage::disk(self::DISK)->delete($paths);
        }
    }

    public static function isRemote(string $base): bool
    {
        return str_starts_with($base, 'http://') || str_starts_with($base, 'https://') || str_starts_with($base, '//');
    }

    /** @return list<int> */
    protected static function widthsFor(int $sourceWidth): array
    {
        $fit = array_values(array_filter(self::WIDTHS, fn ($w) => $w <= $sourceWidth));

        return $fit ?: [$sourceWidth];
    }
}
