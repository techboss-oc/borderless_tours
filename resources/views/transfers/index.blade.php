<x-layouts.app
    title="Private Chauffeur Transfers & Airport Meet-and-Assist"
    description="Executive chauffeur sedans, VIP SUVs, group sprinters and airport transfers by Borderless Priority Tours."
    :wa="wa()->transfer()"
>
    @php
        $heroImg = $transfers->first()?->image;
    @endphp

    <x-page-hero
        eyebrow="Ground Logistics & Chauffeurs"
        title="Seamless <em>Private Transfers</em> Worldwide."
        subtitle="Punctual airport meet-and-assist, executive sedans, luxury SUVs and group coaches in Lagos, Dubai, London, Paris and over 90 travel hubs."
        :image="$heroImg"
        :breadcrumbs="[['label' => 'Private Transfers']]"
    >
        <a href="#transfer-form" class="btn btn-primary">
            <span>Request Transfer Quote</span>
            <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
        </a>
        <x-whatsapp-button :message="wa()->transfer()" label="Book via WhatsApp" class="btn btn-wa" />
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x space-y-20">
            @if($transfers->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" data-stagger>
                    @foreach($transfers as $tr)
                        <article data-reveal class="group flex flex-col rounded-[1.8rem] bg-white border border-navy-100 overflow-hidden shadow-[0_18px_48px_-26px_rgba(6,13,32,0.25)] hover:shadow-2xl transition-all duration-500">
                            <a href="{{ route('transfers.show', $tr) }}" class="relative aspect-[16/10] overflow-hidden block bg-navy-900">
                                <x-media :path="$tr->image" :alt="$tr->title" sizes="(min-width: 1024px) 33vw, 100vw" class="w-full h-full object-cover zoom-img" />
                                <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 via-transparent to-transparent"></div>
                                @if($tr->vehicle_type)
                                    <span class="absolute top-4 left-4 chip bg-navy-950/80 text-gold-200 border border-white/15 backdrop-blur-md">
                                        {{ $tr->vehicle_type }}
                                    </span>
                                @endif
                            </a>

                            <div class="p-6 flex-1 flex flex-col">
                                <h2 class="font-display text-xl text-navy-900 group-hover:text-royal-600 transition-colors">
                                    <a href="{{ route('transfers.show', $tr) }}">{{ $tr->title }}</a>
                                </h2>

                                <div class="mt-3 flex flex-wrap gap-3 text-xs font-semibold text-navy-600">
                                    @if($tr->passenger_capacity)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-navy-50">
                                            <i data-lucide="users" class="w-3.5 h-3.5 text-royal-600"></i>
                                            Up to {{ $tr->passenger_capacity }} Guests
                                        </span>
                                    @endif
                                    @if($tr->luggage_capacity)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-navy-50">
                                            <i data-lucide="luggage" class="w-3.5 h-3.5 text-sunset-500"></i>
                                            {{ $tr->luggage_capacity }} Bags
                                        </span>
                                    @endif
                                </div>

                                @if($tr->short_description)
                                    <p class="mt-3 text-sm text-navy-600 leading-relaxed line-clamp-2">{{ $tr->short_description }}</p>
                                @endif

                                @if(!empty($tr->locations))
                                    <div class="mt-3 text-xs text-navy-500">
                                        <strong class="text-navy-800">Hubs:</strong> {{ implode(', ', array_slice($tr->locations, 0, 4)) }}
                                    </div>
                                @endif

                                <div class="mt-auto pt-5">
                                    <div class="pt-3 border-t border-navy-100 flex items-baseline justify-between mb-4">
                                        <span class="text-xs text-navy-400 uppercase font-bold tracking-wider">Rate</span>
                                        <span class="font-display text-xl text-navy-900 font-semibold">
                                            {{ $tr->price_label ? 'From '.$tr->price_label : ($tr->price_note ?: 'Route Quote') }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <a href="{{ route('transfers.show', $tr) }}" class="btn btn-outline btn-sm">Details</a>
                                        <x-whatsapp-button :message="wa()->transfer($tr)" label="WhatsApp" class="btn btn-wa btn-sm" />
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- Private Transfer Booking Form --}}
            <div id="transfer-form" class="max-w-4xl mx-auto rounded-[2rem] bg-navy-50/60 border border-navy-100 p-7 sm:p-10">
                <div class="eyebrow mb-2">Ground Concierge</div>
                <h2 class="font-display text-2xl sm:text-3xl text-navy-900">Request a Private Transfer Quotation</h2>
                <p class="text-sm text-navy-600 mt-1">Share your pickup point, destination, flight number (if airport pickup) and passenger count.</p>

                <form action="{{ route('transfers.enquire') }}" method="POST" class="mt-7 space-y-4">
                    @csrf
                    <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tr-svc" class="label">Preferred Vehicle Class</label>
                            <select id="tr-svc" name="private_transfer_id" class="input">
                                <option value="">Advise Best Option</option>
                                @foreach($transfers as $tr)
                                    <option value="{{ $tr->id }}" @selected((int) old('private_transfer_id') === $tr->id)>{{ $tr->title }} ({{ $tr->vehicle_type }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="tr-name" class="label">Full Name *</label>
                            <input id="tr-name" type="text" name="name" value="{{ old('name') }}" required class="input @error('name') input-error @enderror">
                            @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-4 gap-4">
                        <div class="sm:col-span-2">
                            <label for="tr-email" class="label">Email Address *</label>
                            <input id="tr-email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror">
                        </div>
                        <div>
                            <label for="tr-phone" class="label">Phone / WhatsApp *</label>
                            <input id="tr-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input @error('phone') input-error @enderror">
                        </div>
                        <div>
                            <label for="tr-date" class="label">Transfer Date</label>
                            <input id="tr-date" type="date" name="travel_date" value="{{ old('travel_date') }}" class="input">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-4 gap-4">
                        <div>
                            <label for="tr-pax" class="label">Passengers</label>
                            <input id="tr-pax" type="number" name="travellers" value="{{ old('travellers', 2) }}" min="1" max="100" class="input">
                        </div>
                        <div class="sm:col-span-3">
                            <label for="tr-msg" class="label">Pickup, Drop-off &amp; Flight Details *</label>
                            <input id="tr-msg" type="text" name="message" value="{{ old('message') }}" required class="input @error('message') input-error @enderror" placeholder="e.g. DXB Terminal 3 arrival EK784 to Downtown Dubai hotel, 2 suitcases">
                            @error('message') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-2 flex flex-wrap gap-3">
                        <button type="submit" class="btn btn-royal">
                            <span>Submit Transfer Request</span>
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                        <x-whatsapp-button :message="wa()->transfer()" label="Instant WhatsApp Request" class="btn btn-wa" />
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>

