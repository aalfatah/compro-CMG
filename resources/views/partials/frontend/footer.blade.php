@php
    $locale = $activeLocale ?? app()->getLocale();
    $logoDark = asset($siteSettings->logo_dark_path ?: 'assets/frontend/images/brand/cmg-logo-dark.png');
    $colTitles = [
        'col1' => $locale === 'id' ? 'Perusahaan' : 'Company',
        'col2' => $locale === 'id' ? 'Solusi Cerdas' : 'Smart Solutions',
        'col3' => $locale === 'id' ? 'Rekayasa & MEP' : 'Engineering & MEP',
        'col4' => $locale === 'id' ? 'Tautan Cepat' : 'Quick Links',
    ];
@endphp

<footer id="footer" class="relative flex flex-col gap-0 bg-slate-50 border-t border-slate-200 pt-12 md:pt-16 xl:pt-20 px-6 md:px-12 xl:px-20 pb-8 md:pb-12">
    <div class="w-full max-w-7xl mx-auto grid grid-cols-1 gap-10">
        {{-- Top Brand & Contact Summary (matching index.html layout density) --}}
        <div class="flex flex-col items-center gap-3 text-grey-800">
            <a href="{{ route('home') }}" title="{{ $siteSettings->company_name }}" class="mb-2">
                <img class="w-[175px] md:w-[205px] h-14 object-contain" src="{{ $logoDark }}" alt="{{ $siteSettings->company_name }}" draggable="false" decoding="async" loading="lazy">
            </a>
            <p class="text-xs font-bold tracking-widest uppercase text-slate-500">{{ $siteSettings->legal_name }}</p>
            <div class="text-center max-w-2xl space-y-1">
                <p class="font-normal text-xs md:text-sm leading-relaxed text-grey-700">
                    <strong class="font-semibold text-navy">{{ $locale === 'id' ? 'Alamat:' : 'Address:' }}</strong>
                    {{ $siteSettings->address }}
                </p>
                <p class="font-normal text-xs md:text-sm leading-relaxed text-grey-700">
                    <strong class="font-semibold text-navy">Email:</strong>
                    <a href="mailto:{{ $siteSettings->email }}" class="hover:text-primary underline">{{ $siteSettings->email }}</a>
                    <span class="mx-2 text-slate-300">|</span>
                    <strong class="font-semibold text-navy">{{ $locale === 'id' ? 'Telepon:' : 'Tel:' }}</strong>
                    <a href="tel:{{ $siteSettings->phone_primary }}" class="hover:text-primary">{{ $siteSettings->phone_primary }}</a>
                    @if($siteSettings->phone_secondary)
                        / <a href="tel:{{ $siteSettings->phone_secondary }}" class="hover:text-primary">{{ $siteSettings->phone_secondary }}</a>
                    @endif
                </p>
            </div>
        </div>

        {{-- 5-Column Links & Direct Contact Grid --}}
        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 pt-4 border-t border-slate-200">
            @foreach(['col1' => 'footer-company', 'col2' => 'footer-solutions', 'col3' => 'footer-engineering', 'col4' => 'footer-resources'] as $colKey => $colId)
                <div>
                    <ul id="{{ $colId }}" class="flex flex-col gap-2.5">
                        <li class="text-navy text-sm leading-relaxed font-bold tracking-wider uppercase mb-1">
                            {{ $colTitles[$colKey] }}
                        </li>
                        @foreach($footerColumns[$colKey] ?? [] as $item)
                            <li>
                                <a href="{{ url($item->url) }}" target="{{ $item->target }}" class="text-grey-700 text-xs 2xl:text-sm hover:text-primary hover:underline font-normal transition">
                                    {{ $item->translated('label') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div>
                <div class="text-navy text-sm leading-relaxed font-bold tracking-wider uppercase mb-3">
                    {{ $locale === 'id' ? 'Kontak Cepat' : 'Direct Connect' }}
                </div>
                <div class="flex flex-col gap-3">
                    @if($siteSettings->whatsapp_number)
                        <a
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings->whatsapp_number) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-full border border-slate-300 bg-white py-2 px-3.5 flex items-center gap-2.5 hover:border-navy hover:shadow-sm transition"
                        >
                            <span class="w-8 h-8 rounded-full bg-navy text-gold flex items-center justify-center flex-none">
                                <x-ui.icon name="brand-whatsapp" class="w-4 h-4" />
                            </span>
                            <div class="min-w-0">
                                <div class="text-navy text-xs font-bold truncate">WhatsApp</div>
                                <div class="text-grey-500 text-[11px] truncate">{{ $siteSettings->phone_primary }}</div>
                            </div>
                        </a>
                    @endif

                    @if(!empty($siteSettings->sister_company_url))
                        <a
                            href="{{ $siteSettings->sister_company_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-full border border-slate-300 bg-white py-2 px-3.5 flex items-center gap-2.5 hover:border-navy transition"
                        >
                            <span class="w-8 h-8 rounded-full bg-navy text-gold flex items-center justify-center flex-none">
                                <x-ui.icon name="building-estate" class="w-4 h-4" />
                            </span>
                            <div class="min-w-0">
                                <div class="text-navy text-xs font-bold truncate">{{ $siteSettings->sister_company_name }}</div>
                                <div class="text-grey-500 text-[11px] truncate">{{ $locale === 'id' ? 'Grup Perusahaan' : 'Holding Sister Group' }}</div>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Copyright & Social Bar --}}
    <div class="w-full max-w-7xl mx-auto pt-8 mt-8 border-t border-slate-200">
        <div class="w-full flex flex-col-reverse xl:flex-row items-center justify-between gap-4">
            <div class="text-xs text-center leading-relaxed text-grey-700 flex gap-3 items-center justify-center xl:justify-start flex-wrap">
                <span>{{ $siteSettings->translated('footer_copyright') }}</span>
                @foreach($footerLegal as $legalLink)
                    <span class="text-slate-300">/</span>
                    <a href="{{ url($legalLink->url) }}" class="text-grey-800 hover:text-primary underline">{{ $legalLink->translated('label') }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-2.5">
                @foreach($siteSettings->social_links_json ?? [] as $social)
                    <a
                        href="{{ $social['url'] ?? '#' }}"
                        title="{{ $social['platform'] ?? 'Social' }}"
                        aria-label="{{ $social['platform'] ?? 'Social' }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-9 h-9 rounded-full bg-white border border-slate-200 text-navy hover:bg-navy hover:text-gold flex items-center justify-center transition"
                    >
                        <x-ui.icon :name="$social['icon'] ?? 'world'" class="w-4 h-4" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
