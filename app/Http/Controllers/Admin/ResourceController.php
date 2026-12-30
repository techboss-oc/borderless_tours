<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Resource;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResourceController extends Controller
{
    protected function resolveResource(Request $request, string $resourceKey): Resource
    {
        $resource = Resource::resolve($resourceKey);
        if (! $resource) {
            abort(404);
        }

        abort_unless($request->user()?->hasPermission($resource->permission()), 403);

        return $resource;
    }

    public function index(Request $request, string $resourceKey): View|RedirectResponse
    {
        if ($resourceKey === 'tours') {
            abort_unless($request->user()?->hasPermission('tours'), 403);

            return redirect()->route('admin.tours.index', $request->query());
        }

        $resource = $this->resolveResource($request, $resourceKey);
        $query = $resource->baseQuery();

        if ($with = $resource->with()) {
            $query->with($with);
        }
        if ($withCount = $resource->withCount()) {
            $query->withCount($withCount);
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '' && ($cols = $resource->searchable())) {
            $like = '%'.$search.'%';
            $query->where(function ($sub) use ($cols, $like) {
                foreach ($cols as $col) {
                    $sub->orWhere($col, 'like', $like);
                }
            });
        }

        foreach ($resource->filters() as $param => $cfg) {
            $val = $request->query($param);
            if ($val !== null && $val !== '') {
                if (isset($cfg['apply']) && is_callable($cfg['apply'])) {
                    ($cfg['apply'])($query, $val);
                } else {
                    $query->where($param, $val);
                }
            }
        }

        [$sortCol, $sortDir] = $resource->defaultSort();
        $query->orderBy($sortCol, $sortDir);
        if ($sortCol !== 'id') {
            $query->orderByDesc('id');
        }

        $items = $query->paginate($resource->perPage())->withQueryString();

        return view('admin.resources.index', [
            'resource' => $resource,
            'items' => $items,
            'search' => $search,
        ]);
    }

    public function create(Request $request, string $resourceKey): View|RedirectResponse
    {
        if ($resourceKey === 'tours') {
            abort_unless($request->user()?->hasPermission('tours'), 403);

            return redirect()->route('admin.tours.create');
        }

        $resource = $this->resolveResource($request, $resourceKey);
        abort_unless($resource->canCreate(), 403);

        $record = $resource->newModel();

        return view('admin.resources.form', [
            'resource' => $resource,
            'record' => $record,
            'fields' => $resource->fields($record),
        ]);
    }

    public function store(Request $request, string $resourceKey): RedirectResponse
    {
        $resource = $this->resolveResource($request, $resourceKey);
        abort_unless($resource->canCreate(), 403);

        $record = $resource->newModel();
        $resource->prepareRequest($request, $record);
        $validated = $request->validate($resource->rules($request, $record));

        $record = $resource->fillAndSave($record, $request, $validated);

        ActivityLog::record(
            $resource->key().'.created',
            "Created {$resource->singular()}: {$resource->recordTitle($record)}",
            $record
        );

        return redirect()
            ->route('admin.resources.index', $resource->key())
            ->with('success', "{$resource->singular()} created successfully.");
    }

    public function edit(Request $request, string $resourceKey, string $id): View
    {
        $resource = $this->resolveResource($request, $resourceKey);
        $record = $resource->findRecord($id);
        $resource->authorizeRecord($record);

        return view('admin.resources.form', [
            'resource' => $resource,
            'record' => $record,
            'fields' => $resource->fields($record),
        ]);
    }

    public function update(Request $request, string $resourceKey, string $id): RedirectResponse
    {
        $resource = $this->resolveResource($request, $resourceKey);
        $record = $resource->findRecord($id);
        $resource->authorizeRecord($record);

        $resource->prepareRequest($request, $record);
        $validated = $request->validate($resource->rules($request, $record));

        $resource->fillAndSave($record, $request, $validated);

        ActivityLog::record(
            $resource->key().'.updated',
            "Updated {$resource->singular()}: {$resource->recordTitle($record)}",
            $record
        );

        if ($request->boolean('_stay')) {
            return redirect()
                ->route('admin.resources.edit', [$resource->key(), $record->getKey()])
                ->with('success', 'Changes saved.');
        }

        return redirect()
            ->route('admin.resources.index', $resource->key())
            ->with('success', "{$resource->singular()} updated successfully.");
    }

    public function destroy(Request $request, string $resourceKey, string $id): RedirectResponse
    {
        $resource = $this->resolveResource($request, $resourceKey);
        $record = $resource->findRecord($id);
        $title = $resource->recordTitle($record);

        $resource->deleteRecord($record);

        ActivityLog::record(
            $resource->key().'.deleted',
            "Deleted {$resource->singular()}: {$title}"
        );

        return redirect()
            ->route('admin.resources.index', $resource->key())
            ->with('success', "{$resource->singular()} deleted.");
    }

    public function toggle(Request $request, string $resourceKey, string $id): RedirectResponse
    {
        if ($resourceKey === 'tours') {
            abort_unless($request->user()?->hasPermission('tours'), 403);

            return app(TourController::class)->toggle($request, $id);
        }

        $resource = $this->resolveResource($request, $resourceKey);
        $record = $resource->findRecord($id);
        $resource->authorizeRecord($record);

        $column = (string) $request->input('column', '');
        abort_unless(in_array($column, $resource->toggleableColumns(), true), 422, 'Column cannot be toggled.');

        if ($resource->key() === 'users' && $column === 'is_active' && $record->is($request->user())) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $record->{$column} = ! (bool) $record->{$column};
        $record->save();

        ActivityLog::record(
            $resource->key().'.toggled',
            "Toggled {$column} on {$resource->singular()}: {$resource->recordTitle($record)}",
            $record
        );

        return back()->with('success', "{$resource->singular()} updated.");
    }
}
