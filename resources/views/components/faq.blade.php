@props(['items' => []])
@php
    $faqs = collect($items)->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null))->values();
@endphp
@if($faqs->isNotEmpty())
    <div x-data="{ open: 0 }" class="divide-y divide-navy-100 rounded-3xl border border-navy-100 bg-white overflow-hidden">
        @foreach($faqs as $idx => $faq)
            <div>
                <button
                    type="button"
                    @click="open = open === {{ $idx }} ? -1 : {{ $idx }}"
                    class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-navy-50/50 transition cursor-pointer"
                    :aria-expanded="(open === {{ $idx }}).toString()"
                >
                    <span class="font-display text-lg text-navy-900">{{ $faq['question'] }}</span>
                    <span class="w-8 h-8 rounded-full bg-navy-50 text-navy-700 grid place-items-center shrink-0 transition-transform duration-300" :class="open === {{ $idx }} ? 'rotate-45 bg-sunset-500 text-white' : ''">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                    </span>
                </button>
                <div
                    x-show="open === {{ $idx }}"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="px-6 pb-6 text-sm sm:text-base text-navy-600 leading-relaxed"
                >
                    {!! nl2br(e($faq['answer'])) !!}
                </div>
            </div>
        @endforeach
    </div>
@endif

