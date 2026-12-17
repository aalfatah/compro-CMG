@extends('layouts.admin')

@section('title', $legality->exists ? 'Edit Legality Record' : 'Create Legality Record')
@section('page-title', $legality->exists ? 'Edit Legality / KBLI Record' : 'Create Legality / KBLI Record')

@section('content')
<form
    action="{{ $legality->exists ? route('admin.legality.update', $legality) : route('admin.legality.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-5"
>
    @csrf
    @if($legality->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="admin-label">Category *</label>
            <select name="category" required class="admin-input">
                <option value="registration" @selected(old('category', $legality->category) === 'registration')>Registration (AHU/NIB/NPWP)</option>
                <option value="deed" @selected(old('category', $legality->category) === 'deed')>Notarial Deed (Akta)</option>
                <option value="board_member" @selected(old('category', $legality->category) === 'board_member')>Board Member</option>
                <option value="kbli" @selected(old('category', $legality->category) === 'kbli')>KBLI 2020 Code</option>
            </select>
        </div>
        <div>
            <label class="admin-label">Code / Registration Number *</label>
            <input type="text" name="code_or_number" required value="{{ old('code_or_number', $legality->code_or_number) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Issued Date / Period</label>
            <input type="text" name="issued_date" value="{{ old('issued_date', $legality->issued_date) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Title / Name (EN) *</label>
            <input type="text" name="title_en" required value="{{ old('title_en', $legality->title_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Title / Name (ID) *</label>
            <input type="text" name="title_id" required value="{{ old('title_id', $legality->title_id) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Sort Order *</label>
            <input type="number" name="sort_order" required value="{{ old('sort_order', $legality->sort_order) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Authority / Role (EN)</label>
            <input type="text" name="authority_or_role_en" value="{{ old('authority_or_role_en', $legality->authority_or_role_en) }}" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Authority / Role (ID)</label>
            <input type="text" name="authority_or_role_id" value="{{ old('authority_or_role_id', $legality->authority_or_role_id) }}" class="admin-input">
        </div>
        <div class="flex items-center pt-5">
            <label class="inline-flex items-center gap-2 text-sm font-bold text-navy">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $legality->is_active))>
                <span>Visible Publicly</span>
            </label>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="admin-label">Description (EN)</label>
            <textarea name="description_en" rows="3" class="admin-input">{{ old('description_en', $legality->description_en) }}</textarea>
        </div>
        <div>
            <label class="admin-label">Description (ID)</label>
            <textarea name="description_id" rows="3" class="admin-input">{{ old('description_id', $legality->description_id) }}</textarea>
        </div>
    </div>

    <div>
        <label class="admin-label">Document Preview Image (Optional — avoid personal KTP/NIK)</label>
        <div class="flex items-center gap-4">
            <img id="preview-legality-doc" src="{{ $legality->document_image_path ? asset($legality->document_image_path) : '' }}" class="h-24 object-contain rounded-lg border border-slate-200 {{ $legality->document_image_path ? '' : 'hidden' }}">
            <input type="file" name="document_image" accept="image/*" data-preview-target="preview-legality-doc" class="text-xs">
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.legality.index') }}" class="admin-btn-secondary">Cancel</a>
        <button type="submit" class="admin-btn-primary">
            <x-ui.icon name="device-floppy" class="w-4 h-4" />
            <span>Save Record</span>
        </button>
    </div>
</form>
@endsection
