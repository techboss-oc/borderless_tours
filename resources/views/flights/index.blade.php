<x-layouts.app
    title="Flight Booking Assistance & Fare Quotations"
    description="Request competitive international and regional flight quotations across Economy, Premium Economy, Business and First Class with Borderless Priority Tours."
    :wa="wa()->flight()"
>
    <x-page-hero
        eyebrow="Ticketing & Air Concierge"
        title="Tailored International <em>Flight Quotations.</em>"
        subtitle="Tell us your route, travel dates and cabin preference. Our ticketing specialists compare global airline inventories to send curated itinerary and fare options."
        :breadcrumbs="[['label' => 'Flight Booking Assistance']]"
    >
        <x-whatsapp-button :message="wa()->flight()" label="Instant Flight Quote on WhatsApp" class="btn btn-wa" />
    </x-page-hero>

    <section class="section-y bg-navy-50/50">
        <div class="container-x grid lg:grid-cols-12 gap-12 items-start">
            {{-- Flight Quotation Request Form --}}
            <div class="lg:col-span-8 rounded-[2rem] bg-white border border-navy-100 p-7 sm:p-10 shadow-xl" x-data="flightForm(@js(old('trip_type', 'return')))">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 mb-7 border-b border-navy-100">
                    <div>
                        <div class="eyebrow mb-1">Air Travel Desk</div>
                        <h2 class="font-display text-2xl sm:text-3xl text-navy-900">Flight Quotation Enquiry</h2>
                    </div>
                    <span class="chip bg-royal-50 text-royal-700 border border-royal-200">Concierge Quotation Desk</span>
                </div>

                <form action="{{ route('flights.send') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

                    {{-- One-way or Return --}}
                    <div class="inline-flex p-1.5 rounded-full bg-navy-50 border border-navy-100">
                        <label class="cursor-pointer">
                            <input type="radio" name="trip_type" value="return" x-model="type" class="sr-only">
                            <span class="px-5 py-2 rounded-full text-xs font-bold inline-block transition" :class="type === 'return' ? 'bg-navy-900 text-gold-300 shadow' : 'text-navy-600'">Return Trip</span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="trip_type" value="oneway" x-model="type" class="sr-only">
                            <span class="px-5 py-2 rounded-full text-xs font-bold inline-block transition" :class="type === 'oneway' ? 'bg-navy-900 text-gold-300 shadow' : 'text-navy-600'">One-Way Trip</span>
                        </label>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="fl-dep" class="label">Departure City / Airport *</label>
                            <input id="fl-dep" type="text" name="departure_airport" value="{{ old('departure_airport', 'Lagos (LOS)') }}" required class="input @error('departure_airport') input-error @enderror" placeholder="e.g. Lagos (LOS) or Abuja (ABV)">
                            @error('departure_airport') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="fl-arr" class="label">Destination City / Airport *</label>
                            <input id="fl-arr" type="text" name="destination_airport" value="{{ old('destination_airport') }}" required class="input @error('destination_airport') input-error @enderror" placeholder="e.g. London Heathrow (LHR), Dubai (DXB)">
                            @error('destination_airport') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="fl-ddate" class="label">Departure Date *</label>
                            <input id="fl-ddate" type="date" name="departure_date" value="{{ old('departure_date') }}" required class="input @error('departure_date') input-error @enderror">
                            @error('departure_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div x-show="type === 'return'">
                            <label for="fl-rdate" class="label">Return Date *</label>
                            <input id="fl-rdate" type="date" name="return_date" value="{{ old('return_date') }}" :required="type === 'return'" class="input @error('return_date') input-error @enderror">
                            @error('return_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="fl-adults" class="label">Adults (12+ yrs) *</label>
                            <input id="fl-adults" type="number" name="adults" value="{{ old('adults', 1) }}" min="1" max="20" required class="input">
                        </div>
                        <div>
                            <label for="fl-children" class="label">Children (2–11 yrs)</label>
                            <input id="fl-children" type="number" name="children" value="{{ old('children', 0) }}" min="0" max="15" class="input">
                        </div>
                        <div>
                            <label for="fl-infants" class="label">Infants (&lt;2 yrs)</label>
                            <input id="fl-infants" type="number" name="infants" value="{{ old('infants', 0) }}" min="0" max="10" class="input">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-navy-100">
                        <h3 class="font-display text-lg text-navy-900 mb-3">Passenger Contact Details</h3>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div>
                                <label for="fl-name" class="label">Full Name *</label>
                                <input id="fl-name" type="text" name="full_name" value="{{ old('full_name') }}" required class="input @error('full_name') input-error @enderror">
                                @error('full_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="fl-email" class="label">Email Address *</label>
                                <input id="fl-email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror">
                                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="fl-phone" class="label">Phone / WhatsApp *</label>
                                <input id="fl-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input @error('phone') input-error @enderror">
                                @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="fl-notes" class="label">Cabin Class, Preferred Airlines &amp; Flexible Date Notes</label>
                        <textarea id="fl-notes" name="notes" rows="3" class="input" placeholder="Economy, Business or First Class; preferred transit hubs, extra baggage or transit visa guidance...">{{ old('notes') }}</textarea>
                    </div>

                    <p class="text-xs text-navy-500">
                        Note: Submitting this form requests a personalised airline fare quotation from our ticketing desk; no ticket is issued or charged until you confirm our written fare offer.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="btn btn-royal btn-lg">
                            <span>Request Flight Quotation</span>
                            <i data-lucide="plane-takeoff" class="w-4 h-4"></i>
                        </button>
                        <x-whatsapp-button :message="wa()->flight()" label="Quote via WhatsApp" class="btn btn-wa btn-lg" />
                    </div>
                </form>
            </div>

            {{-- Why Book Flights With a DMC --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-3xl bg-navy-950 text-white p-7 space-y-5">
                    <div class="text-xs uppercase tracking-[0.24em] text-gold-300 font-bold">Why Use Our Flight Desk?</div>
                    @foreach([
                        ['icon' => 'route', 'title' => 'Transit-Visa Aware Routing', 'desc' => 'We check transit rules for your passport before recommending multi-stop itineraries.'],
                        ['icon' => 'users', 'title' => 'Corporate, Family & Group Fares', 'desc' => 'Coordinated seating, multi-city business routing and group blocks.'],
                        ['icon' => 'life-buoy', 'title' => 'Human Rebooking Support', 'desc' => 'Direct assistance when schedules shift or travel plans evolve.'],
                    ] as $adv)
                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-white/10 text-turquoise-300 grid place-items-center shrink-0">
                                <i data-lucide="{{ $adv['icon'] }}" class="w-5 h-5"></i>
                            </span>
                            <div>
                                <h3 class="font-bold text-sm text-white">{{ $adv['title'] }}</h3>
                                <p class="text-xs text-navy-200 mt-0.5 leading-relaxed">{{ $adv['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>

