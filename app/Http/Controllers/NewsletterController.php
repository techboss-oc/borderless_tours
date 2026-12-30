<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you for subscribing to Borderless Priority Tours!');
        }

        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email:rfc', 'max:190'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($data['email']))],
            [
                'name' => $data['name'] ?? null,
                'source' => 'website',
                'is_active' => true,
                'ip' => $request->ip(),
                'subscribed_at' => now(),
            ]
        );

        return back()->with('success', 'Welcome aboard! You are now subscribed to Borderless Priority Tours travel dispatches.');
    }
}

