<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\PrivateTransfer;
use App\Models\Tour;
use App\Models\VisaService;

/**
 * Builds WhatsApp deep links ("click to chat") with contextual pre-filled messages.
 * Every template is configurable from Admin > Website Settings.
 */
class WhatsAppService
{
    /** Normalise a phone number to the digits-only international form wa.me expects. */
    public function normalise(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            // Local format (e.g. 0701 444 1488) -> prepend default country code.
            $digits = config('borderless.whatsapp_default_country_code', '234').substr($digits, 1);
        }

        return $digits;
    }

    public function number(): string
    {
        return $this->normalise(setting('whatsapp_number'));
    }

    public function link(?string $message = null): string
    {
        $url = 'https://wa.me/'.$this->number();
        $message = $message ?: $this->general();

        return $url.'?text='.rawurlencode($message);
    }

    /** Link to chat with an arbitrary customer number (used from the admin enquiry screens). */
    public function linkTo(?string $phone, ?string $message = null): ?string
    {
        $n = $this->normalise($phone);
        if ($n === '') {
            return null;
        }

        return 'https://wa.me/'.$n.($message ? '?text='.rawurlencode($message) : '');
    }

    public function general(): string
    {
        return (string) setting('wa_default_greeting');
    }

    public function contact(): string
    {
        return (string) setting('wa_contact_template');
    }

    public function medical(): string
    {
        return (string) setting('wa_medical_template');
    }

    public function flight(): string
    {
        return (string) setting('wa_flight_template');
    }

    public function tour(Tour $tour): string
    {
        return $this->fill((string) setting('wa_tour_template'), [
            'tour' => $tour->title,
            'destination' => $tour->destination?->name ?? $tour->country ?? 'To be confirmed',
            'price' => $tour->price_label ?: 'Price on request',
            'duration' => $tour->duration_label ?: 'Flexible',
            'url' => route('tours.show', $tour),
        ]);
    }

    public function visa(?VisaService $service = null): string
    {
        return $this->fill((string) setting('wa_visa_template'), [
            'service' => $service?->title ?? 'Visa assistance',
            'country' => $service?->country ?? 'Various destinations',
        ]);
    }

    public function transfer(?PrivateTransfer $transfer = null): string
    {
        return $this->fill((string) setting('wa_transfer_template'), [
            'service' => $transfer?->title ?? 'Private transfer',
            'vehicle' => $transfer?->vehicle_type ?? 'vehicle to be advised',
        ]);
    }

    public function article(BlogPost $post): string
    {
        return "Hello Borderless Priority Tours,\nI just read \"{$post->title}\" on your website and would like to plan a trip. Please assist me.";
    }

    protected function fill(string $template, array $vars): string
    {
        $search = array_map(fn ($k) => '{'.$k.'}', array_keys($vars));

        return str_replace($search, array_values($vars), $template);
    }
}
