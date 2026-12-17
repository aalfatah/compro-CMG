@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => (app()->getLocale() === 'id' ? 'Tentang Perusahaan' : 'About Us') . ' | ' . $siteSettings->company_name,
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[['label' => $locale === 'id' ? 'Tentang Kami' : 'About Us']]" />
        <span class="text-xs font-bold uppercase tracking-widest text-primary">{{ $companyProfile->legal_name }}</span>
        <h1 class="text-3xl md:text-4xl font-bold text-navy mt-1">{{ $companyProfile->translated('headline') }}</h1>
        <p class="mt-4 text-base text-grey-600 max-w-3xl leading-relaxed">{{ $companyProfile->translated('overview') }}</p>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4 space-y-14">
        {{-- Business Domains --}}
        <div>
            <h2 class="text-2xl font-bold text-navy mb-6">{{ $locale === 'id' ? '5 Pilar Domain Bisnis' : '5 Core Business Domains' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($businessDomains as $domain)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-6 flex items-start gap-4">
                        <span class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-navy flex items-center justify-center flex-none">
                            <x-ui.icon :name="$domain->icon_class ?: 'cpu'" class="w-6 h-6" />
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-navy">{{ $domain->translated('title') }}</h3>
                            <p class="text-xs md:text-sm text-grey-600 mt-1.5 leading-relaxed">{{ $domain->translated('description') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Vision, Mission & Values --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-2xl bg-navy text-white p-7">
                <h2 class="text-xl font-bold text-gold mb-3">{{ $locale === 'id' ? 'Visi' : 'Vision' }}</h2>
                <p class="text-sm md:text-base text-slate-200 leading-relaxed">{{ $companyProfile->translated('vision') }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-7">
                <h2 class="text-xl font-bold text-navy mb-3">{{ $locale === 'id' ? 'Misi' : 'Mission' }}</h2>
                <p class="text-sm md:text-base text-grey-700 leading-relaxed">{{ $companyProfile->translated('mission') }}</p>
            </div>
        </div>

        {{-- Governance / Board --}}
        <div>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-navy">{{ $locale === 'id' ? 'Struktur Pengurus Perseroan' : 'Corporate Governance' }}</h2>
                <a href="{{ route('legality') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy hover:text-primary hover:underline">
                    <span>{{ $locale === 'id' ? 'Lihat Legalitas Lengkap' : 'Full Legality Details' }}</span>
                    <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($boardMembers as $member)
                    <div class="rounded-2xl border border-slate-200 p-6 flex items-start gap-4">
                        <span class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center flex-none">
                            <x-ui.icon name="user" class="w-6 h-6" />
                        </span>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $member->translated('authority_or_role') }}</span>
                            <h3 class="text-lg font-bold text-navy">{{ $member->translated('title') }}</h3>
                            <p class="text-sm text-grey-600 mt-1">{{ $member->translated('description') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
