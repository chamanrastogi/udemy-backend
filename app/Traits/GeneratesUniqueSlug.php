<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait GeneratesUniqueSlug
{
    /**
     * Generate a unique slug for the given model and column.
     *
     * @param  class-string  $modelClass
     */
    protected function generateUniqueSlug(
        string $modelClass,
        string $column,
        string $value,
        ?int $ignoreId = null,
    ): string {
        $base = Str::slug($value) ?: Str::random(10);
        $slug = $base;
        $suffix = 2;

        while ($modelClass::where($column, $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
