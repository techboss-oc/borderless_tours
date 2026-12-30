<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\FlightEnquiry;
use App\Models\MedicalEnquiry;
use App\Models\VisaEnquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public const TYPES = [
        'enquiries' => [
            'label' => 'Customer Enquiries',
            'singular' => 'Customer Enquiry',
            'subtitle' => 'Tour package bookings, private transfer requests and general travel enquiries.',
            'icon' => 'inbox',
            'model' => Enquiry::class,
            'with' => ['tour', 'transfer'],
            'searchable' => ['name', 'email', 'phone', 'message', 'type'],
        ],
        'visa-enquiries' => [
            'label' => 'Visa Enquiries',
            'singular' => 'Visa Enquiry',
            'subtitle' => 'Global visa advisory applications and UAE visa deal enquiries.',
            'icon' => 'stamp',
            'model' => VisaEnquiry::class,
            'with' => ['service'],
            'searchable' => ['full_name', 'email', 'phone', 'nationality', 'country_of_residence', 'destination_country', 'visa_category', 'additional_info'],
        ],
        'flight-enquiries' => [
            'label' => 'Flight Enquiries',
            'singular' => 'Flight Enquiry',
            'subtitle' => 'International and domestic flight quotation requests.',
            'icon' => 'plane',
            'model' => FlightEnquiry::class,
            'with' => [],
            'searchable' => ['full_name', 'email', 'phone', 'departure_airport', 'destination_airport', 'notes'],
        ],
        'medical-enquiries' => [
            'label' => 'Medical Tourism',
            'singular' => 'Medical Tourism Enquiry',
            'subtitle' => 'Borderless Priority Care consultations and medical travel submissions.',
            'icon' => 'stethoscope',
            'model' => MedicalEnquiry::class,
            'with' => [],
            'searchable' => ['full_name', 'email', 'phone', 'country_of_residence', 'preferred_destination', 'treatment_type', 'message'],
        ],
        'contact-messages' => [
            'label' => 'Contact Messages',
            'singular' => 'Contact Message',
            'subtitle' => 'Direct messages submitted via the public Contact Us page.',
            'icon' => 'mail',
            'model' => ContactMessage::class,
            'with' => [],
            'searchable' => ['first_name', 'last_name', 'email', 'phone', 'subject', 'message'],
        ],
    ];

    /** Prefix formula-triggering characters to prevent CSV / spreadsheet formula injection. */
    public static function csvSafe(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$str;
        }

        return $str;
    }

    protected function typeConfig(string $type): array
    {
        if (! isset(self::TYPES[$type])) {
            abort(404);
        }

        return self::TYPES[$type];
    }

    protected function buildFilteredQuery(Request $request, array $cfg): Builder
    {
        $class = $cfg['model'];
        /** @var Builder $query */
        $query = $class::query()->with($cfg['with']);

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($sub) use ($cfg, $like) {
                foreach ($cfg['searchable'] as $col) {
                    $sub->orWhere($col, 'like', $like);
                }
            });
        }

        $status = (string) $request->query('status', '');
        if ($status !== '') {
            $query->where('status', $status);
        }

        $from = (string) $request->query('from', '');
        if ($from !== '') {
            $query->whereDate('created_at', '>=', $from);
        }

        $to = (string) $request->query('to', '');
        if ($to !== '') {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query->latest('created_at')->latest('id');
    }

    public function index(Request $request, string $type = 'enquiries'): View
    {
        $cfg = $this->typeConfig($type);
        $items = $this->buildFilteredQuery($request, $cfg)->paginate(20)->withQueryString();

        $class = $cfg['model'];
        $statusCounts = $class::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->all();

        return view('admin.enquiries.index', [
            'type' => $type,
            'cfg' => $cfg,
            'allTypes' => self::TYPES,
            'items' => $items,
            'statuses' => config('borderless.enquiry_statuses', []),
            'statusCounts' => $statusCounts,
        ]);
    }

    public function show(string $type, int $id): View
    {
        $cfg = $this->typeConfig($type);
        $class = $cfg['model'];
        /** @var Model $record */
        $record = $class::query()->with($cfg['with'])->findOrFail($id);

        return view('admin.enquiries.show', [
            'type' => $type,
            'cfg' => $cfg,
            'record' => $record,
            'statuses' => config('borderless.enquiry_statuses', []),
            'detailRows' => $this->detailRows($type, $record),
        ]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $cfg = $this->typeConfig($type);
        $class = $cfg['model'];
        /** @var Model $record */
        $record = $class::query()->findOrFail($id);

        $statuses = array_keys(config('borderless.enquiry_statuses', []));
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in($statuses)],
            'admin_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->status = $validated['status'];
        if ($request->exists('admin_notes')) {
            $record->admin_notes = $validated['admin_notes'];
        }
        $record->save();

        ActivityLog::record(
            'enquiry.updated',
            "Updated {$cfg['singular']} #{$record->id} ({$record->contactName()}) to [{$record->status_label}]",
            $record
        );

        return back()->with('success', 'Enquiry status and notes updated.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $cfg = $this->typeConfig($type);
        $class = $cfg['model'];
        /** @var Model $record */
        $record = $class::query()->findOrFail($id);

        $contact = $record->contactName();
        $record->delete();

        ActivityLog::record('enquiry.deleted', "Deleted {$cfg['singular']} #{$id} ({$contact})");

        return redirect()->route('admin.enquiries.index', $type)->with('success', "{$cfg['singular']} deleted.");
    }

    public function export(Request $request, string $type): StreamedResponse
    {
        $cfg = $this->typeConfig($type);
        $records = $this->buildFilteredQuery($request, $cfg)->get();
        $filename = $type.'-'.now()->format('Y-m-d-His').'.csv';

        ActivityLog::record('enquiry.exported', "Exported {$records->count()} {$cfg['label']} records to CSV");

        return response()->streamDownload(function () use ($type, $records) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, $this->csvHeaders($type));

            foreach ($records as $record) {
                $row = array_map([self::class, 'csvSafe'], $this->csvRow($type, $record));
                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** @return array<int, array{label:string, value:mixed, link?:?string}> */
    protected function detailRows(string $type, Model $record): array
    {
        return match ($type) {
            'enquiries' => [
                ['label' => 'Enquiry Type', 'value' => ucfirst((string) $record->type)],
                ['label' => 'Related Tour Package', 'value' => $record->tour?->title, 'link' => $record->tour ? route('admin.tours.edit', $record->tour->id) : null],
                ['label' => 'Related Private Transfer', 'value' => $record->transfer?->title, 'link' => $record->transfer ? route('admin.resources.edit', ['private-transfers', $record->transfer->id]) : null],
                ['label' => 'Preferred Travel Date', 'value' => $record->travel_date?->format('d M Y')],
                ['label' => 'Number of Travellers', 'value' => $record->travellers],
                ['label' => 'Client Message', 'value' => $record->message],
            ],
            'visa-enquiries' => [
                ['label' => 'Related Visa Service', 'value' => $record->service?->title, 'link' => $record->service ? route('admin.resources.edit', ['visa-services', $record->service->id]) : null],
                ['label' => 'Nationality', 'value' => $record->nationality],
                ['label' => 'Country of Residence', 'value' => $record->country_of_residence],
                ['label' => 'Destination Country', 'value' => $record->destination_country],
                ['label' => 'Visa Category', 'value' => $record->visa_category],
                ['label' => 'Intended Travel Date', 'value' => $record->travel_date?->format('d M Y')],
                ['label' => 'Additional Information', 'value' => $record->additional_info],
            ],
            'flight-enquiries' => [
                ['label' => 'Trip Type', 'value' => $record->trip_type === 'oneway' ? 'One-Way' : 'Return'],
                ['label' => 'Departure Airport / City', 'value' => $record->departure_airport],
                ['label' => 'Destination Airport / City', 'value' => $record->destination_airport],
                ['label' => 'Departure Date', 'value' => $record->departure_date?->format('d M Y')],
                ['label' => 'Return Date', 'value' => $record->return_date?->format('d M Y') ?? '—'],
                ['label' => 'Passengers', 'value' => "{$record->adults} Adult(s), {$record->children} Child(ren), {$record->infants} Infant(s)"],
                ['label' => 'Passenger Notes', 'value' => $record->notes],
            ],
            'medical-enquiries' => [
                ['label' => 'Country of Residence', 'value' => $record->country_of_residence],
                ['label' => 'Preferred Medical Destination', 'value' => $record->preferred_destination],
                ['label' => 'Treatment / Specialty', 'value' => $record->treatment_type],
                ['label' => 'Preferred Date', 'value' => $record->preferred_date?->format('d M Y')],
                ['label' => 'Data Processing Consent', 'value' => $record->consent ? 'Yes (Consented)' : 'No'],
                ['label' => 'Medical Enquiry Details', 'value' => $record->message],
            ],
            'contact-messages' => [
                ['label' => 'First Name', 'value' => $record->first_name],
                ['label' => 'Last Name', 'value' => $record->last_name],
                ['label' => 'Subject', 'value' => $record->subject],
                ['label' => 'Message', 'value' => $record->message],
            ],
            default => [],
        };
    }

    /** @return array<int, string> */
    protected function csvHeaders(string $type): array
    {
        $commonStart = ['ID', 'Submitted At', 'Status', 'Name', 'Email', 'Phone'];
        $commonEnd = ['Admin Notes', 'IP Address'];

        $specific = match ($type) {
            'enquiries' => ['Enquiry Type', 'Tour / Service', 'Travel Date', 'Travellers', 'Message'],
            'visa-enquiries' => ['Visa Service', 'Nationality', 'Country of Residence', 'Destination Country', 'Visa Category', 'Travel Date', 'Additional Info'],
            'flight-enquiries' => ['Trip Type', 'Departure Airport', 'Destination Airport', 'Departure Date', 'Return Date', 'Adults', 'Children', 'Infants', 'Notes'],
            'medical-enquiries' => ['Country of Residence', 'Preferred Destination', 'Treatment Type', 'Preferred Date', 'Consent', 'Message'],
            'contact-messages' => ['Subject', 'Message'],
            default => ['Summary'],
        };

        return [...$commonStart, ...$specific, ...$commonEnd];
    }

    /** @return array<int, mixed> */
    protected function csvRow(string $type, Model $record): array
    {
        $start = [
            $record->id,
            $record->created_at?->format('Y-m-d H:i:s'),
            $record->status,
            $record->contactName(),
            $record->contactEmail(),
            $record->contactPhone(),
        ];

        $specific = match ($type) {
            'enquiries' => [
                $record->type,
                $record->summary(),
                $record->travel_date?->format('Y-m-d'),
                $record->travellers,
                $record->message,
            ],
            'visa-enquiries' => [
                $record->service?->title,
                $record->nationality,
                $record->country_of_residence,
                $record->destination_country,
                $record->visa_category,
                $record->travel_date?->format('Y-m-d'),
                $record->additional_info,
            ],
            'flight-enquiries' => [
                $record->trip_type,
                $record->departure_airport,
                $record->destination_airport,
                $record->departure_date?->format('Y-m-d'),
                $record->return_date?->format('Y-m-d'),
                $record->adults,
                $record->children,
                $record->infants,
                $record->notes,
            ],
            'medical-enquiries' => [
                $record->country_of_residence,
                $record->preferred_destination,
                $record->treatment_type,
                $record->preferred_date?->format('Y-m-d'),
                $record->consent ? 'Yes' : 'No',
                $record->message,
            ],
            'contact-messages' => [
                $record->subject,
                $record->message,
            ],
            default => [$record->summary()],
        };

        return [...$start, ...$specific, $record->admin_notes, $record->ip];
    }
}
