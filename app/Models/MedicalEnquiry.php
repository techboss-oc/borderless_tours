<?php

namespace App\Models;

use App\Models\Concerns\IsEnquiry;
use Illuminate\Database\Eloquent\Model;

class MedicalEnquiry extends Model
{
    use IsEnquiry;

    protected $guarded = ['id'];
    protected $casts = ['preferred_date' => 'date', 'consent' => 'boolean'];

    public function contactName(): string { return $this->full_name; }
    public function contactEmail(): ?string { return $this->email; }
    public function contactPhone(): ?string { return $this->phone; }
    public function enquiryLabel(): string { return 'medical travel'; }
    public function summary(): string
    {
        return $this->treatment_type ?: 'Medical travel enquiry';
    }
}
