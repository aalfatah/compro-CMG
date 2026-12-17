@extends('layouts.frontend', [
    'solidHeader' => true,
    'metaTitle' => (app()->getLocale() === 'id' ? 'Legalitas & KBLI Perusahaan' : 'Company Legality & KBLI') . ' | ' . $siteSettings->company_name,
])

@section('content')
@php $locale = app()->getLocale(); @endphp

<section class="py-12 md:py-16 bg-navy text-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <div class="mb-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-300 hover:text-gold transition">
                <x-ui.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>{{ $locale === 'id' ? 'Kembali ke Beranda' : 'Back to Home' }}</span>
            </a>
        </div>
        <span class="text-xs font-bold uppercase tracking-widest text-gold">{{ $companyProfile->legal_name }}</span>
        <h1 class="text-3xl md:text-4xl font-bold text-white mt-1">
            {{ $locale === 'id' ? 'Legalitas Perusahaan, Akta & Bidang Usaha KBLI 2020' : 'Company Legality, Deeds & KBLI 2020 Scope' }}
        </h1>
        <p class="mt-3 text-base text-slate-300 max-w-3xl">
            {{ $locale === 'id'
                ? 'Dokumen legalitas resmi badan hukum sesuai peraturan perundang-undangan Republik Indonesia.'
                : 'Verified corporate registration and statutory scope under the laws of the Republic of Indonesia.' }}
        </p>
    </div>
</section>

<section class="py-12 md:py-16 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4 space-y-12">
        {{-- Government Registrations --}}
        <div>
            <h2 class="text-2xl font-bold text-navy mb-6">{{ $locale === 'id' ? 'Registrasi Resmi Pemerintah' : 'Official Government Registrations' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($registrations as $reg)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-primary">{{ $reg->translated('title') }}</span>
                            <div class="mt-2 text-lg font-bold text-navy font-mono break-all">{{ $reg->code_or_number }}</div>
                            <p class="mt-2 text-xs text-grey-600 leading-relaxed">{{ $reg->translated('description') }}</p>
                        </div>
                        @if($reg->document_image_path)
                            <div class="mt-4 pt-4 border-t border-slate-200">
                                <button
                                    type="button"
                                    data-lightbox-src="{{ asset($reg->document_image_path) }}"
                                    data-lightbox-title="{{ $reg->translated('title') }}"
                                    class="text-xs font-bold text-navy hover:text-primary hover:underline inline-flex items-center gap-1.5"
                                >
                                    <x-ui.icon name="photo" class="w-4 h-4" />
                                    <span>{{ $locale === 'id' ? 'Lihat Dokumen NPWP' : 'View NPWP Card' }}</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Notarial Deeds & Governance --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div>
                <h2 class="text-2xl font-bold text-navy mb-5">{{ $locale === 'id' ? 'Akta Notaris Perseroan' : 'Notarial Deeds' }}</h2>
                <div class="space-y-4">
                    @foreach($deeds as $deed)
                        <div class="rounded-2xl border border-slate-200 p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-navy text-gold text-xs font-bold px-3 py-1">{{ $deed->code_or_number }}</span>
                                <span class="text-xs font-semibold text-grey-500">{{ $deed->issued_date }}</span>
                            </div>
                            <h3 class="text-base font-bold text-navy mt-3">{{ $deed->translated('title') }}</h3>
                            <p class="text-xs font-semibold text-primary mt-1">{{ $deed->translated('authority_or_role') }}</p>
                            <p class="text-sm text-grey-600 mt-2 leading-relaxed">{{ $deed->translated('description') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-navy mb-5">{{ $locale === 'id' ? 'Susunan Pengurus Terbaru' : 'Current Board Structure' }}</h2>
                <div class="space-y-4">
                    @foreach($boardMembers as $member)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-white border border-slate-200 text-navy flex items-center justify-center flex-none">
                                <x-ui.icon name="user" class="w-5 h-5" />
                            </span>
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $member->translated('authority_or_role') }}</span>
                                <h3 class="text-lg font-bold text-navy">{{ $member->translated('title') }}</h3>
                                <p class="text-sm text-grey-600 mt-1">{{ $member->translated('description') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 11 KBLI 2020 Table --}}
        <div id="kbli" class="pt-4">
            <h2 class="text-2xl font-bold text-navy mb-2">{{ $locale === 'id' ? 'Klasifikasi Baku Lapangan Usaha Indonesia (KBLI 2020)' : 'Official Business Scope (KBLI 2020)' }}</h2>
            <p class="text-sm text-grey-500 mb-6">{{ $locale === 'id' ? 'Sesuai Pasal 3 Anggaran Dasar berdasarkan Akta No. 21 Tanggal 20 Januari 2026.' : 'In accordance with Article 3 of the Articles of Association (Deed No. 21, 20 January 2026).' }}</p>

            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-navy text-white text-xs uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-5 w-32">{{ $locale === 'id' ? 'Kode KBLI' : 'KBLI Code' }}</th>
                            <th class="py-3.5 px-5">{{ $locale === 'id' ? 'Klasifikasi Usaha' : 'Business Classification' }}</th>
                            <th class="py-3.5 px-5">{{ $locale === 'id' ? 'Ruang Lingkup Kegiatan' : 'Scope of Activities' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @foreach($kblis as $kbli)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-5 font-mono font-bold text-navy whitespace-nowrap">{{ $kbli->code_or_number }}</td>
                                <td class="py-3.5 px-5 font-bold text-navy">{{ $kbli->translated('title') }}</td>
                                <td class="py-3.5 px-5 text-grey-600">{{ $kbli->translated('description') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
