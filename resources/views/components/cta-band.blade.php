@props([
    'eyebrow' => 'Bespoke Travel Concierge',
    'title' => 'Not Sure Where to <em>Go Next?</em>',
    'subtitle' => 'Tell us your travel dreams. Our team will help you find the perfect journey.',
    'image' => null,
    'waMessage' => null,
    'primaryLabel' => 'Chat With Us on WhatsApp',
    'secondaryLabel' => 'Explore Our Tours',
    'secondaryUrl' => null,
])
<section class="section-y">
    <div class="container-x">
        <div class="relative isolate overflow-hidden rounded-[2.25rem] bg-navy-950 text-white px-7 py-14 sm:px-12 sm:py-20 lg:px-20 lg:py-24 shadow-2xl">
            @if($image)
                <div class="absolute inset-0 -z-10" data-parallax="8">
                    <x-media :path="$image" alt="" sizes="100vw" class="w-full h-[116%] object-cover opacity-35" />
                </div>
            @endif
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950 via-navy-950/90 to-royal-900/70"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 w-96 h-96 rounded-full bg-sunset-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 -bottom-24 w-96 h-96 rounded-full bg-turquoise-400/20 blur-3xl"></div>

            <div class="max-w-2xl">
                <div class="eyebrow eyebrow-light mb-4" data-reveal>{{ $eyebrow }}</div>
                <h2 class="display display-light text-3xl sm:text-5xl lg:text-[3.5rem] text-white leading-[1.03]" data-split>
                    {!! $title !!}
                </h2>
                <p class="mt-5 text-base sm:text-lg text-navy-100/85 leading-relaxed" data-reveal>
                    {{ $subtitle }}
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-4" data-reveal>
                    <x-whatsapp-button :message="$waMessage" :label="$primaryLabel" class="btn btn-wa btn-lg" />
                    <a href="{{ $secondaryUrl ?: route('tours.index') }}" class="btn btn-ghost btn-lg">
                        <span>{{ $secondaryLabel }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

