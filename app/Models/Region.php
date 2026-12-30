<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Region extends Model
{
    use Sluggable;

    protected $slugSource = 'name';
    protected $guarded = ['id'];
    protected $casts = ['is_published' => 'boolean'];

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }

    public function tours(): HasManyThrough
    {
        return $this->hasManyThrough(Tour::class, Destination::class);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort_order');
    }
}
