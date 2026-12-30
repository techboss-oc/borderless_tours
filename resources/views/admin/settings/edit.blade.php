@extends('layouts.admin')

@section('title', $groupConfig['label'])
@section('heading', $groupConfig['label'])

@section('content')
    <div class="mb-6">
        <p class="text-sm text-slate-600">{{ $groupConfig['description'] ?? '' }}</p>
    </div>

    {{-- Homepage group links to Stats & Banners CRUD --}}
    @if($group === 'homepage')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <a href="{{ route('admin.resources.index', 'stats') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:border-royal-300 transition-colors flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-royal-50 text-royal-600 flex items-center justify-center">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="font-display font-semibold text-navy-950 group-hover:text-royal-600">Homepage Statistics</div>
                        <div class="text-xs text-slate-500">Edit or hide animated counter metrics</div>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </a>

            <a href="{{ route('admin.resources.index', 'banners') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:border-royal-300 transition-colors flex items-center justify-between group">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-sunset-50 text-sunset-600 flex items-center justify-center">
                        <i data-lucide="megaphone" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="font-display font-semibold text-navy-950 group-hover:text-royal-600">Promotional Banners</div>
                        <div class="text-xs text-slate-500">Manage seasonal campaigns &amp; CTA banners</div>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </a>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.settings.update', $group) }}"
        enctype="multipart/form-data"
        class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs space-y-6"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach($fields as $key => $meta)
                @php
                    $type = $meta['type'] ?? 'text';
                    $current = setting($key);
                    $val = old($key, $current);
                    $isWide = in_array($type, ['textarea', 'toggle', 'image'], true);
                @endphp

                <div class="{{ $isWide ? 'sm:col-span-2' : '' }}">
                    @if($type === 'toggle')
                        <label class="flex items-center justify-between gap-4 p-4 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 cursor-pointer">
                            <span class="text-sm font-semibold text-navy-950">{{ $meta['label'] }}</span>
                            <span>
                                <input type="hidden" name="{{ $key }}" value="0">
                                <input
                                    type="checkbox"
                                    name="{{ $key }}"
                                    value="1"
                                    @checked((string) $val === '1' || $val === true)
                                    class="h-4 w-4 rounded border-slate-300 text-royal-600 focus:ring-royal-500"
                                >
                            </span>
                        </label>
                    @elseif($type === 'textarea')
                        <label for="setting-{{ $key }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            {{ $meta['label'] }}
                        </label>
                        <textarea
                            id="setting-{{ $key }}"
                            name="{{ $key }}"
                            rows="4"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                        >{{ $val }}</textarea>
                    @elseif($type === 'image')
                        <label for="setting-{{ $key }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            {{ $meta['label'] }}
                        </label>
                        @if(!empty($current))
                            <div class="mb-3 inline-flex flex-col rounded-xl overflow-hidden border border-slate-200 bg-slate-100 max-w-xs">
                                <img src="{{ media_url($current) }}" alt="{{ $meta['label'] }}" class="h-28 w-auto object-contain p-2">
                                <label class="flex items-center gap-2 px-3 py-1.5 bg-white border-t border-slate-200 text-xs text-rose-600 font-medium cursor-pointer">
                                    <input type="checkbox" name="remove_{{ $key }}" value="1" class="rounded border-slate-300 text-rose-600">
                                    <span>Remove current image</span>
                                </label>
                            </div>
                        @endif
                        <input
                            id="setting-{{ $key }}"
                            type="file"
                            name="{{ $key }}"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700 hover:file:bg-royal-100 cursor-pointer"
                        >
                        <p class="mt-1 text-[11px] text-slate-500">Accepted formats: JPG, PNG, WebP (max 6 MB).</p>
                    @else
                        @php
                            $inputType = match ($type) {
                                'email' => 'email',
                                'url' => 'url',
                                'number' => 'number',
                                default => 'text',
                            };
                        @endphp
                        <label for="setting-{{ $key }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            {{ $meta['label'] }}
                        </label>
                        <input
                            id="setting-{{ $key }}"
                            type="{{ $inputType }}"
                            name="{{ $key }}"
                            value="{{ $val }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                        >
                    @endif

                    @error($key)
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button
                type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors cursor-pointer"
            >
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Save {{ $groupConfig['label'] }}</span>
            </button>
        </div>
    </form>
@endsection
