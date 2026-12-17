@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit Hero Slide' : 'Create Hero Slide')
@section('page-title', $slide->exists ? 'Edit Hero Slide' : 'Create Hero Slide')

@section('content')
<form
    action="{{ $slide->exists ? route('admin.hero.update', $slide) : route('admin.hero.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-5"
>
    @csrf
    @if($slide->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="admin-label">Badge Text (EN)</label>
            <input type="text" name="badge_en" value="{{ old('badge_en', $slide->badge_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Badge Text (ID)</label>
            <input type="text" name="badge_id" value="{{ old('badge_id', $slide->badge_id) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Headline Title (EN) *</label>
            <input type="text" name="title_en" required value="{{ old('title_en', $slide->title_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Headline Title (ID) *</label>
            <input type="text" name="title_id" required value="{{ old('title_id', $slide->title_id) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Subtitle (EN)</label>
            <textarea name="subtitle_en" rows="3" class="admin-input">{{ old('subtitle_en', $slide->subtitle_en) }}</textarea>
        </div>
        <div>
            <label class="admin-label">Subtitle (ID)</label>
            <textarea name="subtitle_id" rows="3" class="admin-input">{{ old('subtitle_id', $slide->subtitle_id) }}</textarea>
        </div>
        <div>
            <label class="admin-label">Primary CTA Label (EN)</label>
            <input type="text" name="cta_label_en" value="{{ old('cta_label_en', $slide->cta_label_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Primary CTA Label (ID)</label>
            <input type="text" name="cta_label_id" value="{{ old('cta_label_id', $slide->cta_label_id) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Primary CTA URL</label>
            <input type="text" name="cta_url" value="{{ old('cta_url', $slide->cta_url) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Secondary CTA URL</label>
            <input type="text" name="secondary_cta_url" value="{{ old('secondary_cta_url', $slide->secondary_cta_url) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Secondary CTA Label (EN)</label>
            <input type="text" name="secondary_cta_label_en" value="{{ old('secondary_cta_label_en', $slide->secondary_cta_label_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Secondary CTA Label (ID)</label>
            <input type="text" name="secondary_cta_label_id" value="{{ old('secondary_cta_label_id', $slide->secondary_cta_label_id) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Sort Order *</label>
            <input type="number" name="sort_order" required value="{{ old('sort_order', $slide->sort_order) }}" class="admin-input">
        </div>
        <div class="flex items-center pt-5">
            <label class="inline-flex items-center gap-2 text-sm font-bold text-navy">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active))>
                <span>Visible on Homepage</span>
            </label>
        </div>
    </div>

    <div class="border-t border-slate-100 pt-4">
        <label class="admin-label">Background Image (JPG/PNG/WebP, max 4MB)</label>
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <img
                id="preview-hero-bg"
                src="{{ $slide->background_image_path ? asset($slide->background_image_path) : '' }}"
                alt="Hero Preview"
                class="h-28 w-48 object-cover rounded-xl border border-slate-200 {{ $slide->background_image_path ? '' : 'hidden' }}"
            >
            <input type="file" name="background_image" accept="image/jpeg,image/png,image/webp" data-preview-target="preview-hero-bg" class="text-xs">
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 pt-4">
        <a href="{{ route('admin.hero.index') }}" class="admin-btn-secondary">Cancel</a>
        <button type="submit" class="admin-btn-primary">
            <x-ui.icon name="device-floppy" class="w-4 h-4" />
            <span>Save Slide</span>
        </button>
    </div>
</form>
@endsection
