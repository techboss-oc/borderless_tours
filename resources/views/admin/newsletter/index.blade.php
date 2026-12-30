@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')
@section('heading', 'Newsletter Subscribers')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="text-sm text-slate-600">
            <span class="font-semibold text-navy-950">{{ number_format($activeCount) }}</span> active subscribers
            ({{ number_format($totalCount) }} total)
        </div>

        <a
            href="{{ route('admin.newsletter.export', request()->only(['q', 'is_active'])) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-navy-900 text-xs font-semibold shadow-2xs"
        >
            <i data-lucide="download" class="w-4 h-4 text-royal-600"></i>
            <span>Export CSV</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.newsletter.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-5 shadow-2xs flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-56">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search subscribers by email, name or source..." class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-sm text-navy-950">
        </div>

        <select name="is_active" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950">
            <option value="">All Statuses</option>
            <option value="1" @selected(request('is_active') === '1')>Active</option>
            <option value="0" @selected(request('is_active') === '0')>Unsubscribed</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-navy-950 text-white text-xs font-semibold cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        @if($subscribers->isEmpty())
            <div class="p-12 text-center text-sm text-slate-500">No newsletter subscribers found.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Source</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Subscribed</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($subscribers as $sub)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-navy-950">{{ $sub->email }}</td>
                                <td class="px-4 py-3.5 text-slate-700">{{ $sub->name ?: '—' }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-500">{{ $sub->source ?: 'website' }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $sub->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $sub->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-500">{{ ($sub->subscribed_at ?? $sub->created_at)?->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('admin.newsletter.destroy', $sub->id) }}" onsubmit="return confirm('Remove subscriber?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4">
                {{ $subscribers->links('admin.partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
