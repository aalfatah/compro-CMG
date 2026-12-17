@extends('layouts.admin')

@section('title', $partner->exists ? 'Edit Partner' : 'Add Partner')
@section('page-title', $partner->exists ? 'Edit Partner: ' . $partner->name : 'Add Partner / Customer')

@section('content')
<form
    action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-5"
>
    @csrf
    @if($partner->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="admin-label">Partner / Brand Name *</label>
            <input type="text" name="name" required value="{{ old('name', $partner->name) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Type *</label>
            <select name="type" required class="admin-input">
                <option value="partner" @selected(old('type', $partner->type) === 'partner')>Partner</option>
                <option value="customer" @selected(old('type', $partner->type) === 'customer')>Customer</option>
                <option value="technology_brand" @selected(old('type', $partner->type) === 'technology_brand')>Technology Brand</option>
            </select>
        </div>
        <div>
            <label class="admin-label">Related Solution Category</label>
            <select name="solution_category_id" class="admin-input">
                <option value="">-- General / All --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('solution_category_id', $partner->solution_category_id) == $cat->id)>{{ $cat->name_en }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="admin-label">Sort Order *</label>
            <input type="number" name="sort_order" required value="{{ old('sort_order', $partner->sort_order) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Website URL (Optional)</label>
            <input type="url" name="website_url" value="{{ old('website_url', $partner->website_url) }}" class="admin-input">
        </div>
        <div class="flex items-center pt-5">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $partner->is_active))> Visible Publicly
            </label>
        </div>
    </div>

    <div>
        <label class="admin-label">Logo Image (PNG/JPG/WebP, max 2MB)</label>
        <div class="flex items-center gap-4">
            <img id="preview-partner-logo" src="{{ $partner->logo_path ? asset($partner->logo_path) : '' }}" class="h-16 w-32 object-contain bg-slate-50 rounded-lg border p-2 {{ $partner->logo_path ? '' : 'hidden' }}">
            <input type="file" name="logo" accept="image/*" data-preview-target="preview-partner-logo" class="text-xs">
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.partners.index') }}" class="admin-btn-secondary">Cancel</a>
        <button type="submit" class="admin-btn-primary">
            <x-ui.icon name="device-floppy" class="w-4 h-4" />
            <span>Save Partner</span>
        </button>
    </div>
</form>
@endsection
