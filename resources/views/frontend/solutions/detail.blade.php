@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => $solution->translated('title') . ' | ' . $siteSettings->company_name,
    'metaDescription' => $solution->translated('summary'),
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[
            ['label' => $locale === 'id' ? 'Solusi & Layanan' : 'Solutions & Services', 'url' => route('solutions.index')],
            ['label' => $solution->translated('title')],
        ]" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                @if($solution->category)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-navy text-gold text-xs font-bold px-3.5 py-1 mb-4">
                        <x-ui.icon :name="$solution->category->icon_class ?: 'cpu'" class="w-3.5 h-3.5" />
                        <span>{{ $solution->category->translated('name') }}</span>
                    </span>
                @endif
                <h1 class="text-3xl md:text-4xl font-bold text-navy leading-tight">
                    {{ $solution->translated('title') }}
                </h1>
                @if($solution->translated('subtitle'))
                    <p class="mt-2 text-base font-semibold text-slate-600">{{ $solution->translated('subtitle') }}</p>
                @endif
                <p class="mt-4 text-base text-grey-600 leading-relaxed">
                    {{ $solution->translated('summary') }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('contact.index', ['subject' => $solution->translated('title')]) }}" class="inline-flex items-center gap-2 rounded-full bg-navy text-white hover:bg-navy-light font-semibold px-6 py-3 text-sm transition">
                        <span>{{ $locale === 'id' ? 'Konsultasikan Solusi Ini' : 'Request Technical Proposal' }}</span>
                        <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                @php $heroGraphic = $solution->banner_path ?: $solution->thumbnail_path; @endphp
                @if($heroGraphic)
                    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                        <img
                            src="{{ asset($heroGraphic) }}"
                            alt="{{ $solution->translated('title') }}"
                            class="w-full max-h-72 object-contain mx-auto cursor-zoom-in"
                            data-lightbox-src="{{ asset($heroGraphic) }}"
                            data-lightbox-title="{{ $solution->translated('title') }}"
                        >
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4 space-y-12">
        @if($solution->translated('content'))
            <div class="text-block max-w-4xl text-grey-700 leading-relaxed space-y-4">
                {!! $solution->translated('content') !!}
            </div>
        @endif

        @if($methodologySteps->count() > 0)
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 md:p-8">
                <h2 class="text-xl font-bold text-navy mb-5">{{ $locale === 'id' ? 'Tahapan Implementasi (5 Langkah)' : '5-Step Implementation Methodology' }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach($methodologySteps as $step)
                        <div class="rounded-xl bg-white border border-slate-200 p-4">
                            <span class="inline-flex w-8 h-8 rounded-full bg-gold text-navy font-bold text-sm items-center justify-center mb-2">
                                {{ $step->step_number ?? $loop->iteration }}
                            </span>
                            <h3 class="text-sm font-bold text-navy">{{ $step->translated('title') }}</h3>
                            <p class="text-xs text-grey-600 mt-1">{{ $step->translated('description') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($solution->items->count() > 0)
            <div>
                <h2 class="text-2xl font-bold text-navy mb-6">
                    {{ $locale === 'id' ? 'Modul, Spesifikasi & Sistem Terkait' : 'Modules, Systems & Technical Capabilities' }}
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($solution->items as $item)
                        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col justify-between p-6 shadow-sm">
                            <div>
                                <div class="flex items-start justify-between gap-4 mb-4">
                                    <div>
                                        @if($item->translated('group_label'))
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $item->translated('group_label') }}</span>
                                        @endif
                                        <h3 class="text-lg font-bold text-navy mt-0.5">{{ $item->translated('title') }}</h3>
                                    </div>
                                    <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center flex-none">
                                        <x-ui.icon :name="$item->icon_class ?: 'check'" class="w-5 h-5" />
                                    </span>
                                </div>

                                @if($item->translated('description'))
                                    <p class="text-sm text-grey-600 leading-relaxed mb-4">{{ $item->translated('description') }}</p>
                                @endif

                                @php $bullets = $item->translatedBullets(); @endphp
                                @if(count($bullets) > 0)
                                    <ul class="space-y-2 mb-4">
                                        @foreach($bullets as $bullet)
                                            <li class="flex items-start gap-2 text-xs md:text-sm text-grey-700">
                                                <x-ui.icon name="circle-check-filled" class="w-4 h-4 text-navy mt-0.5 shrink-0" />
                                                <span>{{ $bullet }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            @if($item->image_path)
                                <div class="mt-4 pt-4 border-t border-slate-100">
                                    <img
                                        src="{{ asset($item->image_path) }}"
                                        alt="{{ $item->translated('title') }}"
                                        class="w-full max-h-52 object-contain rounded-lg bg-slate-50 p-2 cursor-zoom-in"
                                        data-lightbox-src="{{ asset($item->image_path) }}"
                                        data-lightbox-title="{{ $item->translated('title') }}"
                                        loading="lazy"
                                    >
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($partners->count() > 0)
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 md:p-8">
                <h2 class="text-lg font-bold text-navy mb-4">
                    {{ $locale === 'id' ? 'Principal & Mitra Teknologi Pendukung' : 'Supporting Technology Principals & Partners' }}
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
                    @foreach($partners as $partner)
                        <div class="bg-white rounded-xl border border-slate-200 p-3 flex items-center justify-center h-20">
                            @if($partner->logo_path)
                                <img src="{{ asset($partner->logo_path) }}" alt="{{ $partner->name }}" class="max-h-12 w-auto object-contain" loading="lazy">
                            @else
                                <span class="text-xs font-bold text-navy">{{ $partner->name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($relatedSolutions->count() > 0)
            <div class="pt-6 border-t border-slate-200">
                <h2 class="text-xl font-bold text-navy mb-6">{{ $locale === 'id' ? 'Solusi Terkait Lainnya' : 'Related Solutions' }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedSolutions as $rel)
                        <x-ui.card-solution :solution="$rel" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
