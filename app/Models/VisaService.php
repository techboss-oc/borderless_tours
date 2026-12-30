<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisaService extends Model
{
    use Sluggable;

    protected $guarded = ['id'];
    protected $casts = [
        'requirements' => 'array',
        'documents' => 'array',
        'price' => 'decimal:2',
        'is_uae_deal' => 'boolean',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function enquiries(): HasMany
    {
        return $this->hasMany(VisaEnquiry::class);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort_order');
    }

    public function getPriceLabelAttribute(): ?string
    {
        return $this->price !== null ? money($this->price, $this->currency) : null;
    }
}
