@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('heading', 'Administrative Audit Trail')

@section('content')
    <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-5 shadow-2xs flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-56">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search actions, descriptions, users or IP addresses..." class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-sm text-navy-950">
        </div>

        <select name="action" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950">
            <option value="">All Action Types</option>
            @foreach($actions as $act)
                <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
            @endforeach
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-navy-950 text-white text-xs font-semibold cursor-pointer">Filter</button>

        @if(request()->hasAny(['q', 'action']))
            <a href="{{ route('admin.activity-logs.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        @if($logs->isEmpty())
            <div class="p-12 text-center text-sm text-slate-500">No audit log entries recorded yet.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Timestamp</th>
                            <th class="px-4 py-3 text-left">Actor</th>
                            <th class="px-4 py-3 text-left">Action</th>
                            <th class="px-4 py-3 text-left">Description</th>
                            <th class="px-5 py-3 text-right">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y, H:i:s') }}</td>
                                <td class="px-4 py-3 font-medium text-navy-950">{{ $log->user?->name ?? 'System / CLI' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-mono font-semibold bg-navy-50 text-navy-800">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs text-slate-500">{{ $log->ip ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4">
                {{ $logs->links('admin.partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
