<?php

namespace App\Models\Concerns;

use App\Services\WhatsAppService;

/**
 * Shared behaviour for every customer enquiry model (status handling, WhatsApp reply link, admin helpers).
 * Models must implement contactName(), contactEmail(), contactPhone(), enquiryLabel() and summary().
 */
trait IsEnquiry
{
    public function scopeStatus($query, ?string $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeNewOnly($query)
    {
        return $query->where('status', 'new');
    }

    public function getStatusLabelAttribute(): string
    {
        return config('borderless.enquiry_statuses.'.$this->status, ucfirst((string) $this->status));
    }

    /** wa.me link to message the customer directly from the admin panel. */
    public function getWhatsappReplyUrlAttribute(): ?string
    {
        $text = "Hello {$this->contactName()}, this is Borderless Priority Tours following up on your {$this->enquiryLabel()} enquiry.";

        return app(WhatsAppService::class)->linkTo($this->contactPhone(), $text);
    }

    abstract public function contactName(): string;

    abstract public function contactEmail(): ?string;

    abstract public function contactPhone(): ?string;

    abstract public function enquiryLabel(): string;

    abstract public function summary(): string;
}

