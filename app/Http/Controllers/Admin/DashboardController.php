<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\FlightEnquiry;
use App\Models\MedicalEnquiry;
use App\Models\Tour;
use App\Models\VisaEnquiry;
use App\Models\VisaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $enquiryChannels = [
            'enquiries' => ['label' => 'Tour & General', 'model' => Enquiry::class, 'with' => ['tour', 'transfer']],
            'visa-enquiries' => ['label' => 'Visa Assistance', 'model' => VisaEnquiry::class, 'with' => ['service']],
            'flight-enquiries' => ['label' => 'Flight Booking', 'model' => FlightEnquiry::class, 'with' => []],
            'medical-enquiries' => ['label' => 'Medical Tourism', 'model' => MedicalEnquiry::class, 'with' => []],
            'contact-messages' => ['label' => 'Contact Message', 'model' => ContactMessage::class, 'with' => []],
        ];

        $totalEnquiries = 0;
        $newEnquiries = 0;
        $channelCounts = [];
        $unifiedEnquiries = collect();

        foreach ($enquiryChannels as $typeKey => $cfg) {
            $class = $cfg['model'];
            $total = $class::query()->count();
            $newCount = $class::query()->newOnly()->count();

            $totalEnquiries += $total;
            $newEnquiries += $newCount;
            $channelCounts[$typeKey] = [
                'label' => $cfg['label'],
                'total' => $total,
                'new' => $newCount,
            ];

            $recent = $class::query()
                ->with($cfg['with'])
                ->latest('created_at')
                ->latest('id')
                ->limit(10)
                ->get();

            foreach ($recent as $item) {
                $unifiedEnquiries->push([
                    'type_key' => $typeKey,
                    'type_label' => $cfg['label'],
                    'id' => $item->id,
                    'name' => $item->contactName(),
                    'email' => $item->contactEmail(),
                    'phone' => $item->contactPhone(),
                    'summary' => $item->summary(),
                    'status' => $item->status,
                    'status_label' => $item->status_label,
                    'created_at' => $item->created_at,
                    'url' => route('admin.enquiries.show', [$typeKey, $item->id]),
                    'whatsapp_url' => $item->whatsapp_reply_url,
                ]);
            }
        }

        $latestEnquiries = $unifiedEnquiries
            ->sortByDesc(fn ($e) => ($e['created_at']?->getTimestamp() ?? 0).'-'.str_pad((string) $e['id'], 8, '0', STR_PAD_LEFT))
            ->take(10)
            ->values();

        $kpis = [
            'total_tours' => Tour::query()->count(),
            'published_tours' => Tour::query()->where('is_published', true)->count(),
            'total_destinations' => Destination::query()->count(),
            'visa_services' => VisaService::query()->count(),
            'total_enquiries' => $totalEnquiries,
            'new_enquiries' => $newEnquiries,
        ];

        $recentActivity = ActivityLog::query()
            ->with('user')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'kpis' => $kpis,
            'channelCounts' => $channelCounts,
            'latestEnquiries' => $latestEnquiries,
            'recentActivity' => $recentActivity,
        ]);
    }
}
