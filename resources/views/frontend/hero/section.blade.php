@php
    $locale = app()->getLocale();
    $primarySlide = $heroSlides->first();
    $bgImg = $primarySlide?->background_image_path
        ? asset($primarySlide->background_image_path)
        : asset('assets/frontend/images/brand/hero-network.jpg');
@endphp

<section id="hero" class="relative min-h-[600px] lg:min-h-[680px] flex items-center bg-navy text-white overflow-hidden pt-28 pb-16 md:pt-36 md:pb-24">
    <div class="absolute inset-0 z-0">
        <img
            id="hero-active-bg"
            src="{{ $bgImg }}"
            alt="{{ $primarySlide?->translated('title') ?? $siteSettings->company_name }}"
            class="w-full h-full object-cover object-center transition-opacity duration-500"
        >
        <div class="absolute inset-0 cmg-hero-overlay"></div>
    </div>

    <div class="relative z-10 w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-8" data-aos="fade-up">
                @if($primarySlide?->translated('badge'))
                    <span id="hero-badge" class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-gold/40 text-gold px-4 py-1.5 text-xs font-bold tracking-wider uppercase backdrop-blur-sm mb-6">
                        <span class="w-2 h-2 rounded-full bg-gold"></span>
                        {{ $primarySlide->translated('badge') }}
                    </span>
                @endif

                <h1 id="hero-title" class="text-3xl sm:text-4xl lg:text-5xl xl:text-[54px] font-bold leading-tight tracking-tight text-white">
                    {{ $primarySlide?->translated('title') ?? $section->translated('title') }}
                </h1>

                <p id="hero-subtitle" class="mt-5 text-base md:text-lg text-slate-200 leading-relaxed max-w-2xl">
                    {{ $primarySlide?->translated('subtitle') ?? $section->translated('subtitle') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @if($primarySlide?->translated('cta_label'))
                        <a
                            id="hero-cta-primary"
                            href="{{ url($primarySlide->cta_url ?: '/solutions') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-gold text-navy hover:bg-white font-bold px-7 py-3.5 text-sm shadow-lg transition-all duration-200"
                        >
                            <span>{{ $primarySlide->translated('cta_label') }}</span>
                            <x-ui.icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    @endif

                    @if($primarySlide?->translated('secondary_cta_label'))
                        <a
                            id="hero-cta-secondary"
                            href="{{ url($primarySlide->secondary_cta_url ?: '/contact') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-white/40 text-white hover:border-gold hover:text-gold font-semibold px-7 py-3.5 text-sm backdrop-blur-sm transition-all duration-200"
                        >
                            <span>{{ $primarySlide->translated('secondary_cta_label') }}</span>
                        </a>
                    @endif
                </div>

                @if($heroSlides->count() > 1)
                    <div class="mt-10 flex items-center gap-3" role="tablist" aria-label="Hero Slides">
                        @foreach($heroSlides as $idx => $slide)
                            <button
                                type="button"
                                class="hero-slide-dot h-2.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-10 bg-gold' : 'w-3 bg-white/40 hover:bg-white/70' }}"
                                data-slide-index="{{ $idx }}"
                                data-badge="{{ $slide->translated('badge') }}"
                                data-title="{{ $slide->translated('title') }}"
                                data-subtitle="{{ $slide->translated('subtitle') }}"
                                data-cta-label="{{ $slide->translated('cta_label') }}"
                                data-cta-url="{{ url($slide->cta_url ?: '/solutions') }}"
                                data-sec-label="{{ $slide->translated('secondary_cta_label') }}"
                                data-sec-url="{{ url($slide->secondary_cta_url ?: '/contact') }}"
                                data-bg="{{ asset($slide->background_image_path ?: 'assets/frontend/images/brand/hero-network.jpg') }}"
                                aria-label="Slide {{ $idx + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Highlight Summary Card --}}
            <div class="lg:col-span-4" data-aos="fade-left" data-aos-delay="100">
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-6 space-y-5 shadow-2xl">
                    <div class="flex items-center justify-between border-b border-white/15 pb-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-widest text-gold font-bold">
                                {{ $locale === 'id' ? 'Entitas Resmi' : 'Corporate Identity' }}
                            </p>
                            <p class="text-sm font-bold text-white mt-0.5">{{ $companyProfile->legal_name }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-gold/20 text-gold text-xs font-bold">
                            Est. {{ $companyProfile->established_year ?: '2025' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-navy/60 border border-white/10 p-3.5">
                            <div class="text-2xl font-bold text-gold">{{ $businessDomains->count() }}</div>
                            <div class="text-xs text-slate-300 mt-0.5">{{ $locale === 'id' ? 'Domain Bisnis' : 'Business Domains' }}</div>
                        </div>
                        <div class="rounded-xl bg-navy/60 border border-white/10 p-3.5">
                            <div class="text-2xl font-bold text-gold">{{ $solutionCategories->count() }}</div>
                            <div class="text-xs text-slate-300 mt-0.5">{{ $locale === 'id' ? 'Kategori Solusi' : 'Solution Pillars' }}</div>
                        </div>
                        <div class="rounded-xl bg-navy/60 border border-white/10 p-3.5">
                            <div class="text-2xl font-bold text-gold">{{ $kblis->count() }}</div>
                            <div class="text-xs text-slate-300 mt-0.5">{{ $locale === 'id' ? 'Klasifikasi KBLI' : 'KBLI 2020 Scopes' }}</div>
                        </div>
                        <div class="rounded-xl bg-navy/60 border border-white/10 p-3.5">
                            <div class="text-2xl font-bold text-gold">{{ $partners->count() }}+</div>
                            <div class="text-xs text-slate-300 mt-0.5">{{ $locale === 'id' ? 'Mitra & Principal' : 'Tech Partners' }}</div>
                        </div>
                    </div>

                    <a href="{{ route('legality') }}" class="flex items-center justify-between text-xs font-semibold text-slate-200 hover:text-gold transition pt-1">
                        <span>{{ $locale === 'id' ? 'Lihat Legalitas & KBLI Resmi' : 'View Verified Legality & KBLI' }}</span>
                        <x-ui.icon name="arrow-up-right" class="w-4 h-4" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($heroSlides->count() > 1)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dots = document.querySelectorAll('.hero-slide-dot');
    if (!dots.length) return;
    const badgeEl = document.getElementById('hero-badge');
    const titleEl = document.getElementById('hero-title');
    const subEl = document.getElementById('hero-subtitle');
    const bgEl = document.getElementById('hero-active-bg');
    const cta1 = document.getElementById('hero-cta-primary');
    const cta2 = document.getElementById('hero-cta-secondary');
    let current = 0;

    function activateSlide(index) {
        const dot = dots[index];
        if (!dot) return;
        current = index;
        dots.forEach((d, i) => {
            d.classList.toggle('w-10', i === index);
            d.classList.toggle('bg-gold', i === index);
            d.classList.toggle('w-3', i !== index);
            d.classList.toggle('bg-white/40', i !== index);
        });
        if (titleEl) titleEl.textContent = dot.dataset.title || '';
        if (subEl) subEl.textContent = dot.dataset.subtitle || '';
        if (bgEl && dot.dataset.bg) bgEl.src = dot.dataset.bg;
        if (cta1 && dot.dataset.ctaLabel) {
            cta1.querySelector('span').textContent = dot.dataset.ctaLabel;
            cta1.href = dot.dataset.ctaUrl;
        }
        if (cta2 && dot.dataset.secLabel) {
            cta2.querySelector('span').textContent = dot.dataset.secLabel;
            cta2.href = dot.dataset.secUrl;
        }
        if (badgeEl && dot.dataset.badge) {
            badgeEl.lastChild.textContent = ' ' + dot.dataset.badge;
        }
    }

    dots.forEach((dot, idx) => dot.addEventListener('click', () => activateSlide(idx)));
    setInterval(() => activateSlide((current + 1) % dots.length), 6500);
});
</script>
@endpush
@endif
