<x-layouts.app
    :title="$page->seo_title ?: $page->title"
    :description="$page->seo_description ?: $page->title.' — '.setting('company_name')"
>
    <x-page-hero
        eyebrow="Policies & Governance"
        :title="$page->title"
        :subtitle="setting('company_name').' · DMC — Destination Management Company'"
        :breadcrumbs="[['label' => $page->title]]"
        :compact="true"
    />

    <section class="section-y bg-white">
        <div class="container-x grid lg:grid-cols-12 gap-12 items-start">
            <aside class="lg:col-span-4 lg:sticky lg:top-28 rounded-3xl bg-navy-50/70 border border-navy-100 p-6">
                <div class="text-xs uppercase tracking-widest text-navy-400 font-bold mb-3">Legal Documents</div>
                <ul class="space-y-1.5 text-sm">
                    @foreach(config('borderless.legal_pages', []) as $slug => $label)
                        <li>
                            <a
                                href="{{ route('legal.'.$slug) }}"
                                class="flex items-center justify-between px-4 py-2.5 rounded-xl font-semibold transition {{ $page->slug === $slug ? 'bg-navy-900 text-gold-300' : 'text-navy-700 hover:bg-white' }}"
                            >
                                <span>{{ $label }}</span>
                                <i data-lucide="chevron-right" class="w-4 h-4 opacity-70"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <article class="lg:col-span-8">
                <x-prose :content="$page->content" />
                @if($page->updated_at)
                    <p class="mt-10 pt-6 border-t border-navy-100 text-xs text-navy-400">
                        Last updated: {{ $page->updated_at->format('d F Y') }}
                    </p>
                @endif
            </article>
        </div>
    </section>
</x-layouts.app>

