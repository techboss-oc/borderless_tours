<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewSubmissionNotification extends Mailable
{
    use SerializesModels;

    /** @param array<string,mixed> $fields */
    public function __construct(
        public string $heading,
        public array $fields,
        public int|string|null $recordId = null,
        public ?string $replyToEmail = null,
        public ?string $replyToName = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '['.setting('company_name').'] '.$this->heading.($this->recordId ? ' #'.$this->recordId : ''),
            replyTo: $this->replyToEmail ? [new Address($this->replyToEmail, $this->replyToName ?? '')] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.submission');
    }
}

