<x-layouts.app
    title="Destination Photo Gallery"
    description="Visual moments from Borderless Priority Tours destinations, island resorts, wildlife safaris and European capitals."
>
    @php
        $lightboxData = $items->getCollection()->map(fn ($g) => [
            'url' => media_url($g->image),
            'alt' => trim($g->title.($g->caption ? ' — '.$g->caption : '')),
        ])->values();
    @endphp

    <x-page-hero
        eyebrow="Visual Moments"
        title="Destination <em>Gallery.</em>"
        subtitle="Postcards from luxury resorts, alpine horizons, island sanctuaries and cultural capitals."
        :image="$items->first()?->image"
        :breadcrumbs="[['label' => 'Gallery']]"
        :compact="true"
    />

    <section
        x-data="gallery(@js($lightboxData))"
        @keydown.escape.window="close()"
        class="section-y bg-white"
    >
        <div class="container-x">
            @if($albums->isNotEmpty())
                <div class="flex flex-wrap gap-2 mb-10">
                    <a href="{{ route('gallery') }}" class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition {{ $activeAlbum === '' ? 'bg-navy-900 text-gold-300' : 'bg-navy-50 text-navy-700 hover:bg-navy-100' }}">
                        All Albums
                    </a>
                    @foreach($albums as $alb)
                        <a href="{{ route('gallery', ['album' => $alb]) }}" class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition {{ $activeAlbum === $alb ? 'bg-navy-900 text-gold-300' : 'bg-navy-50 text-navy-700 hover:bg-navy-100' }}">
                            {{ $alb }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if($items->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($items as $idx => $item)
                        <button
                            type="button"
                            @click="show({{ $idx }})"
                            class="group relative aspect-[4/3] rounded-3xl overflow-hidden bg-navy-950 text-left cursor-pointer shadow-md"
                        >
                            <x-media :path="$item->image" :alt="$item->title" sizes="(min-width: 1024px) 33vw, 100vw" class="w-full h-full object-cover zoom-img" />
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-transparent to-transparent opacity-90"></div>
                            <div class="absolute bottom-4 left-5 right-5">
                                @if($item->album)
                                    <div class="text-[10px] uppercase tracking-widest text-gold-300 font-bold">{{ $item->album }}</div>
                                @endif
                                <div class="font-display text-lg text-white">{{ $item->title }}</div>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{ $items->links() }}

                <div x-show="open" x-cloak class="fixed inset-0 z-[9999] bg-navy-950/95 backdrop-blur-xl flex flex-col justify-between p-4 sm:p-8" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-between text-white">
                        <span class="text-xs uppercase tracking-widest text-gold-300 font-bold" x-text="(active + 1) + ' / ' + images.length"></span>
                        <button type="button" @click="close()" class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 grid place-items-center cursor-pointer" aria-label="Close"><i data-lucide="x" class="w-5 h-5"></i></button>
                    </div>
                    <div class="relative flex-1 flex items-center justify-center">
                        <button type="button" @click="prev()" class="absolute left-2 sm:left-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center cursor-pointer"><i data-lucide="chevron-left" class="w-6 h-6"></i></button>
                        <template x-if="images[active]">
                            <img :src="images[active].url" :alt="images[active].alt" class="max-h-[78vh] max-w-[88vw] rounded-2xl object-contain">
                        </template>
                        <button type="button" @click="next()" class="absolute right-2 sm:right-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center cursor-pointer"><i data-lucide="chevron-right" class="w-6 h-6"></i></button>
                    </div>
                    <div class="text-center text-xs text-navy-200" x-text="images[active] ? images[active].alt : ''"></div>
                </div>
            @else
                <p class="text-center text-navy-500 py-12">Gallery photographs will appear here once published.</p>
            @endif
        </div>
    </section>
</x-layouts.app>

