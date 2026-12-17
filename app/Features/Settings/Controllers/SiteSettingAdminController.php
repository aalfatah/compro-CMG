<?php

namespace App\Features\Settings\Controllers;

use App\Core\Services\MediaStorageService;
use App\Features\Settings\Models\SiteSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingAdminController extends Controller
{
    public function __construct(private readonly MediaStorageService $media)
    {
    }

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'setting' => SiteSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $setting = SiteSetting::current();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'legal_name' => ['required', 'string', 'max:180'],
            'tagline_en' => ['nullable', 'string', 'max:200'],
            'tagline_id' => ['nullable', 'string', 'max:200'],
            'meta_title_en' => ['nullable', 'string', 'max:200'],
            'meta_title_id' => ['nullable', 'string', 'max:200'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_id' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:350'],
            'phone_primary' => ['nullable', 'string', 'max:60'],
            'phone_secondary' => ['nullable', 'string', 'max:60'],
            'whatsapp_number' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:160'],
            'website_url' => ['nullable', 'url', 'max:200'],
            'address' => ['nullable', 'string', 'max:500'],
            'google_maps_embed' => ['nullable', 'string', 'max:1000'],
            'header_cta_label_en' => ['nullable', 'string', 'max:100'],
            'header_cta_label_id' => ['nullable', 'string', 'max:100'],
            'header_cta_url' => ['nullable', 'string', 'max:255'],
            'footer_copyright_en' => ['nullable', 'string', 'max:255'],
            'footer_copyright_id' => ['nullable', 'string', 'max:255'],
            'sister_company_name' => ['nullable', 'string', 'max:160'],
            'sister_company_url' => ['nullable', 'nullable', 'url', 'max:255'],
            'ga_measurement_id' => ['nullable', 'string', 'max:60'],
            'logo_dark' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo_white' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'social_links' => ['nullable', 'array'],
        ]);

        $socialLinks = collect($request->input('social_links', []))
            ->filter(fn ($row) => ! empty($row['platform']) && ! empty($row['url']))
            ->values()
            ->all();

        $data = collect($validated)->except(['logo_dark', 'logo_white', 'favicon', 'og_image', 'social_links'])->toArray();
        $data['show_preloader'] = $request->boolean('show_preloader');
        $data['social_links_json'] = $socialLinks;

        if ($request->hasFile('logo_dark')) {
            $data['logo_dark_path'] = $this->media->replaceImage($request->file('logo_dark'), 'brand', $setting->logo_dark_path);
        }
        if ($request->hasFile('logo_white')) {
            $data['logo_white_path'] = $this->media->replaceImage($request->file('logo_white'), 'brand', $setting->logo_white_path);
        }
        if ($request->hasFile('favicon')) {
            $data['favicon_path'] = $this->media->replaceImage($request->file('favicon'), 'brand', $setting->favicon_path);
        }
        if ($request->hasFile('og_image')) {
            $data['og_image_path'] = $this->media->replaceImage($request->file('og_image'), 'brand', $setting->og_image_path);
        }

        if ($setting->exists) {
            $setting->update($data);
        } else {
            SiteSetting::query()->create($data);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'General & SEO settings saved.');
    }
}
