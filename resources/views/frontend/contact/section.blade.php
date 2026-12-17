@php
    $locale = app()->getLocale();
    $sectionTitle = isset($section) ? $section->translated('title') : ($locale === 'id' ? 'Hubungi Tim Engineering Kami' : 'Connect With Our Engineering Team');
    $sectionEyebrow = isset($section) ? $section->translated('eyebrow') : ($locale === 'id' ? 'Kontak Kami' : 'Get In Touch');
    $sectionSub = isset($section) ? $section->translated('subtitle') : '';
    $solutionOptions = \App\Features\Solutions\Models\SolutionCategory::query()->active()->ordered()->get();
@endphp

<section id="contact" class="py-16 md:py-24 bg-white">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        @if(!($hideHeader ?? false))
            <x-ui.section-header
                :eyebrow="$sectionEyebrow"
                :title="$sectionTitle"
                :subtitle="$sectionSub"
            />
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left Contact Details & Map --}}
            <div class="lg:col-span-5 space-y-6" data-aos="fade-up">
                <div class="rounded-2xl bg-navy text-white p-7 space-y-5 shadow-lg">
                    <h3 class="text-lg font-bold text-gold">{{ $siteSettings->legal_name }}</h3>

                    <div class="flex items-start gap-3.5 text-sm">
                        <span class="w-9 h-9 rounded-lg bg-white/10 text-gold flex items-center justify-center flex-none">
                            <x-ui.icon name="map-pin" class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">{{ $locale === 'id' ? 'Alamat Kantor' : 'Office Address' }}</p>
                            <p class="text-slate-100 mt-0.5 leading-relaxed">{{ $siteSettings->address }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 text-sm">
                        <span class="w-9 h-9 rounded-lg bg-white/10 text-gold flex items-center justify-center flex-none">
                            <x-ui.icon name="phone" class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">{{ $locale === 'id' ? 'Telepon / WhatsApp' : 'Telephone / WhatsApp' }}</p>
                            <p class="text-slate-100 mt-0.5">
                                <a href="tel:{{ $siteSettings->phone_primary }}" class="hover:text-gold">{{ $siteSettings->phone_primary }}</a>
                                @if($siteSettings->phone_secondary)
                                    / <a href="tel:{{ $siteSettings->phone_secondary }}" class="hover:text-gold">{{ $siteSettings->phone_secondary }}</a>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 text-sm">
                        <span class="w-9 h-9 rounded-lg bg-white/10 text-gold flex items-center justify-center flex-none">
                            <x-ui.icon name="mail" class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">Email</p>
                            <a href="mailto:{{ $siteSettings->email }}" class="text-slate-100 hover:text-gold mt-0.5 block">{{ $siteSettings->email }}</a>
                        </div>
                    </div>
                </div>

                @if(!empty($siteSettings->google_maps_embed))
                    <div class="rounded-2xl overflow-hidden border border-slate-200 h-64 bg-slate-100">
                        <iframe
                            src="{{ $siteSettings->google_maps_embed }}"
                            title="Office Location Map"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                @endif
            </div>

            {{-- Right Inquiry Form --}}
            <div class="lg:col-span-7 rounded-2xl border border-slate-200 bg-slate-50/70 p-6 md:p-8" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-xl font-bold text-navy mb-2">
                    {{ $locale === 'id' ? 'Kirim Pesan / Permintaan Penawaran' : 'Send Inquiry / Request Quotation' }}
                </h3>
                <p class="text-xs md:text-sm text-grey-500 mb-6">
                    {{ $locale === 'id' ? 'Lengkapi formulir di bawah ini untuk survei lokasi atau konsultasi teknis.' : 'Complete the form below for a site assessment or technical consultation.' }}
                </p>

                @if(session('contact_success'))
                    <div class="mb-6 rounded-xl bg-white border border-slate-200 border-l-4 border-l-navy text-navy px-4 py-3 text-sm flex items-center gap-2.5 shadow-sm">
                        <x-ui.icon name="circle-check-filled" class="w-5 h-5 text-navy shrink-0" />
                        <span>{{ session('contact_success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-navy mb-1.5" for="contact_name">{{ $locale === 'id' ? 'Nama Lengkap *' : 'Full Name *' }}</label>
                            <input id="contact_name" name="name" type="text" required value="{{ old('name') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-navy mb-1.5" for="contact_company">{{ $locale === 'id' ? 'Nama Perusahaan' : 'Company Name' }}</label>
                            <input id="contact_company" name="company_name" type="text" value="{{ old('company_name') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-navy mb-1.5" for="contact_email">Email *</label>
                            <input id="contact_email" name="email" type="email" required value="{{ old('email') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-navy mb-1.5" for="contact_phone">{{ $locale === 'id' ? 'Nomor Telepon / WA' : 'Phone / WhatsApp' }}</label>
                            <input id="contact_phone" name="phone" type="text" value="{{ old('phone') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-navy mb-1.5" for="contact_solution">{{ $locale === 'id' ? 'Kategori Solusi' : 'Solution Interest' }}</label>
                            <select id="contact_solution" name="solution_interest" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">
                                <option value="">-- {{ $locale === 'id' ? 'Pilih Solusi' : 'Select Solution' }} --</option>
                                @foreach($solutionOptions as $opt)
                                    <option value="{{ $opt->name_en }}" @selected(old('solution_interest') === $opt->name_en)>
                                        {{ $opt->translated('name') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-navy mb-1.5" for="contact_subject">{{ $locale === 'id' ? 'Subjek *' : 'Subject *' }}</label>
                            <input id="contact_subject" name="subject" type="text" required value="{{ old('subject', request('subject')) }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-navy mb-1.5" for="contact_message">{{ $locale === 'id' ? 'Detail Kebutuhan Proyek *' : 'Project Requirements *' }}</label>
                        <textarea id="contact_message" name="message" rows="4" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-primary">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-navy hover:bg-navy-light text-white font-bold px-8 py-3 text-sm transition shadow">
                        <span>{{ $locale === 'id' ? 'Kirim Pesan' : 'Send Inquiry' }}</span>
                        <x-ui.icon name="send" class="w-4 h-4" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
