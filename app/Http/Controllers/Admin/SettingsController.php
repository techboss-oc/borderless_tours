<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public const GROUP_PERMISSIONS = [
        'company' => 'settings',
        'website' => 'settings',
        'homepage' => 'homepage',
        'seo' => 'seo',
    ];

    protected function resolveGroup(Request $request, string $group): array
    {
        $cfg = config("borderless.settings.{$group}");
        if (! is_array($cfg) || ! isset(self::GROUP_PERMISSIONS[$group])) {
            abort(404);
        }

        abort_unless($request->user()?->hasPermission(self::GROUP_PERMISSIONS[$group]), 403);

        return $cfg;
    }

    public function edit(Request $request, string $group): View
    {
        $cfg = $this->resolveGroup($request, $group);

        return view('admin.settings.edit', [
            'group' => $group,
            'groupConfig' => $cfg,
            'fields' => $cfg['fields'] ?? [],
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        $cfg = $this->resolveGroup($request, $group);
        $fields = $cfg['fields'] ?? [];

        $rules = [];
        foreach ($fields as $key => $meta) {
            $type = $meta['type'] ?? 'text';
            $rules[$key] = match ($type) {
                'email' => ['nullable', 'email:rfc', 'max:255'],
                'url' => ['nullable', 'url', 'max:500'],
                'number' => ['nullable', 'numeric'],
                'textarea' => ['nullable', 'string', 'max:15000'],
                'toggle' => ['nullable', 'boolean'],
                'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
                default => ['nullable', 'string', 'max:1000'],
            };
            if ($type === 'image') {
                $rules['remove_'.$key] = ['nullable', 'boolean'];
            }
        }

        $validated = $request->validate($rules);
        $images = app(ImageService::class);

        foreach ($fields as $key => $meta) {
            $type = $meta['type'] ?? 'text';

            if ($type === 'image') {
                if ($request->boolean('remove_'.$key)) {
                    $images->delete((string) Setting::get($key));
                    Setting::set($key, null);
                }
                if ($request->hasFile($key)) {
                    $images->delete((string) Setting::get($key));
                    $stored = $images->store($request->file($key), 'settings');
                    Setting::set($key, $stored);
                }

                continue;
            }

            if ($type === 'toggle') {
                if ($request->has($key)) {
                    Setting::set($key, $request->boolean($key) ? '1' : '0');
                }

                continue;
            }

            if ($request->exists($key)) {
                Setting::set($key, $validated[$key] ?? '');
            }
        }

        Setting::flush();

        ActivityLog::record('settings.updated', "Updated {$cfg['label']}");

        return redirect()
            ->route('admin.settings.edit', $group)
            ->with('success', "{$cfg['label']} saved successfully.");
    }
}
