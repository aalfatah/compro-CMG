@php
    $locale = app()->getLocale();
@endphp

<section id="solutions" class="py-16 md:py-24 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.section-header
            :eyebrow="$section->translated('eyebrow')"
            :title="$section->translated('title')"
            :subtitle="$section->translated('subtitle')"
            :action-label="$locale === 'id' ? 'Lihat Semua Solusi' : 'All Solutions Catalog'"
            action-url="/solutions"
        />

        {{-- 5 Solution Categories Overview Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-12" data-aos="fade-up">
            @foreach($solutionCategories as $cat)
                <a
                    href="{{ route('solutions.index', ['category' => $cat->slug]) }}"
                    class="group rounded-2xl border border-slate-200 bg-slate-50 hover:bg-navy hover:border-navy p-5 transition-all duration-200 flex flex-col justify-between"
                >
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-white border border-slate-200 group-hover:bg-gold group-hover:border-gold text-navy shadow-sm flex items-center justify-center mb-4 transition">
                            <x-ui.icon :name="$cat->icon_class ?: 'bulb'" class="w-5 h-5" />
                        </div>
                        <h3 class="text-base font-bold text-navy group-hover:text-white transition">
                            {{ $cat->translated('name') }}
                        </h3>
                        <p class="mt-2 text-xs text-grey-600 group-hover:text-slate-300 leading-relaxed transition">
                            {{ $cat->translated('short_description') }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200/80 group-hover:border-white/15 flex items-center justify-between text-xs font-semibold text-navy group-hover:text-gold transition">
                        <span>{{ $cat->solutions->count() }} {{ $locale === 'id' ? 'Solusi' : 'Solutions' }}</span>
                        <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Featured Solution Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredSolutions as $idx => $solution)
                <x-ui.card-solution :solution="$solution" :delay="($idx % 3) * 80" />
            @endforeach
        </div>

        {{-- Smart Factory 5-Step Lifecycle Strip --}}
        @if($smartFactorySteps->count() > 0)
            <div class="mt-14 rounded-2xl bg-slate-50 border border-slate-200 p-6 md:p-8" data-aos="fade-up">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-500">
                            {{ $locale === 'id' ? 'Metodologi Implementasi' : 'Implementation Lifecycle' }}
                        </span>
                        <h3 class="text-xl font-bold text-navy mt-1">
                            {{ $locale === 'id' ? 'Bagaimana Kami Membangun Smart Factory & System Integration' : 'How We Deliver Smart Factory & System Integration' }}
                        </h3>
                    </div>
                    <a href="{{ route('solutions.show', 'smart-factory-solution') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-navy hover:text-primary hover:underline">
                        <span>{{ $locale === 'id' ? 'Pelajari Arsitektur' : 'Explore Architecture' }}</span>
                        <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach($smartFactorySteps as $step)
                        <div class="rounded-xl bg-white border border-slate-200 p-4 relative">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gold text-navy font-bold text-sm mb-3">
                                {{ $step->step_number ?? $loop->iteration }}
                            </span>
                            <h4 class="text-sm font-bold text-navy">{{ $step->translated('title') }}</h4>
                            <p class="text-xs text-grey-600 mt-1.5 leading-relaxed">{{ $step->translated('description') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
