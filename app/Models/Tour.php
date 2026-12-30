<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    use HasFactory, Sluggable, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'inclusions' => 'array',
        'exclusions' => 'array',
        'faqs' => 'array',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class, 'tour_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(TourImage::class)->orderBy('sort_order');
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TourItinerary::class)->orderBy('day_number')->orderBy('sort_order');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(TourDeparture::class)->orderBy('departs_on');
    }

    public function upcomingDepartures(): HasMany
    {
        return $this->departures()->whereDate('departs_on', '>=', now()->toDateString());
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    /** Price the customer actually pays from (discount if set and lower). */
    public function getCurrentPriceAttribute(): ?float
    {
        if ($this->discount_price !== null && $this->price !== null && (float) $this->discount_price < (float) $this->price) {
            return (float) $this->discount_price;
        }

        return $this->price !== null ? (float) $this->price : null;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discount_price !== null && $this->price !== null && (float) $this->discount_price < (float) $this->price;
    }

    public function getPriceLabelAttribute(): ?string
    {
        return $this->current_price !== null ? money($this->current_price, $this->currency) : null;
    }

    public function getOldPriceLabelAttribute(): ?string
    {
        return $this->has_discount ? money($this->price, $this->currency) : null;
    }

    public function getDurationLabelAttribute(): ?string
    {
        if ($this->duration) {
            return $this->duration;
        }
        if ($this->days) {
            return $this->days.' Days'.($this->nights ? ' / '.$this->nights.' Nights' : '');
        }

        return null;
    }

    public function getImageUrlAttribute(): string
    {
        return media_url($this->featured_image);
    }
}

