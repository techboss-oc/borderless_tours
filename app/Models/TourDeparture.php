<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourDeparture extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['departs_on' => 'date', 'returns_on' => 'date', 'price' => 'decimal:2'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
