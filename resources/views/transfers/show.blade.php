<x-layouts.app
    :title="$transfer->seo_title ?: $transfer->title"
    :description="$transfer->seo_description ?: $transfer->short_description"
    :image="$transfer->image"
    :wa="wa()->transfer($transfer)"
>
    <x-page-hero
        :eyebrow="$transfer->vehicle_type ?: 'Private Chauffeur Service'"
        :title="$transfer->title"
        :subtitle="$transfer->short_description"
        :image="$transfer->image"
        :breadcrumbs="[
            ['label' => 'Private Transfers', 'url' => route('transfers.index')],
            ['label' => $transfer->title],
        ]"
    >
        <x-whatsapp-button :message="wa()->transfer($transfer)" label="Book on WhatsApp" class="btn btn-wa" />
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7 space-y-8">
                <div class="flex flex-wrap gap-3">
                    @if($transfer->passenger_capacity)
                        <span class="px-4 py-2 rounded-2xl bg-navy-50 text-sm font-bold text-navy-900 inline-flex items-center gap-2">
                            <i data-lucide="users" class="w-4 h-4 text-royal-600"></i>
                            {{ $transfer->passenger_capacity }} Passengers
                        </span>
                    @endif
                    @if($transfer->luggage_capacity)
                        <span class="px-4 py-2 rounded-2xl bg-navy-50 text-sm font-bold text-navy-900 inline-flex items-center gap-2">
                            <i data-lucide="luggage" class="w-4 h-4 text-sunset-500"></i>
                            {{ $transfer->luggage_capacity }} Standard Bags
                        </span>
                    @endif
                    @if($transfer->price_label)
                        <span class="px-4 py-2 rounded-2xl bg-emerald-50 text-sm font-bold text-emerald-800">
                            From {{ $transfer->price_label }}
                        </span>
                    @endif
                </div>

                <x-prose :content="$transfer->description ?: $transfer->short_description" />

                @if(!empty($transfer->locations))
                    <div>
                        <h3 class="font-display text-xl text-navy-900 mb-3">Available Cities &amp; Airports</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($transfer->locations as $loc)
                                <span class="px-3.5 py-1.5 rounded-full border border-navy-200 text-xs font-semibold text-navy-700">{{ $loc }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-5 rounded-3xl bg-navy-50/70 border border-navy-100 p-7">
                <h3 class="font-display text-2xl text-navy-900 mb-4">Enquire About This Vehicle</h3>
                <form action="{{ route('transfers.enquire') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="private_transfer_id" value="{{ $transfer->id }}">

                    <div>
                        <label for="td-name" class="label">Full Name *</label>
                        <input id="td-name" type="text" name="name" value="{{ old('name') }}" required class="input">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label for="td-email" class="label">Email *</label>
                            <input id="td-email" type="email" name="email" value="{{ old('email') }}" required class="input">
                        </div>
                        <div>
                            <label for="td-phone" class="label">Phone *</label>
                            <input id="td-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="td-date" class="label">Transfer Date</label>
                            <input id="td-date" type="date" name="travel_date" value="{{ old('travel_date') }}" class="input">
                        </div>
                        <div>
                            <label for="td-pax" class="label">Passengers</label>
                            <input id="td-pax" type="number" name="travellers" value="{{ old('travellers', 2) }}" min="1" class="input">
                        </div>
                    </div>
                    <div>
                        <label for="td-msg" class="label">Pickup &amp; Destination Details *</label>
                        <textarea id="td-msg" name="message" rows="3" required class="input" placeholder="Airport/hotel pickup, flight number, destination...">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-royal w-full">Request Quotation</button>
                    <x-whatsapp-button :message="wa()->transfer($transfer)" label="Book on WhatsApp" class="btn btn-wa w-full" />
                </form>
            </aside>
        </div>
    </section>
</x-layouts.app>

