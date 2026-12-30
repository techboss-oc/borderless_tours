<x-layouts.app
    title="Contact Borderless Priority Tours | Lagos International Airport Road Office"
    description="Contact Borderless Priority Tours at 2nd Floor, 41 Osolo Way, Ajao Estate, Lagos, Nigeria. Call +234 701 444 1488 or chat with our travel specialists on WhatsApp."
    :wa="wa()->contact()"
>
    @php
        $address = setting('address', '2nd Floor, 41 Osolo Way, By 7&8 Bus Stop, Along Murtala Mohammed International Airport Road, Ajao Estate, Lagos, Nigeria.');
        $customMap = trim((string) setting('maps_embed_url'));
        $mapSrc = $customMap !== ''
            ? $customMap
            : 'https://maps.google.com/maps?q='.rawurlencode('41 Osolo Way, Ajao Estate, Lagos, Nigeria').'&t=&z=15&ie=UTF8&iwloc=&output=embed';
    @endphp

    <x-page-hero
        eyebrow="Get in Touch"
        title="Speak With Our <em>Travel Concierge.</em>"
        subtitle="Visit our Lagos office along Murtala Mohammed International Airport Road, call our operations desk or message us directly on WhatsApp."
        :breadcrumbs="[['label' => 'Contact Us']]"
        :compact="true"
    >
        <x-whatsapp-button :message="wa()->contact()" label="Chat on WhatsApp" class="btn btn-wa" />
        @if(filled(setting('phone_primary')))
            <a href="{{ company_phone_href(setting('phone_primary')) }}" class="btn btn-ghost">
                <i data-lucide="phone" class="w-4 h-4"></i>
                <span>Call {{ setting('phone_primary') }}</span>
            </a>
        @endif
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x space-y-16">
            <div class="grid lg:grid-cols-12 gap-12 items-start">
                {{-- Contact Information Cards --}}
                <div class="lg:col-span-5 space-y-5">
                    <div class="rounded-3xl bg-navy-950 text-white p-7 sm:p-8 space-y-6 shadow-xl">
                        <div>
                            <div class="text-xs uppercase tracking-[0.24em] text-gold-300 font-bold mb-2">Head Office Address</div>
                            <p class="text-sm sm:text-base text-navy-100 leading-relaxed">{{ $address }}</p>
                        </div>

                        <div class="pt-5 border-t border-white/10">
                            <div class="text-xs uppercase tracking-[0.24em] text-sunset-400 font-bold mb-2">Telephone Lines</div>
                            <div class="space-y-2 text-base font-semibold">
                                @foreach(array_filter([setting('phone_primary'), setting('phone_secondary')]) as $ph)
                                    <a href="{{ company_phone_href($ph) }}" class="flex items-center gap-3 hover:text-gold-300 transition">
                                        <i data-lucide="phone" class="w-4 h-4 text-sunset-400"></i>
                                        <span>{{ $ph }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-5 border-t border-white/10">
                            <div class="text-xs uppercase tracking-[0.24em] text-turquoise-300 font-bold mb-2">Official Email Desks</div>
                            <div class="space-y-2 text-sm">
                                @foreach([
                                    'Enquiries' => setting('email_enquiry'),
                                    'Customer Care' => setting('email_care'),
                                    'Operations' => setting('email_ops'),
                                    'General Desk' => setting('email_other'),
                                ] as $dept => $em)
                                    @if(filled($em))
                                        <a href="mailto:{{ $em }}" class="flex items-center justify-between gap-2 py-1 hover:text-gold-300 transition">
                                            <span class="text-navy-300 text-xs">{{ $dept }}</span>
                                            <span class="font-semibold break-all">{{ $em }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-5 border-t border-white/10">
                            <div class="text-xs uppercase tracking-[0.24em] text-gold-300 font-bold mb-1">Opening Hours</div>
                            <p class="text-sm text-navy-100">{{ setting('opening_hours', 'Monday to Friday: 9:00 AM to 6:00 PM') }}</p>
                        </div>

                        <div class="pt-2 flex flex-wrap gap-3">
                            <x-whatsapp-button :message="wa()->contact()" label="WhatsApp Support" class="btn btn-wa btn-sm flex-1" />
                            @if(filled(setting('phone_primary')))
                                <a href="{{ company_phone_href(setting('phone_primary')) }}" class="btn btn-ghost btn-sm flex-1">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                    <span>Call Desk</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Contact Form --}}
                <div class="lg:col-span-7 rounded-[2rem] bg-navy-50/50 border border-navy-100 p-7 sm:p-10">
                    <div class="eyebrow mb-2">Send a Message</div>
                    <h2 class="font-display text-2xl sm:text-3xl text-navy-900">How Can We Plan Your Next Journey?</h2>
                    <p class="text-sm text-navy-600 mt-1">All enquiries are logged directly with our customer care and operations team.</p>

                    <form action="{{ route('contact.send') }}" method="POST" class="mt-7 space-y-4">
                        @csrf
                        <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ct-first" class="label">First Name *</label>
                                <input id="ct-first" type="text" name="first_name" value="{{ old('first_name') }}" required class="input @error('first_name') input-error @enderror">
                                @error('first_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="ct-last" class="label">Last Name *</label>
                                <input id="ct-last" type="text" name="last_name" value="{{ old('last_name') }}" required class="input @error('last_name') input-error @enderror">
                                @error('last_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ct-phone" class="label">Mobile Number *</label>
                                <input id="ct-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input @error('phone') input-error @enderror" placeholder="+234 ...">
                                @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="ct-email" class="label">Email Address *</label>
                                <input id="ct-email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror">
                                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="ct-subject" class="label">Subject *</label>
                            <input id="ct-subject" type="text" name="subject" value="{{ old('subject') }}" required class="input @error('subject') input-error @enderror" placeholder="Holiday Package, Visa Enquiry, Corporate Travel, Partnership...">
                            @error('subject') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="ct-message" class="label">Message *</label>
                            <textarea id="ct-message" name="message" rows="5" required class="input @error('message') input-error @enderror" placeholder="Tell us how our team can assist you...">{{ old('message') }}</textarea>
                            @error('message') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="btn btn-royal btn-lg">
                            <span>Send Message</span>
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Google Maps Location Embed --}}
            <div class="rounded-[2rem] overflow-hidden border border-navy-100 shadow-lg bg-navy-50">
                <iframe
                    title="Borderless Priority Tours Lagos Office Location"
                    src="{{ $mapSrc }}"
                    class="w-full h-96 border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </section>
</x-layouts.app>

