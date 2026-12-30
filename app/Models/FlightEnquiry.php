<?php

namespace App\Models;

use App\Models\Concerns\IsEnquiry;
use Illuminate\Database\Eloquent\Model;

class FlightEnquiry extends Model
{
    use IsEnquiry;

    protected $guarded = ['id'];
    protected $casts = ['departure_date' => 'date', 'return_date' => 'date'];

    public function contactName(): string { return $this->full_name; }
    public function contactEmail(): ?string { return $this->email; }
    public function contactPhone(): ?string { return $this->phone; }
    public function enquiryLabel(): string { return 'flight'; }
    public function summary(): string
    {
        return $this->departure_airport.' → '.$this->destination_airport.' ('.($this->trip_type === 'oneway' ? 'one-way' : 'return').')';
    }
}
