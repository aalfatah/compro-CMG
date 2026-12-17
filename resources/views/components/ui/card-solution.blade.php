@props(['solution', 'delay' => 0])

@php
    $locale = app()->getLocale();
    $thumb = $solution->thumbnail_path ? asset($solution->thumbnail_path) : asset('assets/frontend/images/brand/cmg-og.jpg');
@endphp

<article
    class="group bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between cmg-card-hover"
    data-aos="fade-up"
    data-aos-delay="{{ $delay }}"
>
    <div>
        <div class="relative aspect-[16/9] bg-slate-50 overflow-hidden border-b border-slate-100">
            <img
                src="{{ $thumb }}"
                alt="{{ $solution->translated('title') }}"
                class="w-full h-full object-contain p-3 group-hover:scale-105 transition-transform duration-300"
                loading="lazy"
            >
            @if($solution->category)
                <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-navy/90 text-white text-[11px] font-semibold px-3 py-1 backdrop-blur-sm">
                    <x-ui.icon :name="$solution->category->icon_class ?: 'cpu'" class="w-3.5 h-3.5 text-gold" />
                    <span>{{ $solution->category->translated('name') }}</span>
                </span>
            @endif
        </div>

        <div class="p-6">
            <h3 class="text-lg font-bold text-navy group-hover:text-primary transition-colors line-clamp-2">
                <a href="{{ route('solutions.show', $solution->slug) }}">{{ $solution->translated('title') }}</a>
            </h3>
            @if($solution->translated('subtitle'))
                <p class="mt-1 text-xs font-semibold text-slate-500">{{ $solution->translated('subtitle') }}</p>
            @endif
            <p class="mt-3 text-sm text-grey-600 leading-relaxed line-clamp-3">
                {{ $solution->translated('summary') }}
            </p>
        </div>
    </div>

    <div class="px-6 pb-6 pt-3 flex items-center justify-between border-t border-slate-100/80">
        <a
            href="{{ route('solutions.show', $solution->slug) }}"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy hover:text-primary transition"
        >
            <span>{{ $locale === 'id' ? 'Detail Solusi' : 'View Solution' }}</span>
            <x-ui.icon name="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
        </a>
        @if($solution->items_count ?? $solution->items?->count())
            <span class="text-xs text-grey-500 font-medium">
                {{ $solution->items_count ?? $solution->items->count() }} {{ $locale === 'id' ? 'modul' : 'modules' }}
            </span>
        @endif
    </div>
</article>
