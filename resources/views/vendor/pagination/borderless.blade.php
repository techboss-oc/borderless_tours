@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-10">
        <p class="text-xs text-navy-500 font-medium">
            Showing <span class="font-bold text-navy-900">{{ $paginator->firstItem() }}</span>
            to <span class="font-bold text-navy-900">{{ $paginator->lastItem() }}</span>
            of <span class="font-bold text-navy-900">{{ $paginator->total() }}</span> results
        </p>

        <div class="inline-flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="w-10 h-10 rounded-full border border-navy-100 text-navy-300 grid place-items-center cursor-not-allowed">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="w-10 h-10 rounded-full border border-navy-200 text-navy-800 hover:bg-navy-900 hover:text-white hover:border-navy-900 grid place-items-center transition" aria-label="Previous page">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-navy-400 text-sm">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="w-10 h-10 rounded-full bg-navy-900 text-gold-300 font-bold text-sm grid place-items-center shadow-md">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-10 h-10 rounded-full border border-navy-100 text-navy-700 hover:bg-royal-50 hover:border-royal-300 font-semibold text-sm grid place-items-center transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="w-10 h-10 rounded-full border border-navy-200 text-navy-800 hover:bg-navy-900 hover:text-white hover:border-navy-900 grid place-items-center transition" aria-label="Next page">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            @else
                <span class="w-10 h-10 rounded-full border border-navy-100 text-navy-300 grid place-items-center cursor-not-allowed">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </span>
            @endif
        </div>
    </nav>
@endif

