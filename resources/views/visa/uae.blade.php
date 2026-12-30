<x-layouts.app
    title="UAE & Gulf Visa Deals | Visit Visas, Extensions & Regional Changes"
    description="Dedicated UAE visit visa assistance, UAE visa extensions, airport-to-airport visa change, Oman visa change packages, Qatar, Saudi Arabia and Armenia visa support."
    :wa="wa()->visa()"
>
    @php
        $heroImg = $uaeDeals->first()?->image ?? $globalVisas->first()?->image;
    @endphp

    <x-page-hero
        eyebrow="Middle East & Caucasus Visa Desk"
        title="UAE &amp; Regional <em>Visa Assistance.</em>"
        subtitle="Seamless guidance for UAE visit visas, visa extensions, airport-to-airport status changes, Oman change packages, Qatar, Saudi Arabia and Armenia."
        :image="$heroImg"
        :breadcrumbs="[
            ['label' => 'Visa Services', 'url' => route('visa.index')],
            ['label' => 'UAE & Gulf Visa Deals'],
        ]"
    >
        <a href="#visa-enquiry-form" class="btn btn-primary">
            <span>Request Assessment</span>
            <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
        </a>
        <x-whatsapp-button :message="wa()->visa()" label="Chat on WhatsApp" class="btn btn-wa" />
    </x-page-hero>

    <section class="section-y bg-navy-50/40">
        <div class="container-x space-y-16">
            @if($uaeDeals->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($uaeDeals as $deal)
                        <x-visa-card :service="$deal" />
                    @endforeach
                </div>
            @endif

            <div class="max-w-4xl mx-auto">
                @include('visa._form', ['allServices' => $allServices, 'selectedService' => null])
            </div>
        </div>
    </section>
</x-layouts.app>

