@props(['items' => []])

<nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs md:text-sm text-grey-500 mb-6">
    <a href="{{ route('home') }}" class="hover:text-navy font-medium flex items-center gap-1.5 transition">
        <x-ui.icon name="home" class="w-4 h-4" />
        <span>{{ app()->getLocale() === 'id' ? 'Beranda' : 'Home' }}</span>
    </a>
    @foreach($items as $item)
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5 text-slate-400" />
        @if(!empty($item['url']))
            <a href="{{ url($item['url']) }}" class="hover:text-navy font-medium transition">{{ $item['label'] }}</a>
        @else
            <span class="text-navy font-semibold">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
