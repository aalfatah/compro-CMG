@php
    $locale = app()->getLocale();
@endphp

<section id="about" class="py-16 md:py-24 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.section-header
            :eyebrow="$section->translated('eyebrow')"
            :title="$companyProfile->translated('headline')"
            :subtitle="$section->translated('subtitle')"
            :action-label="$locale === 'id' ? 'Profil Lengkap Perusahaan' : 'Full Company Profile'"
            action-url="/about"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-6" data-aos="fade-up">
                <p class="text-base md:text-lg text-grey-700 leading-relaxed">
                    {{ $companyProfile->translated('overview') }}
                </p>

                {{-- Company Quick Facts Table --}}
                <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                    <table class="w-full text-left border-collapse text-sm">
                        <tbody class="divide-y divide-slate-200">
                            <tr class="bg-slate-50/70">
                                <th class="py-3.5 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">{{ $locale === 'id' ? 'Nama Perusahaan' : 'Company Name' }}</th>
                                <td class="py-3.5 px-5 font-semibold text-navy sm:text-right">{{ $companyProfile->legal_name }}</td>
                            </tr>
                            <tr>
                                <th class="py-3.5 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">{{ $companyProfile->translated('director_title') }}</th>
                                <td class="py-3.5 px-5 font-semibold text-navy sm:text-right">{{ $companyProfile->director_name }}</td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <th class="py-3.5 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">{{ $locale === 'id' ? 'Tahun Berdiri' : 'Established' }}</th>
                                <td class="py-3.5 px-5 font-semibold text-navy sm:text-right">{{ $companyProfile->established_year }}</td>
                            </tr>
                            <tr>
                                <th class="py-3.5 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap align-top">{{ $locale === 'id' ? 'Alamat Kantor' : 'Office Address' }}</th>
                                <td class="py-3.5 px-5 font-medium text-grey-700 sm:text-right">{{ $siteSettings->address }}</td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <th class="py-3.5 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">{{ $locale === 'id' ? 'Telepon' : 'Telephone' }}</th>
                                <td class="py-3.5 px-5 font-semibold text-navy sm:text-right">{{ $siteSettings->phone_primary }} @if($siteSettings->phone_secondary) / {{ $siteSettings->phone_secondary }} @endif</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 5 Business Domains Hub & Illustration --}}
            <div class="lg:col-span-6 space-y-6" data-aos="fade-left" data-aos-delay="100">
                @if($companyProfile->about_image_path)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <img
                            src="{{ asset($companyProfile->about_image_path) }}"
                            alt="Smart Technology & Creative Solution"
                            class="w-full h-auto object-contain mx-auto"
                            loading="lazy"
                        >
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach($businessDomains as $domain)
                        <div class="rounded-xl border border-slate-200 bg-white p-4 flex items-start gap-3 hover:border-navy/40 transition {{ $loop->last && $businessDomains->count() % 2 !== 0 ? 'sm:col-span-2' : '' }}">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center flex-none">
                                <x-ui.icon :name="$domain->icon_class ?: 'cpu'" class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-navy">{{ $domain->translated('title') }}</h3>
                                <p class="text-xs text-grey-500 mt-1 leading-relaxed">{{ $domain->translated('description') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
