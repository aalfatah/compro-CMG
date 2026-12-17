@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => (app()->getLocale() === 'id' ? 'Hasil Pencarian' : 'Search Results') . ' | ' . $siteSettings->company_name,
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[['label' => $locale === 'id' ? 'Pencarian' : 'Search']]" />
        <h1 class="text-2xl md:text-3xl font-bold text-navy">
            {{ $locale === 'id' ? 'Hasil Pencarian' : 'Search Results' }}
            @if($query !== '')
                : <span class="text-primary">"{{ $query }}"</span>
            @endif
        </h1>

        <form action="{{ route('search') }}" method="GET" class="mt-6 max-w-xl flex gap-2">
            <input name="q" type="text" value="{{ $query }}" placeholder="{{ $locale === 'id' ? 'Masukkan kata kunci...' : 'Enter keyword...' }}" class="w-full rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm">
            <button type="submit" class="rounded-full bg-navy text-white px-6 py-2.5 text-sm font-semibold hover:bg-primary transition">{{ $locale === 'id' ? 'Cari' : 'Search' }}</button>
        </form>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4 space-y-12">
        @if($solutions->count() === 0 && $projects->count() === 0 && $legalities->count() === 0)
            <div class="rounded-2xl border border-dashed border-slate-300 p-12 text-center text-grey-600">
                {{ $locale === 'id' ? 'Tidak ada data yang cocok dengan pencarian Anda.' : 'No matching records found for your query.' }}
            </div>
        @endif

        @if($solutions->count() > 0)
            <div>
                <h2 class="text-xl font-bold text-navy mb-5">{{ $locale === 'id' ? 'Solusi & Layanan' : 'Solutions & Services' }} ({{ $solutions->count() }})</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($solutions as $solution)
                        <x-ui.card-solution :solution="$solution" />
                    @endforeach
                </div>
            </div>
        @endif

        @if($projects->count() > 0)
            <div>
                <h2 class="text-xl font-bold text-navy mb-5">{{ $locale === 'id' ? 'Referensi Proyek' : 'Project References' }} ({{ $projects->count() }})</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($projects as $project)
                        <x-ui.card-project :project="$project" />
                    @endforeach
                </div>
            </div>
        @endif

        @if($legalities->count() > 0)
            <div>
                <h2 class="text-xl font-bold text-navy mb-4">{{ $locale === 'id' ? 'Legalitas & Kode KBLI' : 'Legality & KBLI' }} ({{ $legalities->count() }})</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($legalities as $leg)
                        <a href="{{ route('legality') }}" class="rounded-xl border border-slate-200 p-4 hover:border-primary transition">
                            <span class="text-xs font-mono font-bold text-primary">{{ $leg->code_or_number }}</span>
                            <h3 class="text-sm font-bold text-navy mt-1">{{ $leg->translated('title') }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
