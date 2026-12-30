<?php

namespace App\Models;

use App\Models\Concerns\IsEnquiry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    use IsEnquiry;

    protected $guarded = ['id'];
    protected $casts = ['travel_date' => 'date'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class)->withTrashed();
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(PrivateTransfer::class, 'private_transfer_id');
    }

    public function contactName(): string { return $this->name; }
    public function contactEmail(): ?string { return $this->email; }
    public function contactPhone(): ?string { return $this->phone; }
    public function enquiryLabel(): string { return $this->tour?->title ?? $this->transfer?->title ?? 'travel'; }
    public function summary(): string
    {
        return $this->tour?->title ?? $this->transfer?->title ?? 'General enquiry';
    }
}
