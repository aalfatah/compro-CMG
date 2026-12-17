@props(['project', 'delay' => 0])

@php
    $locale = app()->getLocale();
    $cover = $project->cover_image_path ? asset($project->cover_image_path) : asset('assets/frontend/images/brand/cmg-og.jpg');
@endphp

<article
    class="group bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between cmg-card-hover"
    data-aos="fade-up"
    data-aos-delay="{{ $delay }}"
>
    <div>
        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
            <img
                src="{{ $cover }}"
                alt="{{ $project->translated('title') }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                loading="lazy"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-navy/70 via-transparent to-transparent opacity-80"></div>
            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2">
                @if($project->category)
                    <span class="rounded-full bg-white/95 text-navy text-[11px] font-bold px-3 py-1">
                        {{ $project->category->translated('name') }}
                    </span>
                @endif
                <button
                    type="button"
                    data-lightbox-src="{{ $cover }}"
                    data-lightbox-title="{{ $project->translated('title') }}"
                    class="w-8 h-8 rounded-full bg-navy/85 text-white hover:bg-gold hover:text-navy flex items-center justify-center transition"
                    aria-label="Preview Image"
                >
                    <x-ui.icon name="arrows-maximize" class="w-4 h-4" />
                </button>
            </div>
        </div>

        <div class="p-6">
            <div class="flex items-center gap-3 text-xs text-grey-500 mb-2">
                @if($project->project_year)
                    <span class="inline-flex items-center gap-1"><x-ui.icon name="calendar-event" class="w-3.5 h-3.5" /> {{ $project->project_year }}</span>
                @endif
                @if($project->location)
                    <span class="inline-flex items-center gap-1"><x-ui.icon name="map-pin" class="w-3.5 h-3.5" /> {{ $project->location }}</span>
                @endif
            </div>
            <h3 class="text-lg font-bold text-navy group-hover:text-primary transition-colors line-clamp-2">
                <a href="{{ route('projects.show', $project->slug) }}">{{ $project->translated('title') }}</a>
            </h3>
            <p class="mt-2.5 text-sm text-grey-600 leading-relaxed line-clamp-3">
                {{ $project->translated('summary') }}
            </p>
        </div>
    </div>

    <div class="px-6 pb-5 pt-3 border-t border-slate-100">
        <a
            href="{{ route('projects.show', $project->slug) }}"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy hover:text-primary transition"
        >
            <span>{{ $locale === 'id' ? 'Lihat Studi Kasus' : 'View Reference' }}</span>
            <x-ui.icon name="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
        </a>
    </div>
</article>
