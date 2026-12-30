@if(session('success') || session('error'))
    @php
        $isError = session()->has('error');
        $msg = session('error') ?: session('success');
    @endphp
    <div
        x-data="toast(@js($msg))"
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        role="status"
        class="fixed top-24 right-4 sm:right-6 z-50 max-w-md rounded-2xl p-4 pr-11 shadow-2xl border backdrop-blur-xl {{ $isError ? 'bg-rose-950/95 border-rose-400/30 text-white' : 'bg-navy-950/95 border-turquoise-400/35 text-white' }}"
    >
        <div class="flex items-start gap-3">
            <span class="w-8 h-8 rounded-xl grid place-items-center shrink-0 {{ $isError ? 'bg-rose-500/20 text-rose-300' : 'bg-turquoise-400/20 text-turquoise-300' }}">
                <i data-lucide="{{ $isError ? 'triangle-alert' : 'circle-check' }}" class="w-4 h-4"></i>
            </span>
            <div class="text-sm leading-snug">
                <div class="font-bold">{{ $isError ? 'Please check your submission' : 'Confirmed' }}</div>
                <div class="text-white/85 mt-0.5">{{ $msg }}</div>
            </div>
        </div>
        <button type="button" @click="show = false" aria-label="Dismiss notification" class="absolute top-3.5 right-3.5 text-white/60 hover:text-white cursor-pointer">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
@endif

