<?php

namespace App\Features\CompanyProfile\Controllers;

use App\Core\Services\MediaStorageService;
use App\Core\Traits\HandlesAdminActions;
use App\Features\CompanyProfile\Models\CompanyProfile;
use App\Features\CompanyProfile\Models\CompanyValue;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileAdminController extends Controller
{
    use HandlesAdminActions;

    public function __construct(private readonly MediaStorageService $media)
    {
    }

    public function edit(): View
    {
        return view('admin.about.edit', [
            'profile' => CompanyProfile::current(),
            'values' => CompanyValue::query()->orderBy('type')->ordered()->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = CompanyProfile::current();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'legal_name' => ['required', 'string', 'max:180'],
            'tagline_en' => ['nullable', 'string', 'max:200'],
            'tagline_id' => ['nullable', 'string', 'max:200'],
            'headline_en' => ['required', 'string', 'max:350'],
            'headline_id' => ['required', 'string', 'max:350'],
            'overview_en' => ['required', 'string', 'max:3000'],
            'overview_id' => ['required', 'string', 'max:3000'],
            'established_year' => ['nullable', 'string', 'max:20'],
            'director_name' => ['nullable', 'string', 'max:150'],
            'director_title_en' => ['nullable', 'string', 'max:120'],
            'director_title_id' => ['nullable', 'string', 'max:120'],
            'commissioner_name' => ['nullable', 'string', 'max:150'],
            'commissioner_title_en' => ['nullable', 'string', 'max:120'],
            'commissioner_title_id' => ['nullable', 'string', 'max:120'],
            'vision_en' => ['required', 'string', 'max:2000'],
            'vision_id' => ['required', 'string', 'max:2000'],
            'mission_en' => ['required', 'string', 'max:2000'],
            'mission_id' => ['required', 'string', 'max:2000'],
            'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'vision_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = collect($validated)->except(['about_image', 'vision_image'])->toArray();

        if ($request->hasFile('about_image')) {
            $data['about_image_path'] = $this->media->replaceImage($request->file('about_image'), 'brand', $profile->about_image_path);
        }
        if ($request->hasFile('vision_image')) {
            $data['vision_image_path'] = $this->media->replaceImage($request->file('vision_image'), 'brand', $profile->vision_image_path);
        }

        if ($profile->exists) {
            $profile->update($data);
        } else {
            CompanyProfile::query()->create($data);
        }

        return redirect()->route('admin.about.edit')->with('success', 'Company profile & vision/mission updated.');
    }

    public function storeValue(Request $request): RedirectResponse
    {
        $data = $this->validateValue($request);
        CompanyValue::query()->create($data);

        return redirect()->route('admin.about.edit')->with('success', 'Value / pillar added.');
    }

    public function updateValue(Request $request, CompanyValue $value): RedirectResponse
    {
        $data = $this->validateValue($request);
        $value->update($data);

        return redirect()->route('admin.about.edit')->with('success', 'Value / pillar updated.');
    }

    public function toggleValue(CompanyValue $value): RedirectResponse
    {
        return $this->toggleModelVisibility($value, 'Value / pillar');
    }

    public function destroyValue(CompanyValue $value): RedirectResponse
    {
        $value->delete();

        return redirect()->route('admin.about.edit')->with('success', 'Value / pillar deleted.');
    }

    private function validateValue(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', 'in:business_domain,value,smart_factory_step'],
            'step_number' => ['nullable', 'integer', 'min:1', 'max:50'],
            'title_en' => ['required', 'string', 'max:180'],
            'title_id' => ['required', 'string', 'max:180'],
            'description_en' => ['nullable', 'string', 'max:600'],
            'description_id' => ['nullable', 'string', 'max:600'],
            'icon_class' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }
}
