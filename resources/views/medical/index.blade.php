<x-layouts.app
    title="Borderless Priority Care | International Medical Tourism Coordination"
    description="Borderless Priority Care bridges patients with international hospitals, coordinating medical travel, visas, accommodation and companion support with transparency and care."
    :wa="wa()->medical()"
>
    <x-page-hero
        eyebrow="Borderless Priority Care"
        title="Trusted Global <em>Medical Travel</em> &amp; Patient Hospitality."
        subtitle="Comprehensive travel coordination connecting patients and families with accredited healthcare providers around the world."
        :breadcrumbs="[['label' => 'Borderless Priority Care']]"
    >
        <a href="#medical-enquiry" class="btn btn-primary">
            <span>Request Confidential Consultation</span>
            <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
        </a>
        <x-whatsapp-button :message="wa()->medical()" label="WhatsApp Priority Care" class="btn btn-wa" />
    </x-page-hero>

    {{-- Vision Statement --}}
    <section class="section-y bg-white">
        <div class="container-x space-y-20">
            <div class="rounded-[2.25rem] bg-gradient-to-br from-navy-950 via-navy-900 to-turquoise-900 text-white p-8 sm:p-12 lg:p-16 shadow-2xl grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-8">
                    <div class="eyebrow eyebrow-turq mb-4">Our Vision</div>
                    <h2 class="font-display text-2xl sm:text-4xl text-white leading-snug">
                        &ldquo;Our vision is to be a trusted leader in the medical tourism industry, known for our commitment to excellence, personalised care and comprehensive support.&rdquo;
                    </h2>
                    <p class="mt-5 text-navy-100/90 text-base sm:text-lg leading-relaxed">
                        We aim to bridge the gap between top-notch healthcare providers and patients from around the world, ensuring they receive the best possible medical care and hospitality.
                    </p>
                </div>
                <div class="lg:col-span-4 rounded-3xl bg-white/8 border border-white/15 p-6 space-y-3 text-xs text-navy-100">
                    <div class="flex items-center gap-2 text-turquoise-300 font-bold uppercase tracking-widest">
                        <i data-lucide="shield-plus" class="w-4 h-4"></i>
                        <span>Coordination Scope</span>
                    </div>
                    <p class="leading-relaxed">
                        Borderless Priority Care is a medical travel facilitator and logistics coordinator. We do not practise medicine, render clinical diagnoses or guarantee medical outcomes; all clinical evaluations and treatments are performed independently by licensed physicians and partner hospitals.
                    </p>
                </div>
            </div>

            {{-- Why Choose Borderless Priority Care? --}}
            <div>
                <x-section-heading
                    eyebrow="Patient-First Coordination"
                    eyebrow-tone="turq"
                    title="Why Choose <em>Borderless Priority Care?</em>"
                    subtitle="Every detail outside the consultation room is managed thoughtfully so patients and loved ones can focus on recovery and peace of mind."
                    align="center"
                />

                <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-stagger>
                    @foreach([
                        ['icon' => 'award', 'title' => 'Expertise and Experience', 'desc' => 'Seasoned medical travel coordinators guiding hospital dossier submission, medical visa paperwork and flight logistics.'],
                        ['icon' => 'globe', 'title' => 'Global Network', 'desc' => 'Relationships with internationally accredited hospitals and diagnostic centres across India, UAE, Turkey, UK, Germany and Egypt.'],
                        ['icon' => 'hand-heart', 'title' => 'Patient-Centric Approach', 'desc' => 'Attentive airport meet-and-assist, accessible ground transfers, companion travel planning and recovery apartments.'],
                        ['icon' => 'receipt', 'title' => 'Transparent Pricing', 'desc' => 'Clear written estimates directly from partner hospitals alongside itemised travel and accommodation quotations.'],
                    ] as $pillar)
                        <div data-reveal class="rounded-[1.75rem] bg-turquoise-50/40 border border-turquoise-200/70 p-7">
                            <span class="w-12 h-12 rounded-2xl bg-turquoise-500/15 text-turquoise-700 grid place-items-center mb-5">
                                <i data-lucide="{{ $pillar['icon'] }}" class="w-6 h-6"></i>
                            </span>
                            <h3 class="font-display text-xl text-navy-900">{{ $pillar['title'] }}</h3>
                            <p class="mt-2.5 text-sm text-navy-600 leading-relaxed">{{ $pillar['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Enquiry Form --}}
            <div id="medical-enquiry" class="max-w-4xl mx-auto rounded-[2rem] bg-white border border-navy-100 p-7 sm:p-11 shadow-xl">
                <div class="eyebrow eyebrow-turq mb-2">Confidential Intake</div>
                <h2 class="font-display text-2xl sm:text-3xl text-navy-900">Medical Tourism Coordination Enquiry</h2>
                <p class="text-sm text-navy-600 mt-1">
                    Please share basic contact and travel preferences below. Do not include sensitive medical records in this web form — our coordinator will arrange secure hospital channel instructions.
                </p>

                <form action="{{ route('medical.send') }}" method="POST" class="mt-7 space-y-5">
                    @csrf
                    <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="md-name" class="label">Full Name (Patient or Representative) *</label>
                            <input id="md-name" type="text" name="full_name" value="{{ old('full_name') }}" required class="input @error('full_name') input-error @enderror">
                            @error('full_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="md-email" class="label">Email Address *</label>
                            <input id="md-email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror">
                            @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label for="md-phone" class="label">Phone / WhatsApp *</label>
                            <input id="md-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input @error('phone') input-error @enderror">
                            @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="md-res" class="label">Country of Residence</label>
                            <input id="md-res" type="text" name="country_of_residence" value="{{ old('country_of_residence', 'Nigeria') }}" class="input">
                        </div>
                        <div>
                            <label for="md-dest" class="label">Preferred Destination</label>
                            <input id="md-dest" type="text" name="preferred_destination" value="{{ old('preferred_destination') }}" class="input" placeholder="India, UAE, Turkey, UK, Open...">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="md-type" class="label">Specialty / Service Needed *</label>
                            <input id="md-type" type="text" name="treatment_type" value="{{ old('treatment_type') }}" required class="input @error('treatment_type') input-error @enderror" placeholder="e.g. Executive Health Check, Orthopaedics, Cardiology, Fertility">
                            @error('treatment_type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="md-date" class="label">Preferred Travel Window</label>
                            <input id="md-date" type="date" name="preferred_date" value="{{ old('preferred_date') }}" class="input">
                        </div>
                    </div>

                    <div>
                        <label for="md-msg" class="label">Travel &amp; Companion Notes</label>
                        <textarea id="md-msg" name="message" rows="3" class="input" placeholder="Number of accompanying family members, wheelchair assistance, accommodation preferences...">{{ old('message') }}</textarea>
                    </div>

                    <label class="flex items-start gap-3 text-xs text-navy-700 cursor-pointer">
                        <input type="checkbox" name="consent" value="1" @checked(old('consent')) required class="mt-1 rounded border-navy-300">
                        <span>
                            I understand that Borderless Priority Care coordinates medical travel, hospital introductions and hospitality logistics, and does not provide medical advice or guarantee clinical outcomes. *
                        </span>
                    </label>
                    @error('consent') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

                    <div class="flex flex-wrap gap-3 pt-1">
                        <button type="submit" class="btn btn-royal btn-lg">
                            <span>Submit Priority Care Enquiry</span>
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                        <x-whatsapp-button :message="wa()->medical()" label="Speak on WhatsApp" class="btn btn-wa btn-lg" />
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>

