@props([
    'selectedService' => null,
    'allServices' => collect(),
])
<div id="visa-enquiry-form" class="rounded-[2rem] bg-white border border-navy-100 p-7 sm:p-10 shadow-[0_24px_70px_-26px_rgba(6,13,32,0.25)]">
    <div class="eyebrow mb-2">Visa Advisory Desk</div>
    <h3 class="font-display text-2xl sm:text-3xl text-navy-900">Submit a Visa Assistance Enquiry</h3>
    <p class="text-sm text-navy-600 mt-2">
        Complete the details below and a visa specialist will review your profile, share the tailored document checklist and guide your next steps.
    </p>

    <form action="{{ route('visa.enquire') }}" method="POST" class="mt-7 space-y-5">
        @csrf
        <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

        @if($selectedService)
            <input type="hidden" name="visa_service_id" value="{{ $selectedService->id }}">
        @elseif($allServices->isNotEmpty())
            <div>
                <label for="vf-service" class="label">Select Visa Service (Optional)</label>
                <select id="vf-service" name="visa_service_id" class="input">
                    <option value="">General Visa Assistance</option>
                    @foreach($allServices as $svc)
                        <option value="{{ $svc->id }}" @selected((int) old('visa_service_id') === $svc->id)>
                            {{ $svc->title }}{{ $svc->country ? ' — '.$svc->country : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="vf-name" class="label">Full Name (as on Passport) *</label>
                <input id="vf-name" type="text" name="full_name" value="{{ old('full_name') }}" required class="input @error('full_name') input-error @enderror" placeholder="e.g. Adewale Ogunleye">
                @error('full_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="vf-email" class="label">Email Address *</label>
                <input id="vf-email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror" placeholder="you@example.com">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label for="vf-phone" class="label">Phone / WhatsApp *</label>
                <input id="vf-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input @error('phone') input-error @enderror" placeholder="+234 ...">
                @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="vf-nat" class="label">Nationality *</label>
                <input id="vf-nat" type="text" name="nationality" value="{{ old('nationality', 'Nigerian') }}" required class="input @error('nationality') input-error @enderror">
                @error('nationality') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="vf-res" class="label">Country of Residence *</label>
                <input id="vf-res" type="text" name="country_of_residence" value="{{ old('country_of_residence', 'Nigeria') }}" required class="input @error('country_of_residence') input-error @enderror">
                @error('country_of_residence') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label for="vf-dest" class="label">Destination Country *</label>
                <input id="vf-dest" type="text" name="destination_country" value="{{ old('destination_country', $selectedService?->country) }}" required class="input @error('destination_country') input-error @enderror" placeholder="e.g. United Kingdom, UAE, Canada">
                @error('destination_country') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="vf-cat" class="label">Visa Category *</label>
                <input id="vf-cat" type="text" name="visa_category" value="{{ old('visa_category', $selectedService?->category ?: 'Tourist / Visit Visa') }}" required class="input @error('visa_category') input-error @enderror" placeholder="Tourist, Business, Extension...">
                @error('visa_category') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="vf-date" class="label">Intended Travel Date</label>
                <input id="vf-date" type="date" name="travel_date" value="{{ old('travel_date') }}" class="input">
            </div>
        </div>

        <div>
            <label for="vf-info" class="label">Additional Information</label>
            <textarea id="vf-info" name="additional_info" rows="3" class="input" placeholder="Number of applicants, travel purpose, prior travel history or specific questions...">{{ old('additional_info') }}</textarea>
        </div>

        {{-- Mandatory Immigration Authority Disclaimer --}}
        <div class="rounded-2xl bg-amber-50/80 border border-amber-200 p-4 text-xs text-amber-950 leading-relaxed flex items-start gap-3">
            <i data-lucide="shield-check" class="w-4 h-4 text-amber-700 mt-0.5 shrink-0"></i>
            <div>
                <strong>Important Immigration Disclaimer:</strong> Borderless Priority Tours provides visa advisory, document review and application support services only. We are not an embassy or government agency, and we never guarantee visa approval or processing times. All visa decisions rest exclusively with the relevant sovereign immigration authorities.
                <a href="{{ route('legal.visa-disclaimer') }}" class="underline font-semibold ml-1">Read full Visa Disclaimer</a>.
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-1">
            <button type="submit" class="btn btn-royal btn-lg">
                <span>Submit Visa Enquiry</span>
                <i data-lucide="send" class="w-4 h-4"></i>
            </button>
            <x-whatsapp-button :message="wa()->visa($selectedService)" label="Chat With Visa Desk" class="btn btn-wa btn-lg" />
        </div>
    </form>
</div>

