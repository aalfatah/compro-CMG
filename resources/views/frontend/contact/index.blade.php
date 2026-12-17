@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => (app()->getLocale() === 'id' ? 'Kontak Kami' : 'Contact Us') . ' | ' . $siteSettings->company_name,
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[['label' => $locale === 'id' ? 'Kontak Kami' : 'Contact Us']]" />
        <h1 class="text-3xl md:text-4xl font-bold text-navy">
            {{ $locale === 'id' ? 'Hubungi Kami' : 'Contact Us' }}
        </h1>
        <p class="mt-3 text-base text-grey-600 max-w-2xl">
            {{ $locale === 'id'
                ? 'Tim konsultan dan engineer PT Citra Media Group siap mendampingi kebutuhan Smart Factory, Smart Building, IT Infrastructure, Security System, dan MEP.'
                : 'PT Citra Media Group engineering consultants are ready to assist with Smart Factory, Smart Building, IT Infrastructure, Security Systems, and Industrial MEP.' }}
        </p>
    </div>
</section>

@include('frontend.contact.section', ['hideHeader' => true])
@endsection
