<x-layouts.app
    :title="$post->seo_title ?: $post->title"
    :description="$post->seo_description ?: $post->excerpt"
    :image="$post->featured_image"
    :schema="[$articleSchema]"
    :wa="wa()->article($post)"
    og-type="article"
>
    <x-page-hero
        :eyebrow="($post->category?->name ?: 'Travel Guide').' · '.$post->reading_time.' min read'"
        :title="$post->title"
        :subtitle="$post->excerpt"
        :image="$post->featured_image"
        :breadcrumbs="array_values(array_filter([
            ['label' => 'Travel Guides', 'url' => route('blog.index')],
            $post->category ? ['label' => $post->category->name, 'url' => route('blog.category', $post->category)] : null,
            ['label' => $post->title],
        ]))"
    />

    <section class="section-y bg-white">
        <div class="container-x grid lg:grid-cols-12 gap-12 items-start">
            <article class="lg:col-span-8">
                <div class="flex flex-wrap items-center gap-4 text-xs text-navy-500 pb-6 mb-8 border-b border-navy-100">
                    <span>Published {{ ($post->published_at ?? $post->created_at)?->format('d F Y') }}</span>
                    <span>·</span>
                    <span>By {{ $post->author?->name ?: setting('company_name') }}</span>
                </div>

                <x-prose :content="$post->content" />

                @if($post->tags->isNotEmpty())
                    <div class="mt-10 pt-6 border-t border-navy-100 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-navy-400 mr-2">Tags:</span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog.tag', $tag) }}" class="px-3.5 py-1.5 rounded-full bg-navy-50 text-xs font-semibold text-navy-700 hover:bg-navy-900 hover:text-white transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>

            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-navy-950 text-white p-7 space-y-4">
                    <div class="text-xs uppercase tracking-[0.24em] text-gold-300 font-bold">Inspired to Travel?</div>
                    <h3 class="font-display text-2xl text-white">Turn This Guide Into Your Next Journey</h3>
                    <p class="text-sm text-navy-200 leading-relaxed">
                        Speak directly with our Lagos international travel desk for tailored packages, flights and visa guidance.
                    </p>
                    <x-whatsapp-button :message="wa()->article($post)" label="Plan Trip on WhatsApp" class="btn btn-wa w-full" />
                    <a href="{{ route('tours.index') }}" class="btn btn-ghost w-full">Browse Tour Packages</a>
                </div>
            </aside>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="section-y bg-navy-50/50">
            <div class="container-x">
                <x-section-heading eyebrow="Further Reading" title="Related <em>Travel Guides.</em>" />
                <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($related as $rel)
                        <article class="group rounded-[1.75rem] bg-white border border-navy-100 overflow-hidden shadow-sm">
                            <a href="{{ route('blog.show', $rel) }}" class="aspect-[16/10] overflow-hidden block bg-navy-900">
                                <x-media :path="$rel->featured_image" :alt="$rel->title" sizes="360px" class="w-full h-full object-cover zoom-img" />
                            </a>
                            <div class="p-6">
                                <h3 class="font-display text-lg text-navy-900 group-hover:text-royal-600 transition-colors">
                                    <a href="{{ route('blog.show', $rel) }}">{{ $rel->title }}</a>
                                </h3>
                                <p class="text-xs text-navy-500 mt-2 line-clamp-2">{{ $rel->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>

