@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => (app()->getLocale() === 'id' ? 'Referensi Proyek' : 'Project References') . ' | ' . $siteSettings->company_name,
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[['label' => $locale === 'id' ? 'Referensi Proyek' : 'Project References']]" />

        <h1 class="text-3xl md:text-4xl font-bold text-navy">
            {{ $locale === 'id' ? 'Portofolio & Referensi Proyek' : 'Portfolio & Project References' }}
        </h1>
        <p class="mt-3 text-base text-grey-600 max-w-3xl">
            {{ $locale === 'id'
                ? 'Dokumentasi pekerjaan lapangan tim CMG di bidang fiber optik, konstruksi data center, ruang komando monitoring, ducting HVAC, dan instalasi industri.'
                : 'Field execution track record across fiber optic cabling, data center construction, command monitoring rooms, industrial HVAC ducting, and facility engineering.' }}
        </p>

        <div class="mt-8 flex flex-wrap gap-2.5">
            <a href="{{ route('projects.index') }}" class="rounded-full px-5 py-2 text-xs md:text-sm font-semibold transition {{ $activeCategorySlug === '' ? 'bg-navy text-white shadow' : 'bg-white border border-slate-200 text-grey-700 hover:border-navy' }}">
                {{ $locale === 'id' ? 'Semua Proyek' : 'All Projects' }}
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('projects.index', ['category' => $cat->slug]) }}" class="rounded-full px-5 py-2 text-xs md:text-sm font-semibold transition {{ $activeCategorySlug === $cat->slug ? 'bg-navy text-white shadow' : 'bg-white border border-slate-200 text-grey-700 hover:border-navy' }}">
                    {{ $cat->translated('name') }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $idx => $project)
                    <x-ui.card-project :project="$project" :delay="($idx % 3) * 60" />
                @endforeach
            </div>
            <div class="mt-10">{{ $projects->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <p class="text-grey-600">{{ $locale === 'id' ? 'Belum ada referensi proyek pada kategori ini.' : 'No project references in this category yet.' }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
