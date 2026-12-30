@extends('layouts.admin')

@php
    /** @var \App\Admin\Resource $resource */
    /** @var \Illuminate\Database\Eloquent\Model $record */
    /** @var array<int, \App\Admin\Field> $fields */
    $isEdit = $record->exists;
    $pageTitle = $isEdit ? 'Edit '.$resource->singular().': '.$resource->recordTitle($record) : 'New '.$resource->singular();

    $mainSections = [];
    $asideFields = [];
    foreach ($fields as $field) {
        if ($field->aside) {
            $asideFields[] = $field;
        } else {
            $sec = $field->section ?? 'Details';
            $mainSections[$sec][] = $field;
        }
    }
@endphp

@section('title', $pageTitle)
@section('heading', $pageTitle)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="{{ route('admin.resources.index', $resource->key()) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy-950">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to {{ $resource->label() }}</span>
        </a>

        <div class="flex items-center gap-2">
            @if($isEdit && ($pubUrl = $resource->publicUrl($record)))
                <a href="{{ $pubUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <span>View Live Page</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                </a>
            @endif

            @if($isEdit && $resource->canDelete($record))
                <form
                    method="POST"
                    action="{{ route('admin.resources.destroy', [$resource->key(), $record->getKey()]) }}"
                    onsubmit="return confirm('Permanently delete this {{ strtolower($resource->singular()) }}?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Delete</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($resource->notice())
        <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200/90 px-4 py-3.5 flex items-start gap-3 text-xs sm:text-sm text-amber-950">
            <i data-lucide="info" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
            <div>{{ $resource->notice() }}</div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.resources.update', [$resource->key(), $record->getKey()]) : route('admin.resources.store', $resource->key()) }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        {{-- Main Column --}}
        <div class="lg:col-span-2 space-y-6">
            @foreach($mainSections as $sectionTitle => $sectionFields)
                <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
                    <h2 class="font-display text-base font-semibold text-navy-950 mb-4 pb-3 border-b border-slate-100">
                        {{ $sectionTitle }}
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-4">
                        @foreach($sectionFields as $field)
                            @include('admin.partials.field', [
                                'field' => $field,
                                'resource' => $resource,
                                'record' => $record,
                            ])
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        {{-- Right Publishing / Aside Column --}}
        <div class="space-y-6">
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Publishing &amp; Media
                </h2>

                @foreach($asideFields as $field)
                    @include('admin.partials.field', [
                        'field' => $field,
                        'resource' => $resource,
                        'record' => $record,
                    ])
                @endforeach

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors cursor-pointer"
                    >
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>{{ $isEdit ? 'Save Changes' : 'Create '.$resource->singular() }}</span>
                    </button>

                    @if($isEdit)
                        <button
                            type="submit"
                            name="_stay"
                            value="1"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-navy-900 text-xs font-semibold transition-colors cursor-pointer"
                        >
                            <span>Save &amp; Continue Editing</span>
                        </button>
                    @endif
                </div>
            </section>
        </div>
    </form>
@endsection
