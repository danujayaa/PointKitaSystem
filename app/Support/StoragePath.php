<?php

namespace App\Support;

use App\Models\Core\Store;
use Illuminate\Support\Str;

class StoragePath
{
    public static function storeBase(Store|string|null $store): string
    {
        $slug = $store instanceof Store
            ? Str::slug($store->name)
            : Str::slug((string) $store);

        return 'stores/' . ($slug ?: 'unknown-store');
    }

    public static function category(
        Store|string|null $store,
        string $category,
        bool $withDate = true
    ): string {
        $path = self::storeBase($store) . '/' . trim($category, '/');

        if ($withDate) {
            $path .= '/' . now()->format('Y/m');
        }

        return $path;
    }

    public static function filename(
        string $prefix,
        string $extension,
        ?int $maxPrefixLength = 60
    ): string {
        $slug = Str::slug($prefix);

        if (strlen($slug) > $maxPrefixLength) {
            $slug = substr($slug, 0, $maxPrefixLength);
        }

        $slug = $slug ?: 'file';

        return sprintf(
            '%s_%s_%s.%s',
            $slug,
            now()->format('Ymd_His'),
            Str::lower(Str::random(6)),
            strtolower($extension)
        );
    }
}
