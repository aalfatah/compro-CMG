@php
    $locale = app()->getLocale();
@endphp

<section id="vision-mission" class="py-16 md:py-24 bg-slate-50 border-y border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.section-header
            :eyebrow="$section->translated('eyebrow')"
            :title="$section->translated('title')"
            :subtitle="$section->translated('subtitle')"
            align="center"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- Vision & Mission Cards --}}
            <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-6" data-aos="fade-up">
                <div class="rounded-2xl bg-navy text-white p-7 flex flex-col justify-between shadow-lg">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/15 text-gold flex items-center justify-center mb-5">
                            <x-ui.icon name="eye" class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">
                            {{ $locale === 'id' ? 'Visi Kami' : 'Our Vision' }}
                        </h3>
                        <p class="text-sm text-slate-200 leading-relaxed">
                            {{ $companyProfile->translated('vision') }}
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-white/10 text-xs font-semibold text-gold uppercase tracking-wider">
                        {{ $companyProfile->legal_name }}
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 p-7 flex flex-col justify-between shadow-sm">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center mb-5">
                            <x-ui.icon name="target-arrow" class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold text-navy mb-3">
                            {{ $locale === 'id' ? 'Misi Kami' : 'Our Mission' }}
                        </h3>
                        <p class="text-sm text-grey-600 leading-relaxed">
                            {{ $companyProfile->translated('mission') }}
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        {{ $locale === 'id' ? 'Kami Terus Bergerak Maju' : 'We Keep Moving Forward' }}
                    </div>
                </div>

                @if($companyProfile->vision_image_path)
                    <div class="md:col-span-2 rounded-2xl bg-white border border-slate-200 p-6 flex items-center justify-center">
                        <img
                            src="{{ asset($companyProfile->vision_image_path) }}"
                            alt="Smart Solutions"
                            class="max-h-56 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>
                @endif
            </div>

            {{-- 4 Core Values using preserved .border-grid pattern --}}
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-7 flex flex-col justify-between" data-aos="fade-left" data-aos-delay="100">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center">
                            <x-ui.icon name="diamond" class="w-5 h-5" />
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-navy">{{ $locale === 'id' ? 'Nilai-Nilai Perusahaan' : 'Our Core Values' }}</h3>
                            <p class="text-xs text-grey-500">{{ $locale === 'id' ? 'Prinsip kerja utama tim CMG' : 'Guiding principles of CMG engineering' }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($coreValues as $idx => $val)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start gap-3.5">
                                <span class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-navy flex items-center justify-center flex-none">
                                    <x-ui.icon :name="$val->icon_class ?: 'check'" class="w-4 h-4" />
                                </span>
                                <div>
                                    <h4 class="text-sm font-bold text-navy">{{ $val->translated('title') }}</h4>
                                    @if($val->translated('description'))
                                        <p class="text-xs text-grey-600 mt-1 leading-relaxed">{{ $val->translated('description') }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
