<x-layouts.app
    :title="$category->seo_title ?: $category->name.' Packages'"
    :description="$category->seo_description ?: $category->short_description"
    :image="$category->image"
>
    <x-page-hero
        eyebrow="Curated Travel Style"
        :title="$category->name"
        :subtitle="$category->short_description"
        :image="$category->image"
        :breadcrumbs="[
            ['label' => 'Tour Packages', 'url' => route('tours.index')],
            ['label' => $category->name],
        ]"
    >
        <x-whatsapp-button
            :message="'Hello Borderless Priority Tours, I am interested in planning a '.$category->name.' experience. Please share options.'"
            label="Plan With a Specialist"
            class="btn btn-wa"
        />
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x">
            @if(filled($category->description))
                <div class="max-w-3xl mb-12">
                    <x-prose :content="$category->description" />
                </div>
            @endif

            @if($tours->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($tours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>
                {{ $tours->links() }}
            @else
                <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-10 text-center max-w-xl mx-auto">
                    <h2 class="font-display text-2xl text-navy-900">Bespoke {{ $category->name }} Itineraries</h2>
                    <p class="mt-2 text-sm text-navy-600">Our travel designers tailor every {{ strtolower($category->name) }} itinerary to your dates, group size and preferred destinations.</p>
                    <x-whatsapp-button
                        :message="'Hello Borderless Priority Tours, please help me plan a bespoke '.$category->name.' trip.'"
                        label="Request Custom Proposal"
                        class="btn btn-wa mt-5"
                    />
                </div>
            @endif

            @if($otherCategories->isNotEmpty())
                <div class="mt-20 pt-14 border-t border-navy-100">
                    <h3 class="font-display text-2xl text-navy-900 mb-6">Explore Other Travel Styles</h3>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($otherCategories as $cat)
                            <a href="{{ route('experiences.show', $cat) }}" class="px-5 py-2.5 rounded-full border border-navy-200 text-sm font-semibold text-navy-800 hover:bg-navy-900 hover:text-white transition">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>

