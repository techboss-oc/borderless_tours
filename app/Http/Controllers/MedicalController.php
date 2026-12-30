<?php

namespace App\Http\Controllers;

use App\Models\MedicalEnquiry;
use App\Services\SubmissionNotifier;
use Illuminate\Http\Request;

class MedicalController extends Controller
{
    public function index()
    {
        return view('medical.index');
    }

    public function send(Request $request, SubmissionNotifier $notifier)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you! Borderless Priority Care has received your enquiry.');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'country_of_residence' => ['nullable', 'string', 'max:100'],
            'preferred_destination' => ['nullable', 'string', 'max:100'],
            'treatment_type' => ['required', 'string', 'max:150'],
            'preferred_date' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:4000'],
            'consent' => ['accepted'],
        ]);

        $enquiry = MedicalEnquiry::create([
            ...$data,
            'consent' => true,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $notifier->send('New Borderless Priority Care (Medical Tourism) Enquiry', $enquiry, [
            'Patient / Coordinator Name' => $enquiry->full_name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Country of Residence' => $enquiry->country_of_residence,
            'Preferred Medical Destination' => $enquiry->preferred_destination,
            'Specialty / Care Category' => $enquiry->treatment_type,
            'Preferred Travel Window' => $enquiry->preferred_date?->format('d M Y'),
            'Additional Details' => $enquiry->message,
        ], $enquiry->email, $enquiry->full_name);

        return back()->with('success', 'Thank you. Your confidential enquiry has been received by our Borderless Priority Care coordination team.');
    }
}

