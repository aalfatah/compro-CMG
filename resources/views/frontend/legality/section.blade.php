@php
    $locale = app()->getLocale();
@endphp

<section id="legality" class="py-16 md:py-24 bg-navy text-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.section-header
            :eyebrow="$section->translated('eyebrow')"
            :title="$section->translated('title')"
            :subtitle="$section->translated('subtitle')"
            :dark="true"
            :action-label="$locale === 'id' ? 'Lihat 11 KBLI & Akta Lengkap' : 'View Deeds & 11 KBLI Codes'"
            action-url="/legality"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up">
            @foreach($registrations as $reg)
                <div class="rounded-2xl bg-white/5 border border-white/15 p-6 backdrop-blur-sm hover:border-gold/60 transition">
                    <span class="text-xs font-bold uppercase tracking-wider text-gold">{{ $reg->translated('title') }}</span>
                    <div class="mt-2 text-lg md:text-xl font-bold text-white font-mono break-all">{{ $reg->code_or_number }}</div>
                    <p class="mt-2 text-xs text-slate-300 leading-relaxed">{{ $reg->translated('description') }}</p>
                    @if($reg->issued_date)
                        <div class="mt-4 pt-3 border-t border-white/10 text-[11px] text-slate-400">
                            {{ $locale === 'id' ? 'Terdaftar:' : 'Issued:' }} {{ $reg->issued_date }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if($kblis->count() > 0)
            <div class="mt-10 rounded-2xl bg-white/5 border border-white/10 p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-white">{{ $locale === 'id' ? 'Cakupan Bidang Usaha Resmi (KBLI 2020 — Akta No. 21/2026)' : 'Official Business Scope (KBLI 2020 — Deed No. 21/2026)' }}</h3>
                        <p class="text-xs text-slate-300 mt-1">{{ $locale === 'id' ? 'Meliputi IT & pemrograman, telekomunikasi, perdagangan besar, instalasi elektronika, mekanikal, hingga konstruksi sipil.' : 'Covering IT & software engineering, telecommunications, wholesale trade, electronic & mechanical installation, and civil works.' }}</p>
                    </div>
                    <a href="{{ route('legality') }}#kbli" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold hover:underline whitespace-nowrap">
                        <span>{{ $locale === 'id' ? 'Detail 11 Kode KBLI' : 'All 11 KBLI Details' }}</span>
                        <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
                    </a>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($kblis as $kbli)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/10 px-3.5 py-1.5 text-xs text-slate-100">
                            <strong class="text-gold">{{ $kbli->code_or_number }}</strong>
                            <span>{{ $kbli->translated('title') }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
