<?php

namespace App\Http\Controllers;

use App\Models\FlightEnquiry;
use App\Services\SubmissionNotifier;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index()
    {
        return view('flights.index');
    }

    public function send(Request $request, SubmissionNotifier $notifier)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you! Your flight quotation request has been submitted.');
        }

        $data = $request->validate([
            'trip_type' => ['required', 'in:return,oneway'],
            'departure_airport' => ['required', 'string', 'max:120'],
            'destination_airport' => ['required', 'string', 'max:120'],
            'departure_date' => ['required', 'date'],
            'return_date' => ['nullable', 'required_if:trip_type,return', 'date', 'after_or_equal:departure_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:15'],
            'infants' => ['nullable', 'integer', 'min:0', 'max:10'],
            'full_name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $enquiry = FlightEnquiry::create([
            ...$data,
            'return_date' => $data['trip_type'] === 'oneway' ? null : ($data['return_date'] ?? null),
            'children' => (int) ($data['children'] ?? 0),
            'infants' => (int) ($data['infants'] ?? 0),
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $notifier->send('New Flight Quotation Enquiry', $enquiry, [
            'Trip Type' => ucfirst($enquiry->trip_type),
            'Route' => $enquiry->departure_airport.' → '.$enquiry->destination_airport,
            'Departure Date' => $enquiry->departure_date?->format('d M Y'),
            'Return Date' => $enquiry->return_date?->format('d M Y'),
            'Passengers' => "{$enquiry->adults} Adult(s), {$enquiry->children} Child(ren), {$enquiry->infants} Infant(s)",
            'Passenger Contact' => $enquiry->full_name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Preferences / Cabin' => $enquiry->notes,
        ], $enquiry->email, $enquiry->full_name);

        return back()->with('success', 'Your flight quotation request has been received. Our ticketing desk will send curated fare options shortly.');
    }
}

