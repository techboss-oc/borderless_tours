@props(['items' => []])
<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-xs text-navy-200']) }}>
    <ol class="flex flex-wrap items-center gap-2">
        <li>
            <a href="{{ route('home') }}" class="hover:text-gold-300 transition inline-flex items-center gap-1">
                <span>Home</span>
            </a>
        </li>
        @foreach($items as $item)
            <li class="flex items-center gap-2">
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-60"></i>
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-gold-300 transition">{{ $item['label'] }}</a>
                @else
                    <span class="text-gold-200 font-semibold">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

