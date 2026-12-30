<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\PrivateTransfer;
use App\Services\SubmissionNotifier;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        $transfers = PrivateTransfer::published()->get();

        return view('transfers.index', compact('transfers'));
    }

    public function show(PrivateTransfer $transfer)
    {
        abort_unless($transfer->is_published || auth()->user()?->canAccessAdmin(), 404);

        $otherTransfers = PrivateTransfer::published()->whereKeyNot($transfer->id)->limit(3)->get();

        return view('transfers.show', compact('transfer', 'otherTransfers'));
    }

    public function enquire(Request $request, SubmissionNotifier $notifier)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Thank you! Your private transfer enquiry has been received.');
        }

        $data = $request->validate([
            'private_transfer_id' => ['nullable', 'integer', 'exists:private_transfers,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'travel_date' => ['nullable', 'date'],
            'travellers' => ['nullable', 'integer', 'min:1', 'max:100'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $enquiry = Enquiry::create([
            ...$data,
            'type' => 'transfer',
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $notifier->send('New Private Transfer Enquiry', $enquiry, [
            'Service' => $enquiry->transfer?->title ?? 'Private Chauffeur Transfer',
            'Customer Name' => $enquiry->name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Date' => $enquiry->travel_date?->format('d M Y'),
            'Passengers' => $enquiry->travellers,
            'Route & Details' => $enquiry->message,
        ], $enquiry->email, $enquiry->name);

        return back()->with('success', 'Your private transfer request has been received. Our logistics coordinator will revert with availability and pricing.');
    }
}

