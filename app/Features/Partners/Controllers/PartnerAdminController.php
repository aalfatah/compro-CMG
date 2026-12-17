<?php

namespace App\Features\Partners\Controllers;

use App\Core\Services\MediaStorageService;
use App\Core\Traits\HandlesAdminActions;
use App\Features\Partners\Models\Partner;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerAdminController extends Controller
{
    use HandlesAdminActions;

    public function __construct(private readonly MediaStorageService $media)
    {
    }

    public function index(): View
    {
        return view('admin.partners.index', [
            'partners' => Partner::query()->with('category')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.partners.form', [
            'partner' => new Partner(['is_active' => true, 'sort_order' => 1, 'type' => 'partner']),
            'categories' => SolutionCategory::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePartner($request);
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->media->replaceImage($request->file('logo'), 'partners');
        }
        Partner::query()->create($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partner added.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', [
            'partner' => $partner,
            'categories' => SolutionCategory::query()->ordered()->get(),
        ]);
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $data = $this->validatePartner($request);
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->media->replaceImage($request->file('logo'), 'partners', $partner->logo_path);
        }
        $partner->update($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partner updated.');
    }

    public function toggle(Partner $partner): RedirectResponse
    {
        return $this->toggleModelVisibility($partner, 'Partner');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $this->media->deleteIfUploaded($partner->logo_path);
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Partner deleted.');
    }

    private function validatePartner(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:partner,customer,technology_brand'],
            'solution_category_id' => ['nullable', 'exists:solution_categories,id'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = collect($validated)->except(['logo'])->toArray();
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
