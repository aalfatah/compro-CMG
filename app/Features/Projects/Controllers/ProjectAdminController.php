<?php

namespace App\Features\Projects\Controllers;

use App\Core\Services\HtmlSanitizerService;
use App\Core\Services\MediaStorageService;
use App\Core\Traits\HandlesAdminActions;
use App\Features\Projects\Models\Project;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectAdminController extends Controller
{
    use HandlesAdminActions;

    public function __construct(
        private readonly MediaStorageService $media,
        private readonly HtmlSanitizerService $sanitizer
    ) {
    }

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->with('category')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_active' => true, 'sort_order' => 1, 'project_year' => date('Y')]),
            'categories' => SolutionCategory::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->media->replaceImage($request->file('cover_image'), 'projects');
        }
        $data['gallery_images_json'] = $this->handleGalleryUpload($request, []);
        Project::query()->create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => SolutionCategory::query()->ordered()->get(),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request, $project->id);
        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->media->replaceImage($request->file('cover_image'), 'projects', $project->cover_image_path);
        }

        $existingGallery = is_array($project->gallery_images_json) ? $project->gallery_images_json : [];
        $removePaths = $request->input('remove_gallery', []);
        foreach ($removePaths as $rmPath) {
            $this->media->deleteIfUploaded($rmPath);
        }
        $kept = array_values(array_diff($existingGallery, $removePaths));
        $data['gallery_images_json'] = $this->handleGalleryUpload($request, $kept);

        $project->update($data);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Project updated.');
    }

    public function toggle(Project $project): RedirectResponse
    {
        return $this->toggleModelVisibility($project, 'Project');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->media->deleteIfUploaded($project->cover_image_path);
        foreach ($project->gallery_images_json ?? [] as $img) {
            $this->media->deleteIfUploaded($img);
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:solution_categories,id'],
            'title_en' => ['required', 'string', 'max:220'],
            'title_id' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:240', 'unique:projects,slug,'.$ignoreId],
            'client_name' => ['nullable', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:160'],
            'project_year' => ['nullable', 'string', 'max:20'],
            'summary_en' => ['nullable', 'string', 'max:800'],
            'summary_id' => ['nullable', 'string', 'max:800'],
            'description_en' => ['nullable', 'string'],
            'description_id' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = collect($validated)->except(['cover_image', 'gallery_images'])->toArray();
        $data['slug'] = Str::slug($data['slug'] ?: $data['title_en']);
        $data['description_en'] = $this->sanitizer->clean($data['description_en'] ?? null);
        $data['description_id'] = $this->sanitizer->clean($data['description_id'] ?? null);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function handleGalleryUpload(Request $request, array $existing): array
    {
        if (! $request->hasFile('gallery_images')) {
            return $existing;
        }

        foreach ($request->file('gallery_images') as $file) {
            if ($file) {
                $existing[] = $this->media->replaceImage($file, 'projects');
            }
        }

        return array_values(array_filter($existing));
    }
}
