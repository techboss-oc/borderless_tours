<x-layouts.app
    :title="$activeCategory ? $activeCategory->name.' | Travel Guides' : ($activeTag ? '#'.$activeTag->name.' | Travel Guides' : 'Travel Guides, Visa Intelligence & Destination Journal')"
    description="Expert travel tips, visa documentation checklists, destination guides and luxury holiday inspiration from Borderless Priority Tours."
>
    @php
        $heroTitle = $activeCategory
            ? e($activeCategory->name)
            : ($activeTag ? 'Tagged: <em>#'.e($activeTag->name).'</em>' : 'Travel Guides &amp; <em>Global Journal.</em>');
        $heroImg = $posts->first()?->featured_image;
    @endphp

    <x-page-hero
        eyebrow="The Borderless Journal"
        :title="$heroTitle"
        :subtitle="$activeCategory?->description ?: 'Practical visa briefings, destination intelligence and seasonal inspiration written by our international travel desk.'"
        :image="$heroImg"
        :breadcrumbs="array_values(array_filter([
            ['label' => 'Travel Guides', 'url' => ($activeCategory || $activeTag) ? route('blog.index') : null],
            $activeCategory ? ['label' => $activeCategory->name] : null,
            $activeTag ? ['label' => '#'.$activeTag->name] : null,
        ]))"
        :compact="true"
    />

    <section class="section-y bg-white">
        <div class="container-x">
            {{-- Category Filter & Search --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-8 mb-10 border-b border-navy-100">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('blog.index') }}" class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition {{ (!$activeCategory && !$activeTag) ? 'bg-navy-900 text-gold-300' : 'bg-navy-50 text-navy-700 hover:bg-navy-100' }}">
                        All Guides
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('blog.category', $cat) }}" class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition {{ $activeCategory?->id === $cat->id ? 'bg-navy-900 text-gold-300' : 'bg-navy-50 text-navy-700 hover:bg-navy-100' }}">
                            {{ $cat->name }} ({{ $cat->posts_count ?? 0 }})
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('blog.index') }}" method="GET" class="flex gap-2 w-full lg:w-72">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search articles..." class="input py-2.5 text-sm">
                    <button type="submit" class="btn btn-navy btn-sm" aria-label="Search articles"><i data-lucide="search" class="w-4 h-4"></i></button>
                </form>
            </div>

            @if($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($posts as $post)
                        <article data-reveal class="group flex flex-col rounded-[1.75rem] bg-white border border-navy-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500">
                            <a href="{{ route('blog.show', $post) }}" class="relative aspect-[16/10] overflow-hidden block bg-navy-900">
                                <x-media :path="$post->featured_image" :alt="$post->title" sizes="(min-width: 1024px) 33vw, 100vw" class="w-full h-full object-cover zoom-img" />
                                @if($post->category)
                                    <span class="absolute top-4 left-4 chip bg-navy-950/80 text-gold-200 backdrop-blur-md border border-white/15">
                                        {{ $post->category->name }}
                                    </span>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="text-xs text-navy-400 font-semibold mb-2">
                                    {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }} · {{ $post->reading_time }} min read
                                </div>
                                <h2 class="font-display text-xl text-navy-900 group-hover:text-royal-600 transition-colors leading-snug">
                                    <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                                </h2>
                                @if($post->excerpt)
                                    <p class="mt-2.5 text-sm text-navy-600 leading-relaxed line-clamp-3">{{ $post->excerpt }}</p>
                                @endif
                                <a href="{{ route('blog.show', $post) }}" class="mt-auto pt-4 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-royal-600">
                                    <span>Read Article</span>
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{ $posts->links() }}
            @else
                <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-12 text-center max-w-lg mx-auto">
                    <h2 class="font-display text-2xl text-navy-900">No Articles Found</h2>
                    <p class="text-sm text-navy-600 mt-2">Try another keyword or browse our complete travel guide archive.</p>
                    <a href="{{ route('blog.index') }}" class="btn btn-outline btn-sm mt-5">All Travel Guides</a>
                </div>
            @endif

            @if($tags->isNotEmpty())
                <div class="mt-16 pt-10 border-t border-navy-100">
                    <div class="text-xs uppercase tracking-widest text-navy-400 font-bold mb-3">Popular Topics</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                            <a href="{{ route('blog.tag', $tag) }}" class="px-3.5 py-1.5 rounded-full border border-navy-200 text-xs font-semibold text-navy-700 hover:bg-navy-900 hover:text-white transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>

