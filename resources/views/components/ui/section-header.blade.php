@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'align' => 'left',
    'dark' => false,
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="flex flex-col {{ $align === 'center' ? 'items-center text-center mx-auto max-w-3xl' : 'md:flex-row md:items-end justify-between' }} gap-4 mb-10 md:mb-12" data-aos="fade-up">
    <div class="{{ $align === 'center' ? '' : 'max-w-2xl' }}">
        @if($eyebrow)
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest {{ $dark ? 'text-gold' : 'text-slate-600' }} mb-2">
                <span class="w-6 h-0.5 {{ $dark ? 'bg-gold' : 'bg-gold' }}"></span>
                {{ $eyebrow }}
            </span>
        @endif
        <h2 class="text-2xl md:text-3xl xl:text-4xl font-bold tracking-tight {{ $dark ? 'text-white' : 'text-navy' }}">
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="mt-3 text-sm md:text-base leading-relaxed {{ $dark ? 'text-slate-300' : 'text-grey-500' }}">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if($actionLabel && $actionUrl)
        <div class="flex-none">
            <a
                href="{{ url($actionUrl) }}"
                class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold transition-all duration-200 {{ $dark ? 'bg-gold text-navy hover:bg-white' : 'border border-navy/20 text-navy hover:bg-navy hover:text-white' }}"
            >
                <span>{{ $actionLabel }}</span>
                <x-ui.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    @endif
</div>
