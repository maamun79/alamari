<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait Sorted
{
    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort')->orderBy('id');
    }

    /** Text stored one item per line, returned as a clean array. */
    protected static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }
}
