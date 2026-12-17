<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slugger
{
    public static function unique(string $value, string $modelClass, string $column = 'slug', ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $base = $base !== '' ? $base : 'item';
        $slug = $base;
        $counter = 2;

        while (self::exists($modelClass, $column, $slug, $ignoreId)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private static function exists(string $modelClass, string $column, string $slug, ?int $ignoreId): bool
    {
        $query = $modelClass::query()->where($column, $slug);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->exists();
    }
}
