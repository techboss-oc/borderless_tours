<?php

namespace App\Services;

use App\Mail\NewSubmissionNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Emails the company notification address when a visitor submits a form.
 * A mail failure never breaks the visitor's submission: the record is already stored in the database.
 */
class SubmissionNotifier
{
    /**
     * @param  string  $title  e.g. "New visa enquiry"
     * @param  array<string,mixed>  $fields  label => value pairs shown in the email
     */
    public function send(string $title, Model $record, array $fields, ?string $replyTo = null, ?string $replyName = null): bool
    {
        $to = setting('notification_email') ?: config('mail.from.address');
        if (! $to) {
            return false;
        }

        try {
            Mail::to($to)->send(new NewSubmissionNotification($title, $fields, $record->getKey(), $replyTo, $replyName));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Submission notification email failed: '.$e->getMessage());

            return false;
        }
    }
}

