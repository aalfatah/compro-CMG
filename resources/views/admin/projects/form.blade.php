@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'Create Project')
@section('page-title', $project->exists ? 'Edit Project: ' . $project->title_en : 'Create Project Reference')

@section('content')
<form
    action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-5"
>
    @csrf
    @if($project->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="admin-label">Category</label>
            <select name="category_id" class="admin-input">
                <option value="">-- Optional Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $project->category_id) == $cat->id)>{{ $cat->name_en }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="admin-label">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Sort Order *</label>
            <input type="number" name="sort_order" required value="{{ old('sort_order', $project->sort_order) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Project Title (EN) *</label>
            <input type="text" name="title_en" required value="{{ old('title_en', $project->title_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Project Title (ID) *</label>
            <input type="text" name="title_id" required value="{{ old('title_id', $project->title_id) }}" class="admin-input">
        </div>
        <div class="flex items-center gap-4 pt-5">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Featured
            </label>
            <label class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $project->is_active))> Visible
            </label>
        </div>
        <div>
            <label class="admin-label">Client / Sector</label>
            <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Location</label>
            <input type="text" name="location" value="{{ old('location', $project->location) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Year</label>
            <input type="text" name="project_year" value="{{ old('project_year', $project->project_year) }}" class="admin-input">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="admin-label">Summary (EN)</label>
            <textarea name="summary_en" rows="3" class="admin-input">{{ old('summary_en', $project->summary_en) }}</textarea>
        </div>
        <div>
            <label class="admin-label">Summary (ID)</label>
            <textarea name="summary_id" rows="3" class="admin-input">{{ old('summary_id', $project->summary_id) }}</textarea>
        </div>
        <div>
            <label class="admin-label">Detailed Description HTML (EN)</label>
            <textarea name="description_en" rows="4" class="admin-input font-mono text-xs">{{ old('description_en', $project->description_en) }}</textarea>
        </div>
        <div>
            <label class="admin-label">Detailed Description HTML (ID)</label>
            <textarea name="description_id" rows="4" class="admin-input font-mono text-xs">{{ old('description_id', $project->description_id) }}</textarea>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
        <div class="rounded-xl border border-slate-200 p-4 space-y-2">
            <label class="admin-label">Cover Image</label>
            <img id="preview-proj-cover" src="{{ $project->cover_image_path ? asset($project->cover_image_path) : '' }}" class="h-32 w-48 object-cover rounded-lg border {{ $project->cover_image_path ? '' : 'hidden' }}">
            <input type="file" name="cover_image" accept="image/*" data-preview-target="preview-proj-cover" class="text-xs">
        </div>
        <div class="rounded-xl border border-slate-200 p-4 space-y-3">
            <label class="admin-label">Add Gallery Photos (Multiple)</label>
            <input type="file" name="gallery_images[]" multiple accept="image/*" class="text-xs">
            @if(!empty($project->gallery_images_json))
                <div class="grid grid-cols-3 gap-2 pt-2">
                    @foreach($project->gallery_images_json as $gImg)
                        <label class="block border rounded-lg p-1 text-center bg-slate-50">
                            <img src="{{ asset($gImg) }}" class="h-16 w-full object-cover rounded">
                            <span class="text-[10px] text-red-600 font-bold flex items-center justify-center gap-1 mt-1">
                                <input type="checkbox" name="remove_gallery[]" value="{{ $gImg }}"> Remove
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.projects.index') }}" class="admin-btn-secondary">Cancel</a>
        <button type="submit" class="admin-btn-primary">
            <x-ui.icon name="device-floppy" class="w-4 h-4" />
            <span>Save Project</span>
        </button>
    </div>
</form>
@endsection
