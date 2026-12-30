<x-layouts.app
    :title="$visaService->seo_title ?: $visaService->title"
    :description="$visaService->seo_description ?: $visaService->short_description"
    :image="$visaService->image"
    :wa="wa()->visa($visaService)"
>
    <x-page-hero
        :eyebrow="($visaService->country ?: 'International').($visaService->category ? ' · '.$visaService->category : '')"
        :title="$visaService->title"
        :subtitle="$visaService->short_description"
        :image="$visaService->image"
        :breadcrumbs="array_values(array_filter([
            ['label' => 'Visa Services', 'url' => route('visa.index')],
            $visaService->is_uae_deal ? ['label' => 'UAE & Gulf Deals', 'url' => route('uae-visa.index')] : null,
            ['label' => $visaService->title],
        ]))"
    >
        <a href="#visa-enquiry-form" class="btn btn-primary">
            <span>Start Visa Enquiry</span>
            <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
        </a>
        <x-whatsapp-button :message="wa()->visa($visaService)" label="Enquire on WhatsApp" class="btn btn-wa" />
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x space-y-16">
            <div class="grid lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-7 space-y-10">
                    <div>
                        <h2 class="font-display text-2xl sm:text-3xl text-navy-900 mb-4">Service Overview</h2>
                        <x-prose :content="$visaService->description ?: $visaService->short_description" />
                    </div>

                    @if(!empty($visaService->requirements))
                        <div class="rounded-3xl bg-navy-50/60 border border-navy-100 p-7">
                            <h3 class="font-display text-xl text-navy-900 mb-4 flex items-center gap-2.5">
                                <i data-lucide="list-checks" class="w-5 h-5 text-royal-600"></i>
                                <span>Eligibility &amp; General Requirements</span>
                            </h3>
                            <ul class="space-y-2.5 text-sm text-navy-700">
                                @foreach($visaService->requirements as $req)
                                    <li class="flex items-start gap-2.5">
                                        <i data-lucide="circle-check" class="w-4 h-4 text-royal-600 mt-0.5 shrink-0"></i>
                                        <span>{{ $req }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!empty($visaService->documents))
                        <div class="rounded-3xl bg-white border border-navy-100 p-7 shadow-sm">
                            <h3 class="font-display text-xl text-navy-900 mb-4 flex items-center gap-2.5">
                                <i data-lucide="files" class="w-5 h-5 text-sunset-500"></i>
                                <span>Supporting Documents Checklist</span>
                            </h3>
                            <ul class="space-y-2.5 text-sm text-navy-700">
                                @foreach($visaService->documents as $doc)
                                    <li class="flex items-start gap-2.5">
                                        <i data-lucide="file-check" class="w-4 h-4 text-turquoise-600 mt-0.5 shrink-0"></i>
                                        <span>{{ $doc }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <aside class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                    <div class="rounded-3xl bg-navy-950 text-white p-7 space-y-4">
                        <div class="text-xs uppercase tracking-[0.24em] text-gold-300 font-bold">Fees &amp; Processing Notes</div>
                        @if($visaService->price_label)
                            <div class="font-display text-3xl text-white">{{ $visaService->price_label }}</div>
                        @endif
                        @if($visaService->price_note)
                            <p class="text-sm text-navy-100">{{ $visaService->price_note }}</p>
                        @endif
                        @if($visaService->processing_info)
                            <div class="pt-4 border-t border-white/10 text-xs text-navy-200 leading-relaxed">
                                <strong class="text-white block mb-1">Processing Information:</strong>
                                {{ $visaService->processing_info }}
                            </div>
                        @endif
                        <div class="pt-4 border-t border-white/10 text-xs text-gold-200/90 leading-relaxed">
                            Visa approval, validity and processing timelines are decided solely by the relevant embassy or immigration authority.
                        </div>
                        <x-whatsapp-button :message="wa()->visa($visaService)" label="Speak With Our Visa Desk" class="btn btn-wa w-full" />
                    </div>

                    @if($otherVisas->isNotEmpty())
                        <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-6">
                            <h4 class="font-display text-lg text-navy-900 mb-3">Related Visa Services</h4>
                            <ul class="space-y-2 text-sm">
                                @foreach($otherVisas as $ov)
                                    <li>
                                        <a href="{{ route('visa.show', $ov) }}" class="flex items-center justify-between py-2 px-3 rounded-xl hover:bg-white transition font-semibold text-navy-800">
                                            <span>{{ $ov->title }}</span>
                                            <i data-lucide="arrow-up-right" class="w-4 h-4 text-royal-600"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>

            <div class="max-w-4xl mx-auto">
                @include('visa._form', ['selectedService' => $visaService, 'allServices' => $allServices])
            </div>
        </div>
    </section>
</x-layouts.app>

