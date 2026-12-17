@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => $project->translated('title') . ' | ' . $siteSettings->company_name,
    'metaDescription' => $project->translated('summary'),
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.breadcrumb :items="[
            ['label' => $locale === 'id' ? 'Referensi Proyek' : 'Project References', 'url' => route('projects.index')],
            ['label' => $project->translated('title')],
        ]" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7">
                @if($project->category)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-navy text-gold text-xs font-bold px-3.5 py-1 mb-4">
                        {{ $project->category->translated('name') }}
                    </span>
                @endif
                <h1 class="text-3xl md:text-4xl font-bold text-navy">{{ $project->translated('title') }}</h1>
                <p class="mt-4 text-base text-grey-600 leading-relaxed">{{ $project->translated('summary') }}</p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 rounded-2xl bg-white border border-slate-200 p-5">
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-grey-500 font-bold">{{ $locale === 'id' ? 'Klien / Sektor' : 'Client / Sector' }}</span>
                        <div class="text-sm font-bold text-navy mt-1">{{ $project->client_name ?: 'Enterprise Client' }}</div>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-grey-500 font-bold">{{ $locale === 'id' ? 'Lokasi' : 'Location' }}</span>
                        <div class="text-sm font-bold text-navy mt-1">{{ $project->location ?: 'Indonesia' }}</div>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-grey-500 font-bold">{{ $locale === 'id' ? 'Tahun' : 'Year' }}</span>
                        <div class="text-sm font-bold text-navy mt-1">{{ $project->project_year ?: '2025' }}</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                @if($project->cover_image_path)
                    <img
                        src="{{ asset($project->cover_image_path) }}"
                        alt="{{ $project->translated('title') }}"
                        class="w-full aspect-[4/3] object-cover rounded-2xl border border-slate-200 shadow-md cursor-zoom-in"
                        data-lightbox-src="{{ asset($project->cover_image_path) }}"
                        data-lightbox-title="{{ $project->translated('title') }}"
                    >
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4 space-y-12">
        @if($project->translated('description'))
            <div class="text-block max-w-4xl text-grey-700 leading-relaxed space-y-4">
                {!! $project->translated('description') !!}
            </div>
        @endif

        @php $gallery = $project->gallery_images_json ?? []; @endphp
        @if(count($gallery) > 0)
            <div>
                <h2 class="text-xl font-bold text-navy mb-5">{{ $locale === 'id' ? 'Galeri Dokumentasi Proyek' : 'Project Documentation Gallery' }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($gallery as $img)
                        <button
                            type="button"
                            data-lightbox-src="{{ asset($img) }}"
                            data-lightbox-title="{{ $project->translated('title') }}"
                            class="group rounded-xl overflow-hidden border border-slate-200 aspect-[4/3] bg-slate-100 relative"
                        >
                            <img src="{{ asset($img) }}" alt="{{ $project->translated('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                            <span class="absolute inset-0 bg-navy/0 group-hover:bg-navy/30 transition flex items-center justify-center">
                                <x-ui.icon name="arrows-maximize" class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition" />
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        @if($relatedProjects->count() > 0)
            <div class="pt-8 border-t border-slate-200">
                <h2 class="text-xl font-bold text-navy mb-6">{{ $locale === 'id' ? 'Proyek Lainnya' : 'Other Project References' }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedProjects as $rel)
                        <x-ui.card-project :project="$rel" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
