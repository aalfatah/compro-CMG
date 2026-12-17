<?php

namespace App\Features\Home\Controllers;

use App\Core\Traits\HandlesAdminActions;
use App\Features\Home\Models\SectionConfig;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SectionConfigAdminController extends Controller
{
    use HandlesAdminActions;

    public function update(Request $request, SectionConfig $section): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow_en' => ['nullable', 'string', 'max:150'],
            'eyebrow_id' => ['nullable', 'string', 'max:150'],
            'title_en' => ['required', 'string', 'max:200'],
            'title_id' => ['required', 'string', 'max:200'],
            'subtitle_en' => ['nullable', 'string', 'max:500'],
            'subtitle_id' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:99'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $section->update($validated);

        return redirect()->back()->with('success', "Section '{$section->section_key}' updated.");
    }

    public function toggle(SectionConfig $section): RedirectResponse
    {
        return $this->toggleModelVisibility($section, 'Section');
    }
}
