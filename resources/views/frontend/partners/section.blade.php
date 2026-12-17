@php
    $locale = app()->getLocale();
    $mainPartnersCustomers = $partners->whereIn('type', ['partner', 'customer'])->values();
    $techBrands = $partners->where('type', 'technology_brand')->values();
@endphp

<section id="partners" class="py-16 md:py-24 bg-white border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.section-header
            :eyebrow="$section->translated('eyebrow')"
            :title="$section->translated('title')"
            :subtitle="$section->translated('subtitle')"
            align="center"
        />

        @if($mainPartnersCustomers->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mb-10" data-aos="fade-up">
                @foreach($mainPartnersCustomers as $partner)
                    <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-primary/40 hover:shadow-md p-5 flex flex-col items-center justify-center h-28 transition">
                        @if($partner->logo_path)
                            <img
                                src="{{ asset($partner->logo_path) }}"
                                alt="{{ $partner->name }}"
                                title="{{ $partner->name }}"
                                class="max-h-14 w-auto object-contain grayscale-[20%] group-hover:grayscale-0 transition"
                                loading="lazy"
                            >
                        @else
                            <span class="text-sm font-bold text-navy">{{ $partner->name }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if($techBrands->count() > 0)
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 md:p-8" data-aos="fade-up" data-aos-delay="80">
                <p class="text-xs font-bold uppercase tracking-widest text-center text-grey-500 mb-6">
                    {{ $locale === 'id' ? 'Ekosistem Principal & Teknologi Terintegrasi' : 'Integrated Technology Ecosystem & Principals' }}
                </p>
                <div class="grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-8 gap-3">
                    @foreach($techBrands as $brand)
                        <div class="rounded-xl bg-white border border-slate-200 p-3 flex items-center justify-center h-16 hover:border-gold transition">
                            @if($brand->logo_path)
                                <img src="{{ asset($brand->logo_path) }}" alt="{{ $brand->name }}" title="{{ $brand->name }}" class="max-h-9 w-auto object-contain" loading="lazy">
                            @else
                                <span class="text-xs font-semibold text-navy">{{ $brand->name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
