@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => (app()->getLocale() === 'id' ? 'Solusi & Layanan' : 'Solutions & Services') . ' | ' . $siteSettings->company_name,
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[['label' => $locale === 'id' ? 'Solusi & Layanan' : 'Solutions & Services']]" />

        <h1 class="text-3xl md:text-4xl font-bold text-navy">
            {{ $locale === 'id' ? 'Katalog Solusi & Layanan Rekayasa' : 'Solutions & Engineering Services Catalog' }}
        </h1>
        <p class="mt-3 text-base text-grey-600 max-w-3xl">
            {{ $locale === 'id'
                ? 'Solusi terintegrasi dari Smart Factory, Smart Building, IP Telephony & VoIP, Network Backbone, Data Center, Sistem Keamanan, hingga MEP & HVAC Industri.'
                : 'Integrated solutions covering Smart Factory, Smart Building, IP Telephony & VoIP, Network Backbone, Data Center, Security Systems, and Industrial MEP/HVAC.' }}
        </p>

        {{-- Category Filter Pills --}}
        <div class="mt-8 flex flex-wrap gap-2.5">
            <a
                href="{{ route('solutions.index') }}"
                class="rounded-full px-5 py-2 text-xs md:text-sm font-semibold transition {{ $activeCategorySlug === '' ? 'bg-navy text-white shadow' : 'bg-white border border-slate-200 text-grey-700 hover:border-navy' }}"
            >
                {{ $locale === 'id' ? 'Semua Kategori' : 'All Categories' }}
            </a>
            @foreach($categories as $cat)
                <a
                    href="{{ route('solutions.index', ['category' => $cat->slug]) }}"
                    class="rounded-full px-5 py-2 text-xs md:text-sm font-semibold transition inline-flex items-center gap-1.5 {{ $activeCategorySlug === $cat->slug ? 'bg-navy text-white shadow' : 'bg-white border border-slate-200 text-grey-700 hover:border-navy' }}"
                >
                    <x-ui.icon :name="$cat->icon_class ?: 'cpu'" class="w-4 h-4" />
                    <span>{{ $cat->translated('name') }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        @if($solutions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($solutions as $idx => $solution)
                    <x-ui.card-solution :solution="$solution" :delay="($idx % 3) * 60" />
                @endforeach
            </div>
            <div class="mt-10">
                {{ $solutions->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <p class="text-grey-600">{{ $locale === 'id' ? 'Belum ada solusi dalam kategori ini.' : 'No solutions found in this category yet.' }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
