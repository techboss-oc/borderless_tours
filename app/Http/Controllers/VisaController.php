<?php

namespace App\Http\Controllers;

use App\Models\VisaEnquiry;
use App\Models\VisaService;
use App\Services\SubmissionNotifier;
use Illuminate\Http\Request;

class VisaController extends Controller
{
    public function index()
    {
        $globalVisas = VisaService::published()->where('is_uae_deal', false)->get();
        $uaeDeals = VisaService::published()->where('is_uae_deal', true)->get();
        $allServices = VisaService::published()->orderBy('title')->get(['id', 'title', 'country', 'category']);

        return view('visa.index', compact('globalVisas', 'uaeDeals', 'allServices'));
    }

    public function uae()
    {
        $uaeDeals = VisaService::published()->where('is_uae_deal', true)->get();
        $globalVisas = VisaService::published()->where('is_uae_deal', false)->limit(6)->get();
        $allServices = VisaService::published()->orderBy('title')->get(['id', 'title', 'country', 'category']);

        return view('visa.uae', compact('uaeDeals', 'globalVisas', 'allServices'));
    }

    public function show(VisaService $visaService)
    {
        abort_unless($visaService->is_published || auth()->user()?->canAccessAdmin(), 404);

        $otherVisas = VisaService::published()
            ->whereKeyNot($visaService->id)
            ->where('is_uae_deal', $visaService->is_uae_deal)
            ->limit(4)
            ->get();

        $allServices = VisaService::published()->orderBy('title')->get(['id', 'title', 'country', 'category']);

        return view('visa.show', compact('visaService', 'otherVisas', 'allServices'));
    }

    public function enquire(Request $request, SubmissionNotifier $notifier)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you! Your visa assistance enquiry has been logged.');
        }

        $data = $request->validate([
            'visa_service_id' => ['nullable', 'integer', 'exists:visa_services,id'],
            'full_name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'nationality' => ['required', 'string', 'max:100'],
            'country_of_residence' => ['required', 'string', 'max:100'],
            'destination_country' => ['required', 'string', 'max:100'],
            'visa_category' => ['required', 'string', 'max:100'],
            'travel_date' => ['nullable', 'date'],
            'additional_info' => ['nullable', 'string', 'max:3000'],
        ]);

        $enquiry = VisaEnquiry::create([
            ...$data,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $notifier->send('New Visa Assistance Enquiry', $enquiry, [
            'Applicant Name' => $enquiry->full_name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Nationality' => $enquiry->nationality,
            'Country of Residence' => $enquiry->country_of_residence,
            'Destination Country' => $enquiry->destination_country,
            'Visa Category' => $enquiry->visa_category,
            'Intended Travel Date' => $enquiry->travel_date?->format('d M Y'),
            'Additional Information' => $enquiry->additional_info,
        ], $enquiry->email, $enquiry->full_name);

        return back()->with('success', 'Your visa assistance enquiry has been received. Our visa documentation desk will review your details and contact you.');
    }
}

