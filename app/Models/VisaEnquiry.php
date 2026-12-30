<?php

namespace App\Models;

use App\Models\Concerns\IsEnquiry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisaEnquiry extends Model
{
    use IsEnquiry;

    protected $guarded = ['id'];
    protected $casts = ['travel_date' => 'date'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(VisaService::class, 'visa_service_id');
    }

    public function contactName(): string { return $this->full_name; }
    public function contactEmail(): ?string { return $this->email; }
    public function contactPhone(): ?string { return $this->phone; }
    public function enquiryLabel(): string { return 'visa'; }
    public function summary(): string
    {
        return trim(($this->service?->title ?? $this->destination_country).($this->visa_category ? ' – '.$this->visa_category : ''));
    }
}
