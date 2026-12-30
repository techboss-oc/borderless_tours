@props(['service'])
<article
    data-reveal
    class="group flex flex-col rounded-[1.75rem] bg-white border border-navy-100 overflow-hidden shadow-[0_18px_46px_-26px_rgba(6,13,32,0.25)] hover:shadow-[0_26px_64px_-24px_rgba(31,77,224,0.26)] hover:-translate-y-1 transition-all duration-500"
>
    <a href="{{ route('visa.show', $service) }}" class="relative aspect-[16/10] overflow-hidden block bg-navy-900">
        <x-media
            :path="$service->image"
            :alt="$service->title"
            sizes="(min-width: 1280px) 360px, (min-width: 768px) 48vw, 94vw"
            class="w-full h-full object-cover zoom-img"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-navy-950/25 to-transparent"></div>
        <div class="absolute top-4 left-4 flex flex-wrap gap-1.5">
            @if($service->is_uae_deal)
                <span class="chip bg-gold-400 text-navy-950">UAE &amp; Gulf Desk</span>
            @elseif($service->category)
                <span class="chip bg-navy-950/75 text-gold-200 border border-white/15 backdrop-blur-md">{{ $service->category }}</span>
            @endif
        </div>
        @if($service->country)
            <div class="absolute bottom-3.5 left-4 text-xs font-bold uppercase tracking-[0.2em] text-turquoise-300">
                {{ $service->country }}
            </div>
        @endif
    </a>

    <div class="flex-1 flex flex-col p-6">
        <h3 class="font-display text-xl text-navy-900 group-hover:text-royal-600 transition-colors">
            <a href="{{ route('visa.show', $service) }}">{{ $service->title }}</a>
        </h3>
        @if($service->short_description)
            <p class="mt-2 text-sm text-navy-600 leading-relaxed line-clamp-2">{{ $service->short_description }}</p>
        @endif

        @if($service->price_label || $service->price_note)
            <div class="mt-4 pt-3 border-t border-navy-100 text-xs text-navy-500 flex items-center gap-2">
                <i data-lucide="info" class="w-3.5 h-3.5 text-royal-600 shrink-0"></i>
                <span>{{ $service->price_label ? 'From '.$service->price_label : $service->price_note }}</span>
            </div>
        @endif

        <div class="mt-auto pt-4 grid grid-cols-2 gap-2.5">
            <a href="{{ route('visa.show', $service) }}" class="btn btn-outline btn-sm w-full">
                <span>Requirements</span>
            </a>
            <x-whatsapp-button :message="wa()->visa($service)" label="Enquire" class="btn btn-wa btn-sm w-full" />
        </div>
    </div>
</article>

