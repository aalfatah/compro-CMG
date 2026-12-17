<?php

namespace App\Features\Hero\Controllers;

use App\Core\Services\MediaStorageService;
use App\Core\Traits\HandlesAdminActions;
use App\Features\Hero\Models\HeroSlide;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroAdminController extends Controller
{
    use HandlesAdminActions;

    public function __construct(private readonly MediaStorageService $media)
    {
    }

    public function index(): View
    {
        return view('admin.hero.index', [
            'slides' => HeroSlide::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero.form', ['slide' => new HeroSlide(['is_active' => true, 'sort_order' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSlide($request);
        if ($request->hasFile('background_image')) {
            $data['background_image_path'] = $this->media->replaceImage($request->file('background_image'), 'hero');
        }
        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide added.');
    }

    public function edit(HeroSlide $hero): View
    {
        return view('admin.hero.form', ['slide' => $hero]);
    }

    public function update(Request $request, HeroSlide $hero): RedirectResponse
    {
        $data = $this->validateSlide($request);
        if ($request->hasFile('background_image')) {
            $data['background_image_path'] = $this->media->replaceImage($request->file('background_image'), 'hero', $hero->background_image_path);
        }
        $hero->update($data);

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide updated.');
    }

    public function toggle(HeroSlide $hero): RedirectResponse
    {
        return $this->toggleModelVisibility($hero, 'Hero slide');
    }

    public function destroy(HeroSlide $hero): RedirectResponse
    {
        $this->media->deleteIfUploaded($hero->background_image_path);
        $hero->delete();

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide deleted.');
    }

    private function validateSlide(Request $request): array
    {
        $validated = $request->validate([
            'badge_en' => ['nullable', 'string', 'max:200'],
            'badge_id' => ['nullable', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:220'],
            'title_id' => ['required', 'string', 'max:220'],
            'subtitle_en' => ['nullable', 'string', 'max:600'],
            'subtitle_id' => ['nullable', 'string', 'max:600'],
            'cta_label_en' => ['nullable', 'string', 'max:80'],
            'cta_label_id' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'secondary_cta_label_en' => ['nullable', 'string', 'max:80'],
            'secondary_cta_label_id' => ['nullable', 'string', 'max:80'],
            'secondary_cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = collect($validated)->except(['background_image'])->toArray();
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
