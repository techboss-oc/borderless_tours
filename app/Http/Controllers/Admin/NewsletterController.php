<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\NewsletterSubscriber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends Controller
{
    protected function filteredQuery(Request $request): Builder
    {
        $query = NewsletterSubscriber::query();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($sub) use ($like) {
                $sub->where('email', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('source', 'like', $like);
            });
        }

        $active = $request->query('is_active');
        if ($active !== null && $active !== '') {
            $query->where('is_active', (bool) $active);
        }

        return $query->latest('id');
    }

    public function index(Request $request): View
    {
        return view('admin.newsletter.index', [
            'subscribers' => $this->filteredQuery($request)->paginate(25)->withQueryString(),
            'totalCount' => NewsletterSubscriber::query()->count(),
            'activeCount' => NewsletterSubscriber::query()->where('is_active', true)->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $records = $this->filteredQuery($request)->get();
        $filename = 'newsletter-subscribers-'.now()->format('Y-m-d-His').'.csv';

        ActivityLog::record('newsletter.exported', "Exported {$records->count()} newsletter subscribers to CSV");

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Email', 'Name', 'Source', 'Status', 'Subscribed At']);

            foreach ($records as $sub) {
                fputcsv($out, array_map([EnquiryController::class, 'csvSafe'], [
                    $sub->id,
                    $sub->email,
                    $sub->name,
                    $sub->source,
                    $sub->is_active ? 'Active' : 'Unsubscribed',
                    ($sub->subscribed_at ?? $sub->created_at)?->format('Y-m-d H:i:s'),
                ]));
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::query()->findOrFail($id);
        $email = $subscriber->email;
        $subscriber->delete();

        ActivityLog::record('newsletter.deleted', "Removed newsletter subscriber: {$email}");

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber removed.');
    }
}
