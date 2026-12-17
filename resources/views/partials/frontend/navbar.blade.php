@php
    $isSolid = $solidHeader ?? false;
    $logoDark = asset($siteSettings->logo_dark_path ?: 'assets/frontend/images/brand/cmg-logo-dark.png');
    $logoWhite = asset($siteSettings->logo_white_path ?: 'assets/frontend/images/brand/cmg-logo-white.png');
    $currentLogo = $isSolid ? $logoDark : $logoWhite;
    $currentLocale = $activeLocale ?? app()->getLocale();
@endphp

<header
    data-logo-dark="{{ $logoDark }}"
    data-logo-white="{{ $logoWhite }}"
    class="{{ $isSolid ? 'header-solid bg-white text-grey-900 border-b border-slate-200 sticky top-0' : 'header-transparent bg-transparent text-white absolute top-0 left-0 right-0' }} transition-all duration-300 ease-in-out z-50"
>
    <div class="header-wrapper w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4 flex items-center justify-between py-5">
        <a href="{{ route('home') }}" title="{{ $siteSettings->company_name }}" aria-label="{{ $siteSettings->company_name }}" class="flex-none flex items-center gap-3">
            <img
                class="logo w-[144px] md:w-[173px] h-11 md:h-12 object-contain"
                src="{{ $currentLogo }}"
                alt="{{ $siteSettings->company_name }}"
                draggable="false"
                decoding="async"
            >
        </a>

        <div class="flex flex-col lg:items-end">
            {{-- Top utility bar (desktop) --}}
            <ul class="top-bar hidden lg:flex items-center justify-end gap-x-5 mb-2 transition-all duration-200 ease-in-out">
                @if(!empty($siteSettings->sister_company_url))
                    <li>
                        <a href="{{ $siteSettings->sister_company_url }}" target="_blank" rel="noopener noreferrer" class="text-xs opacity-85 hover:opacity-100 hover:underline flex items-center gap-1.5">
                            <x-ui.icon name="building-estate" class="w-3.5 h-3.5" />
                            <span>{{ $siteSettings->sister_company_name ?: 'Sister Company' }}</span>
                        </a>
                    </li>
                @endif
                <li class="flex items-center gap-1.5 text-xs">
                    <a
                        href="{{ route('locale.switch', 'id') }}"
                        onclick="window.switchLocale && window.switchLocale('id')"
                        class="flex items-center gap-1 px-2 py-1 rounded-full transition {{ $currentLocale === 'id' ? 'bg-gold text-navy font-bold' : 'opacity-80 hover:opacity-100' }}"
                        title="Bahasa Indonesia"
                    >
                        <img class="w-3.5 h-3.5 object-contain" src="{{ asset('assets/frontend/images/flags/id.svg') }}" alt="ID">
                        <span>ID</span>
                    </a>
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        onclick="window.switchLocale && window.switchLocale('en')"
                        class="flex items-center gap-1 px-2 py-1 rounded-full transition {{ $currentLocale === 'en' ? 'bg-gold text-navy font-bold' : 'opacity-80 hover:opacity-100' }}"
                        title="English"
                    >
                        <img class="w-3.5 h-3.5 object-contain" src="{{ asset('assets/frontend/images/flags/en.svg') }}" alt="EN">
                        <span>EN</span>
                    </a>
                </li>
                @if($siteSettings->translated('header_cta_label'))
                    <li>
                        <a
                            href="{{ url($siteSettings->header_cta_url ?: '/contact') }}"
                            class="btn-header-cta text-xs font-semibold rounded-full px-4 py-1.5 border border-solid {{ $isSolid ? 'border-navy/30 text-navy hover:bg-navy hover:text-white' : 'border-slate-200 text-white hover:border-gold hover:bg-gold hover:text-navy' }} transition-all duration-150"
                        >
                            {{ $siteSettings->translated('header_cta_label') }}
                        </a>
                    </li>
                @endif
            </ul>

            {{-- Primary navigation --}}
            <nav class="relative bg-transparent flex items-center gap-4" aria-label="Main Navigation">
                <ul class="hidden lg:flex flex-row items-center gap-6 font-semibold text-sm">
                    @foreach($headerMenus as $menu)
                        <li class="relative group h-10 flex items-center">
                            <a
                                href="{{ url($menu->url) }}"
                                target="{{ $menu->target }}"
                                class="hover:text-gold transition-colors duration-150 whitespace-nowrap"
                            >
                                {{ $menu->translated('label') }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <button id="search-button" type="button" aria-label="Search" class="cursor-pointer rounded-full flex items-center justify-center border-0 bg-transparent p-2 hover:text-gold transition">
                            <x-ui.icon name="search" class="w-5 h-5" />
                        </button>
                    </li>
                </ul>

                {{-- Mobile controls --}}
                <div class="mobile-menu-bar flex lg:hidden items-center gap-2 {{ $isSolid ? 'text-grey-900' : 'text-white' }}">
                    <button id="search-button-mobile" type="button" aria-label="Search" class="p-2 rounded-full">
                        <x-ui.icon name="search" class="w-5 h-5" />
                    </button>
                    <button id="mobile-menu-toggle" type="button" aria-label="Toggle Menu" aria-expanded="false" class="p-2 rounded-lg border border-current/20">
                        <x-ui.icon name="menu-2" class="w-5 h-5" />
                    </button>
                </div>
            </nav>
        </div>
    </div>

    {{-- Accessible Search Overlay --}}
    <div id="search-overlay" aria-hidden="true" class="fixed inset-0 w-screen h-screen transition-all duration-300 ease-in-out px-4 -z-50 opacity-0 pointer-events-none">
        <div id="search-backdrop" class="absolute inset-0 bg-navy/85 backdrop-blur-sm"></div>
        <div class="relative z-10 w-full max-w-3xl mx-auto mt-[120px]">
            <div class="flex justify-end mb-3">
                <button id="search-close" type="button" aria-label="Close Search" class="text-white/80 hover:text-white p-2 rounded-full bg-white/10">
                    <x-ui.icon name="x" class="w-5 h-5" />
                </button>
            </div>
            <form action="{{ route('search') }}" method="GET" class="h-14 bg-white rounded-full flex items-center justify-between px-6 pr-2 shadow-xl">
                <input
                    id="search-box"
                    name="q"
                    type="text"
                    value="{{ request('q') }}"
                    class="border-0 w-full text-slate-900 placeholder:text-slate-400 font-normal outline-none ring-0 bg-transparent"
                    placeholder="{{ $currentLocale === 'id' ? 'Cari solusi, layanan, proyek, atau kode KBLI...' : 'Search solutions, services, projects, or KBLI codes...' }}"
                >
                <button type="submit" aria-label="Submit Search" class="border-2 border-solid border-navy bg-navy text-white hover:bg-gold hover:text-navy hover:border-gold rounded-full w-11 h-11 flex items-center justify-center transition flex-none">
                    <x-ui.icon name="search" class="w-5 h-5" />
                </button>
            </form>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-menu-drawer" class="fixed inset-0 z-[100] bg-navy text-white transform translate-x-full pointer-events-none transition-transform duration-300 ease-in-out lg:hidden flex flex-col justify-between p-6 overflow-y-auto">
        <div>
            <div class="flex items-center justify-between pb-5 border-b border-white/15">
                <img src="{{ $logoWhite }}" alt="{{ $siteSettings->company_name }}" class="h-10 object-contain">
                <button id="mobile-menu-close" type="button" aria-label="Close Menu" class="p-2 rounded-full bg-white/10 text-white">
                    <x-ui.icon name="x" class="w-5 h-5" />
                </button>
            </div>
            <ul class="mt-6 flex flex-col gap-3">
                @foreach($headerMenus as $menu)
                    <li>
                        <a href="{{ url($menu->url) }}" target="{{ $menu->target }}" class="block py-3 px-4 rounded-xl text-base font-semibold hover:bg-white/10 hover:text-gold transition">
                            {{ $menu->translated('label') }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6 pt-5 border-t border-white/15 flex items-center gap-3">
                <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-2 px-3 py-2 rounded-full text-xs {{ $currentLocale === 'id' ? 'bg-gold text-navy font-bold' : 'bg-white/10 text-white' }}">
                    <img class="w-4 h-4" src="{{ asset('assets/frontend/images/flags/id.svg') }}" alt="ID"> Indonesia
                </a>
                <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-2 px-3 py-2 rounded-full text-xs {{ $currentLocale === 'en' ? 'bg-gold text-navy font-bold' : 'bg-white/10 text-white' }}">
                    <img class="w-4 h-4" src="{{ asset('assets/frontend/images/flags/en.svg') }}" alt="EN"> English
                </a>
            </div>
        </div>
        @if($siteSettings->translated('header_cta_label'))
            <a href="{{ url($siteSettings->header_cta_url ?: '/contact') }}" class="mt-6 w-full text-center rounded-full bg-gold text-navy font-bold py-3 px-6">
                {{ $siteSettings->translated('header_cta_label') }}
            </a>
        @endif
    </div>
</header>
