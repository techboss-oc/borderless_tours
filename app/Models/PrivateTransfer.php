<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Model;

class PrivateTransfer extends Model
{
    use Sluggable;

    protected $guarded = ['id'];
    protected $casts = [
        'locations' => 'array',
        'gallery' => 'array',
        'price' => 'decimal:2',
        'is_published' => 'boolean',
    ];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort_order');
    }

    public function getPriceLabelAttribute(): ?string
    {
        return $this->price !== null ? money($this->price, $this->currency) : null;
    }
}
