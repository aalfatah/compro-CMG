<?php

namespace App\Features\Legality\Controllers;

use App\Core\Services\MediaStorageService;
use App\Core\Traits\HandlesAdminActions;
use App\Features\Legality\Models\CompanyLegality;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalityAdminController extends Controller
{
    use HandlesAdminActions;

    public function __construct(private readonly MediaStorageService $media)
    {
    }

    public function index(): View
    {
        return view('admin.legality.index', [
            'legalities' => CompanyLegality::query()->orderBy('category')->ordered()->get(),
            'categories' => [
                'registration' => 'Registrations (AHU / NIB / NPWP)',
                'deed' => 'Notarial Deeds (Akta)',
                'board_member' => 'Board of Directors & Commissioners',
                'kbli' => 'KBLI 2020 Classifications',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.legality.form', [
            'legality' => new CompanyLegality(['is_active' => true, 'sort_order' => 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateLegality($request);
        if ($request->hasFile('document_image')) {
            $data['document_image_path'] = $this->media->replaceImage($request->file('document_image'), 'legality');
        }
        CompanyLegality::query()->create($data);

        return redirect()->route('admin.legality.index')->with('success', 'Legality record added.');
    }

    public function edit(CompanyLegality $legality): View
    {
        return view('admin.legality.form', compact('legality'));
    }

    public function update(Request $request, CompanyLegality $legality): RedirectResponse
    {
        $data = $this->validateLegality($request);
        if ($request->hasFile('document_image')) {
            $data['document_image_path'] = $this->media->replaceImage($request->file('document_image'), 'legality', $legality->document_image_path);
        }
        $legality->update($data);

        return redirect()->route('admin.legality.index')->with('success', 'Legality record updated.');
    }

    public function toggle(CompanyLegality $legality): RedirectResponse
    {
        return $this->toggleModelVisibility($legality, 'Legality record');
    }

    public function destroy(CompanyLegality $legality): RedirectResponse
    {
        $this->media->deleteIfUploaded($legality->document_image_path);
        $legality->delete();

        return redirect()->route('admin.legality.index')->with('success', 'Legality record deleted.');
    }

    private function validateLegality(Request $request): array
    {
        $validated = $request->validate([
            'category' => ['required', 'in:registration,deed,board_member,kbli'],
            'code_or_number' => ['required', 'string', 'max:100'],
            'title_en' => ['required', 'string', 'max:220'],
            'title_id' => ['required', 'string', 'max:220'],
            'authority_or_role_en' => ['nullable', 'string', 'max:220'],
            'authority_or_role_id' => ['nullable', 'string', 'max:220'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'description_id' => ['nullable', 'string', 'max:1000'],
            'issued_date' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'document_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = collect($validated)->except(['document_image'])->toArray();
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
