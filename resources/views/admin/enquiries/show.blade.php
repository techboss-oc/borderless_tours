@extends('layouts.admin')

@php
    $statusStyles = [
        'new' => 'bg-sunset-100 text-sunset-800',
        'contacted' => 'bg-royal-100 text-royal-800',
        'pending' => 'bg-amber-100 text-amber-800',
        'quoted' => 'bg-turquoise-100 text-turquoise-900',
        'confirmed' => 'bg-emerald-100 text-emerald-800',
        'completed' => 'bg-emerald-100 text-emerald-900',
        'cancelled' => 'bg-slate-200 text-slate-700',
    ];
@endphp

@section('title', $cfg['singular'].' #'.$record->id)
@section('heading', $cfg['singular'].' #'.$record->id)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="{{ route('admin.enquiries.index', $type) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy-950">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to {{ $cfg['label'] }}</span>
        </a>

        <form
            method="POST"
            action="{{ route('admin.enquiries.destroy', [$type, $record->id]) }}"
            onsubmit="return confirm('Permanently delete this enquiry record?');"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                <span>Delete Record</span>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Submitted Enquiry Details --}}
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
                <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-100">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $statusStyles[$record->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $record->status_label }}
                        </span>
                        <h2 class="mt-2 font-display text-xl font-semibold text-navy-950">
                            {{ $record->contactName() }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Submitted {{ $record->created_at?->format('d M Y \a\t H:i') }}
                            @if($record->ip)
                                · IP {{ $record->ip }}
                            @endif
                        </p>
                    </div>

                    {{-- Direct Reply Channels --}}
                    <div class="flex flex-wrap items-center gap-2">
                        @if($record->whatsapp_reply_url)
                            <a
                                href="{{ $record->whatsapp_reply_url }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors"
                            >
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                                <span>Open WhatsApp Conversation</span>
                            </a>
                        @endif

                        @if($record->contactEmail())
                            <a
                                href="mailto:{{ $record->contactEmail() }}?subject={{ rawurlencode('Re: '.$record->summary().' — Borderless Priority Tours') }}"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-navy-900 text-xs font-semibold transition-colors"
                            >
                                <i data-lucide="mail" class="w-4 h-4"></i>
                                <span>Send Email</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Contact Summary Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 py-5 border-b border-slate-100 text-sm">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Client Name</div>
                        <div class="font-semibold text-navy-950 mt-0.5">{{ $record->contactName() }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Email Address</div>
                        <div class="text-slate-800 mt-0.5">{{ $record->contactEmail() ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Phone / WhatsApp</div>
                        <div class="text-slate-800 mt-0.5">{{ $record->contactPhone() ?: '—' }}</div>
                    </div>
                </div>

                {{-- Specific Enquiry Fields --}}
                <dl class="divide-y divide-slate-100 text-sm">
                    @foreach($detailRows as $row)
                        @if($row['value'] !== null && $row['value'] !== '')
                            <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $row['label'] }}</dt>
                                <dd class="sm:col-span-2 text-navy-950 whitespace-pre-line">
                                    @if(!empty($row['link']))
                                        <a href="{{ $row['link'] }}" class="text-royal-600 hover:underline font-semibold">{{ $row['value'] }}</a>
                                    @else
                                        {{ $row['value'] }}
                                    @endif
                                </dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </section>
        </div>

        {{-- Right Column: Workflow Status & Internal Notes --}}
        <div>
            <form
                method="POST"
                action="{{ route('admin.enquiries.update', [$type, $record->id]) }}"
                class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4"
            >
                @csrf
                @method('PUT')

                <h3 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Consultant Workflow
                </h3>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Enquiry Status</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950">
                        @foreach($statuses as $sKey => $sLabel)
                            <option value="{{ $sKey }}" @selected(old('status', $record->status) === $sKey)>{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin_notes" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Internal Admin Notes</label>
                    <textarea
                        id="admin_notes"
                        name="admin_notes"
                        rows="7"
                        placeholder="Record quotation details, flight options or follow-up notes (private to staff)..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950"
                    >{{ old('admin_notes', $record->admin_notes) }}</textarea>
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors cursor-pointer"
                >
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Update Status &amp; Notes</span>
                </button>
            </form>
        </div>
    </div>
@endsection
