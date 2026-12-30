@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-100">
        <div class="text-xs text-slate-500">
            Showing
            <span class="font-semibold text-navy-900">{{ $paginator->firstItem() ?? 0 }}</span>
            to
            <span class="font-semibold text-navy-900">{{ $paginator->lastItem() ?? 0 }}</span>
            of
            <span class="font-semibold text-navy-900">{{ $paginator->total() }}</span>
            results
        </div>

        <div class="inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 bg-slate-50 border border-slate-200/70 cursor-not-allowed">
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">
                    Previous
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-royal-600 text-white shadow-2xs">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">
                    Next
                </a>
            @else
                <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 bg-slate-50 border border-slate-200/70 cursor-not-allowed">
                    Next
                </span>
            @endif
        </div>
    </nav>
@endif
