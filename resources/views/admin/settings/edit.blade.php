@extends('layouts.admin')

@section('title', 'General & SEO Settings')
@section('page-title', 'General Settings, Branding & SEO')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Brand Identity & Logos --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <h2 class="text-lg font-bold text-navy border-b border-slate-100 pb-3">Brand Identity & Media</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-label">Website Display Name *</label>
                <input type="text" name="company_name" required value="{{ old('company_name', $setting->company_name) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Legal Entity Name *</label>
                <input type="text" name="legal_name" required value="{{ old('legal_name', $setting->legal_name) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Tagline (EN)</label>
                <input type="text" name="tagline_en" value="{{ old('tagline_en', $setting->tagline_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Tagline (ID)</label>
                <input type="text" name="tagline_id" value="{{ old('tagline_id', $setting->tagline_id) }}" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-2">
            @foreach([
                ['field' => 'logo_dark', 'path' => $setting->logo_dark_path, 'label' => 'Logo Dark (Header Sticky / Footer)', 'bg' => 'bg-slate-100'],
                ['field' => 'logo_white', 'path' => $setting->logo_white_path, 'label' => 'Logo White (Transparent Header)', 'bg' => 'bg-navy'],
                ['field' => 'favicon', 'path' => $setting->favicon_path, 'label' => 'Favicon (PNG)', 'bg' => 'bg-slate-100'],
                ['field' => 'og_image', 'path' => $setting->og_image_path, 'label' => 'Open Graph Banner', 'bg' => 'bg-slate-100'],
            ] as $imgCfg)
                <div class="rounded-xl border border-slate-200 p-4 space-y-3">
                    <label class="admin-label">{{ $imgCfg['label'] }}</label>
                    <div class="{{ $imgCfg['bg'] }} rounded-lg h-24 flex items-center justify-center p-2 overflow-hidden">
                        <img
                            id="preview-{{ $imgCfg['field'] }}"
                            src="{{ $imgCfg['path'] ? asset($imgCfg['path']) : '' }}"
                            alt="Preview"
                            class="max-h-20 w-auto object-contain {{ $imgCfg['path'] ? '' : 'hidden' }}"
                        >
                    </div>
                    <input type="file" name="{{ $imgCfg['field'] }}" accept="image/png,image/jpeg,image/webp" data-preview-target="preview-{{ $imgCfg['field'] }}" class="text-xs w-full">
                </div>
            @endforeach
        </div>
    </div>

    {{-- SEO Metadata --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-navy border-b border-slate-100 pb-3">SEO Metadata & Analytics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-label">Meta Title (EN)</label>
                <input type="text" name="meta_title_en" value="{{ old('meta_title_en', $setting->meta_title_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Meta Title (ID)</label>
                <input type="text" name="meta_title_id" value="{{ old('meta_title_id', $setting->meta_title_id) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Meta Description (EN)</label>
                <textarea name="meta_description_en" rows="3" class="admin-input">{{ old('meta_description_en', $setting->meta_description_en) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Meta Description (ID)</label>
                <textarea name="meta_description_id" rows="3" class="admin-input">{{ old('meta_description_id', $setting->meta_description_id) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $setting->meta_keywords) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Google Analytics Measurement ID (Optional)</label>
                <input type="text" name="ga_measurement_id" value="{{ old('ga_measurement_id', $setting->ga_measurement_id) }}" placeholder="G-XXXXXXXXXX" class="admin-input">
            </div>
        </div>
    </div>

    {{-- Contact, Maps, Holding Link & Header/Footer --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-navy border-b border-slate-100 pb-3">Contact Info, Maps & Holding Subdomain Link</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="admin-label">Primary Phone</label>
                <input type="text" name="phone_primary" value="{{ old('phone_primary', $setting->phone_primary) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Secondary Phone</label>
                <input type="text" name="phone_secondary" value="{{ old('phone_secondary', $setting->phone_secondary) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">WhatsApp Number (628...)</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Contact Email</label>
                <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Official Website URL</label>
                <input type="url" name="website_url" value="{{ old('website_url', $setting->website_url) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Header CTA URL</label>
                <input type="text" name="header_cta_url" value="{{ old('header_cta_url', $setting->header_cta_url) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Header CTA Label (EN)</label>
                <input type="text" name="header_cta_label_en" value="{{ old('header_cta_label_en', $setting->header_cta_label_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Header CTA Label (ID)</label>
                <input type="text" name="header_cta_label_id" value="{{ old('header_cta_label_id', $setting->header_cta_label_id) }}" class="admin-input">
            </div>
            <div class="flex items-center pt-6">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                    <input type="checkbox" name="show_preloader" value="1" @checked($setting->show_preloader)>
                    <span>Enable Page Loading Preloader</span>
                </label>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-label">Office Address</label>
                <textarea name="address" rows="2" class="admin-input">{{ old('address', $setting->address) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Google Maps Embed Src URL</label>
                <textarea name="google_maps_embed" rows="2" class="admin-input">{{ old('google_maps_embed', $setting->google_maps_embed) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Sister Company Name (Holding Ecosystem)</label>
                <input type="text" name="sister_company_name" value="{{ old('sister_company_name', $setting->sister_company_name) }}" placeholder="PT Citra Mitra Wood" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Sister Company Subdomain URL</label>
                <input type="url" name="sister_company_url" value="{{ old('sister_company_url', $setting->sister_company_url) }}" placeholder="https://wood.citramedia.group" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Footer Copyright (EN)</label>
                <input type="text" name="footer_copyright_en" value="{{ old('footer_copyright_en', $setting->footer_copyright_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Footer Copyright (ID)</label>
                <input type="text" name="footer_copyright_id" value="{{ old('footer_copyright_id', $setting->footer_copyright_id) }}" class="admin-input">
            </div>
        </div>

        {{-- Social Links --}}
        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-navy mb-3">Social Media Links</h3>
            @php $socials = $setting->social_links_json ?? [['platform' => 'LinkedIn', 'url' => '', 'icon' => 'ti-brand-linkedin']]; @endphp
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="w-14">Icon</th>
                            <th class="w-40">Platform</th>
                            <th class="w-44">SVG Icon Key</th>
                            <th>Profile / Action URL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 4; $i++)
                            @php $row = $socials[$i] ?? ['platform' => '', 'url' => '', 'icon' => 'ti-world']; @endphp
                            <tr>
                                <td>
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-navy flex items-center justify-center">
                                        <x-ui.icon :name="$row['icon'] ?? 'world'" class="w-4 h-4" />
                                    </span>
                                </td>
                                <td>
                                    <input type="text" name="social_links[{{ $i }}][platform]" value="{{ $row['platform'] ?? '' }}" placeholder="Platform" class="admin-input admin-input-compact">
                                </td>
                                <td>
                                    <input type="text" name="social_links[{{ $i }}][icon]" value="{{ $row['icon'] ?? 'ti-world' }}" placeholder="brand-..." class="admin-input admin-input-compact font-mono">
                                </td>
                                <td>
                                    <input type="url" name="social_links[{{ $i }}][url]" value="{{ $row['url'] ?? '' }}" placeholder="https://..." class="admin-input admin-input-compact">
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="admin-btn-primary px-6 py-2.5">
            <x-ui.icon name="device-floppy" class="w-4 h-4" />
            <span>Save General & SEO Settings</span>
        </button>
    </div>
</form>
@endsection
