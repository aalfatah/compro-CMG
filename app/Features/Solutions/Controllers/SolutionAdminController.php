<?php

namespace App\Features\Solutions\Controllers;

use App\Core\Services\HtmlSanitizerService;
use App\Core\Services\MediaStorageService;
use App\Core\Traits\HandlesAdminActions;
use App\Features\Solutions\Models\Solution;
use App\Features\Solutions\Models\SolutionCategory;
use App\Features\Solutions\Models\SolutionItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SolutionAdminController extends Controller
{
    use HandlesAdminActions;

    public function __construct(
        private readonly MediaStorageService $media,
        private readonly HtmlSanitizerService $sanitizer
    ) {
    }

    public function index(): View
    {
        return view('admin.solutions.index', [
            'categories' => SolutionCategory::query()->ordered()->withCount('solutions')->get(),
            'solutions' => Solution::query()->with('category')->withCount('items')->ordered()->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->media->replaceImage($request->file('cover_image'), 'solutions');
        }
        SolutionCategory::query()->create($data);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution category created.');
    }

    public function updateCategory(Request $request, SolutionCategory $category): RedirectResponse
    {
        $data = $this->validateCategory($request, $category->id);
        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->media->replaceImage($request->file('cover_image'), 'solutions', $category->cover_image_path);
        }
        $category->update($data);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution category updated.');
    }

    public function toggleCategory(SolutionCategory $category): RedirectResponse
    {
        return $this->toggleModelVisibility($category, 'Category');
    }

    public function destroyCategory(SolutionCategory $category): RedirectResponse
    {
        $this->media->deleteIfUploaded($category->cover_image_path);
        $category->delete();

        return redirect()->route('admin.solutions.index')->with('success', 'Solution category deleted.');
    }

    public function create(): View
    {
        return view('admin.solutions.form', [
            'solution' => new Solution(['is_active' => true, 'sort_order' => 1]),
            'categories' => SolutionCategory::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSolution($request);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->media->replaceImage($request->file('thumbnail'), 'solutions');
        }
        if ($request->hasFile('banner')) {
            $data['banner_path'] = $this->media->replaceImage($request->file('banner'), 'solutions');
        }
        $solution = Solution::query()->create($data);

        return redirect()->route('admin.solutions.edit', $solution)->with('success', 'Solution created. You can now add sub-features/items below.');
    }

    public function edit(Solution $solution): View
    {
        $solution->load('items');

        return view('admin.solutions.form', [
            'solution' => $solution,
            'categories' => SolutionCategory::query()->ordered()->get(),
        ]);
    }

    public function update(Request $request, Solution $solution): RedirectResponse
    {
        $data = $this->validateSolution($request, $solution->id);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->media->replaceImage($request->file('thumbnail'), 'solutions', $solution->thumbnail_path);
        }
        if ($request->hasFile('banner')) {
            $data['banner_path'] = $this->media->replaceImage($request->file('banner'), 'solutions', $solution->banner_path);
        }
        $solution->update($data);

        return redirect()->route('admin.solutions.edit', $solution)->with('success', 'Solution updated.');
    }

    public function toggle(Solution $solution): RedirectResponse
    {
        return $this->toggleModelVisibility($solution, 'Solution');
    }

    public function destroy(Solution $solution): RedirectResponse
    {
        $this->media->deleteIfUploaded($solution->thumbnail_path);
        $this->media->deleteIfUploaded($solution->banner_path);
        foreach ($solution->items as $item) {
            $this->media->deleteIfUploaded($item->image_path);
        }
        $solution->delete();

        return redirect()->route('admin.solutions.index')->with('success', 'Solution deleted.');
    }

    public function storeItem(Request $request, Solution $solution): RedirectResponse
    {
        $data = $this->validateItem($request);
        $data['solution_id'] = $solution->id;
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->media->replaceImage($request->file('image'), 'solutions');
        }
        SolutionItem::query()->create($data);

        return redirect()->route('admin.solutions.edit', $solution)->with('success', 'Feature item added.');
    }

    public function updateItem(Request $request, Solution $solution, SolutionItem $item): RedirectResponse
    {
        abort_unless($item->solution_id === $solution->id, 404);
        $data = $this->validateItem($request);
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->media->replaceImage($request->file('image'), 'solutions', $item->image_path);
        }
        $item->update($data);

        return redirect()->route('admin.solutions.edit', $solution)->with('success', 'Feature item updated.');
    }

    public function destroyItem(Solution $solution, SolutionItem $item): RedirectResponse
    {
        abort_unless($item->solution_id === $solution->id, 404);
        $this->media->deleteIfUploaded($item->image_path);
        $item->delete();

        return redirect()->route('admin.solutions.edit', $solution)->with('success', 'Feature item deleted.');
    }

    private function validateCategory(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:160'],
            'name_id' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'unique:solution_categories,slug,'.$ignoreId],
            'short_description_en' => ['nullable', 'string', 'max:500'],
            'short_description_id' => ['nullable', 'string', 'max:500'],
            'icon_class' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $data = collect($validated)->except(['cover_image'])->toArray();
        $data['slug'] = Str::slug($data['slug'] ?: $data['name_en']);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }

    private function validateSolution(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:solution_categories,id'],
            'title_en' => ['required', 'string', 'max:200'],
            'title_id' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'unique:solutions,slug,'.$ignoreId],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'subtitle_id' => ['nullable', 'string', 'max:255'],
            'summary_en' => ['nullable', 'string', 'max:800'],
            'summary_id' => ['nullable', 'string', 'max:800'],
            'content_en' => ['nullable', 'string'],
            'content_id' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = collect($validated)->except(['thumbnail', 'banner'])->toArray();
        $data['slug'] = Str::slug($data['slug'] ?: $data['title_en']);
        $data['content_en'] = $this->sanitizer->clean($data['content_en'] ?? null);
        $data['content_id'] = $this->sanitizer->clean($data['content_id'] ?? null);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function validateItem(Request $request): array
    {
        $validated = $request->validate([
            'group_label_en' => ['nullable', 'string', 'max:120'],
            'group_label_id' => ['nullable', 'string', 'max:120'],
            'title_en' => ['required', 'string', 'max:200'],
            'title_id' => ['required', 'string', 'max:200'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'description_id' => ['nullable', 'string', 'max:1000'],
            'bullets_en' => ['nullable', 'string', 'max:2000'],
            'bullets_id' => ['nullable', 'string', 'max:2000'],
            'icon_class' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $splitLines = fn (?string $text) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text))));

        $data = collect($validated)->except(['image', 'bullets_en', 'bullets_id'])->toArray();
        $data['bullets_en_json'] = $splitLines($request->input('bullets_en'));
        $data['bullets_id_json'] = $splitLines($request->input('bullets_id'));
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
