<?php

namespace App\Models;

use App\Models\Concerns\IsEnquiry;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use IsEnquiry;

    protected $guarded = ['id'];

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function contactName(): string { return $this->full_name; }
    public function contactEmail(): ?string { return $this->email; }
    public function contactPhone(): ?string { return $this->phone; }
    public function enquiryLabel(): string { return 'contact'; }
    public function summary(): string { return $this->subject; }
}
