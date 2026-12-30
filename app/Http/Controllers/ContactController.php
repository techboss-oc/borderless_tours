<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\SubmissionNotifier;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request, SubmissionNotifier $notifier)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you for contacting Borderless Priority Tours!');
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $contact = ContactMessage::create([
            ...$data,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $notifier->send('New Contact Form Message', $contact, [
            'Name' => $contact->full_name,
            'Mobile Number' => $contact->phone,
            'Email Address' => $contact->email,
            'Subject' => $contact->subject,
            'Message' => $contact->message,
        ], $contact->email, $contact->full_name);

        return back()->with('success', 'Thank you for reaching out! Your message has been received and our team will respond promptly.');
    }
}

