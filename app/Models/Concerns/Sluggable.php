<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Generates a unique slug from `$slugSource` on creation (or when the slug is blank). */
trait Sluggable
{
    protected static function bootSluggable(): void
    {
        static::saving(function ($model) {
            $source = $model->slugSource ?? 'title';
            if (blank($model->slug) && filled($model->{$source})) {
                $model->slug = static::uniqueSlug($model->{$source}, $model->getKey());
            } elseif (filled($model->slug) && $model->isDirty('slug')) {
                $model->slug = static::uniqueSlug($model->slug, $model->getKey());
            }
        });
    }

    public static function uniqueSlug(string $value, $ignoreId = null): string
    {
        $base = Str::slug($value) ?: Str::lower(Str::random(8));
        $slug = $base;
        $i = 2;
        while (static::query()
            ->when(in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive(static::class)), fn ($q) => $q->withTrashed())
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

