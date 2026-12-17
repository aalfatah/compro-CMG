@extends('layouts.admin')

@section('title', 'Company Profile, Vision & Values')
@section('page-title', 'About Company, Vision, Mission & Core Pillars')

@section('content')
<div class="space-y-8">
    {{-- Main Profile & Vision/Mission Form --}}
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-5">
        @csrf
        @method('PUT')
        <h2 class="text-base font-bold text-navy border-b border-slate-100 pb-3">Company Profile, Leadership & Vision/Mission</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="admin-label">Display Name *</label>
                <input type="text" name="company_name" required value="{{ old('company_name', $profile->company_name) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Legal Name *</label>
                <input type="text" name="legal_name" required value="{{ old('legal_name', $profile->legal_name) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Established Year</label>
                <input type="text" name="established_year" value="{{ old('established_year', $profile->established_year) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Director Name</label>
                <input type="text" name="director_name" value="{{ old('director_name', $profile->director_name) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Director Title (EN)</label>
                <input type="text" name="director_title_en" value="{{ old('director_title_en', $profile->director_title_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Director Title (ID)</label>
                <input type="text" name="director_title_id" value="{{ old('director_title_id', $profile->director_title_id) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Commissioner Name</label>
                <input type="text" name="commissioner_name" value="{{ old('commissioner_name', $profile->commissioner_name) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Commissioner Title (EN)</label>
                <input type="text" name="commissioner_title_en" value="{{ old('commissioner_title_en', $profile->commissioner_title_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Commissioner Title (ID)</label>
                <input type="text" name="commissioner_title_id" value="{{ old('commissioner_title_id', $profile->commissioner_title_id) }}" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-label">Headline (EN) *</label>
                <input type="text" name="headline_en" required value="{{ old('headline_en', $profile->headline_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Headline (ID) *</label>
                <input type="text" name="headline_id" required value="{{ old('headline_id', $profile->headline_id) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Company Overview (EN) *</label>
                <textarea name="overview_en" rows="4" required class="admin-input">{{ old('overview_en', $profile->overview_en) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Company Overview (ID) *</label>
                <textarea name="overview_id" rows="4" required class="admin-input">{{ old('overview_id', $profile->overview_id) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Vision (EN) *</label>
                <textarea name="vision_en" rows="3" required class="admin-input">{{ old('vision_en', $profile->vision_en) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Vision (ID) *</label>
                <textarea name="vision_id" rows="3" required class="admin-input">{{ old('vision_id', $profile->vision_id) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Mission (EN) *</label>
                <textarea name="mission_en" rows="3" required class="admin-input">{{ old('mission_en', $profile->mission_en) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Mission (ID) *</label>
                <textarea name="mission_id" rows="3" required class="admin-input">{{ old('mission_id', $profile->mission_id) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
            <div class="rounded-xl border border-slate-200 p-4 space-y-2">
                <label class="admin-label">About Banner Illustration</label>
                <img id="preview-about-img" src="{{ $profile->about_image_path ? asset($profile->about_image_path) : '' }}" class="max-h-28 object-contain bg-slate-50 rounded p-2 {{ $profile->about_image_path ? '' : 'hidden' }}">
                <input type="file" name="about_image" accept="image/*" data-preview-target="preview-about-img" class="text-xs">
            </div>
            <div class="rounded-xl border border-slate-200 p-4 space-y-2">
                <label class="admin-label">Vision/Solution Illustration</label>
                <img id="preview-vision-img" src="{{ $profile->vision_image_path ? asset($profile->vision_image_path) : '' }}" class="max-h-28 object-contain bg-slate-50 rounded p-2 {{ $profile->vision_image_path ? '' : 'hidden' }}">
                <input type="file" name="vision_image" accept="image/*" data-preview-target="preview-vision-img" class="text-xs">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="admin-btn-primary">
                <x-ui.icon name="device-floppy" class="w-4 h-4" />
                <span>Save Profile & Vision</span>
            </button>
        </div>
    </form>

    {{-- Business Domains, Core Values & Smart Factory Steps Table --}}
    <div class="admin-table-card">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-navy">Business Domains, Core Values & Implementation Steps ({{ $values->count() }})</h2>
        </div>

        <form action="{{ route('admin.about.values.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end bg-slate-50/70 p-5 border-b border-slate-200">
            @csrf
            <div class="md:col-span-2">
                <label class="admin-label">Type</label>
                <select name="type" class="admin-input admin-input-compact">
                    <option value="business_domain">Business Domain</option>
                    <option value="value">Core Value</option>
                    <option value="smart_factory_step">Smart Factory Step</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">Title (EN) *</label>
                <input type="text" name="title_en" required class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">Title (ID) *</label>
                <input type="text" name="title_id" required class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">SVG Icon Key</label>
                <input type="text" name="icon_class" placeholder="ti-cpu" class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-1">
                <label class="admin-label">Step #</label>
                <input type="number" name="step_number" class="admin-input admin-input-compact text-center">
            </div>
            <div class="md:col-span-1">
                <label class="admin-label">Order</label>
                <input type="number" name="sort_order" value="1" required class="admin-input admin-input-compact text-center">
            </div>
            <div class="md:col-span-2">
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="admin-btn-primary w-full">
                    <x-ui.icon name="plus" class="w-4 h-4" />
                    <span>Add Item</span>
                </button>
            </div>
            <div class="md:col-span-6">
                <input type="text" name="description_en" placeholder="Description (EN)" class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-6">
                <input type="text" name="description_id" placeholder="Description (ID)" class="admin-input admin-input-compact">
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th class="w-40">Type</th>
                        <th class="w-14">Icon</th>
                        <th>Icon Key</th>
                        <th>Title (EN / ID)</th>
                        <th class="w-20">Step</th>
                        <th class="w-24">Status</th>
                        <th class="w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($values as $val)
                        @php $valForm = 'val-update-' . $val->id; @endphp
                        <tr>
                            <td>
                                <input form="{{ $valForm }}" type="number" name="sort_order" value="{{ $val->sort_order }}" required class="admin-input admin-input-compact w-16 text-center font-semibold">
                            </td>
                            <td>
                                <select form="{{ $valForm }}" name="type" class="admin-input admin-input-compact min-w-[145px]">
                                    <option value="business_domain" @selected($val->type === 'business_domain')>Business Domain</option>
                                    <option value="value" @selected($val->type === 'value')>Core Value</option>
                                    <option value="smart_factory_step" @selected($val->type === 'smart_factory_step')>Smart Factory Step</option>
                                </select>
                            </td>
                            <td>
                                <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-navy flex items-center justify-center">
                                    <x-ui.icon :name="$val->icon_class ?: 'cpu'" class="w-4 h-4" />
                                </span>
                            </td>
                            <td>
                                <input form="{{ $valForm }}" type="text" name="icon_class" value="{{ $val->icon_class }}" class="admin-input admin-input-compact font-mono w-32">
                            </td>
                            <td>
                                <div class="space-y-1.5 min-w-[200px]">
                                    <input form="{{ $valForm }}" type="text" name="title_en" value="{{ $val->title_en }}" required class="admin-input admin-input-compact font-semibold">
                                    <input form="{{ $valForm }}" type="text" name="title_id" value="{{ $val->title_id }}" required class="admin-input admin-input-compact">
                                </div>
                            </td>
                            <td>
                                <input form="{{ $valForm }}" type="number" name="step_number" value="{{ $val->step_number }}" class="admin-input admin-input-compact w-16 text-center">
                            </td>
                            <td>
                                <span class="admin-badge {{ $val->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $val->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        form="val-toggle-{{ $val->id }}"
                                        type="submit"
                                        title="{{ $val->is_active ? 'Hide Item' : 'Show Item' }}"
                                        aria-label="{{ $val->is_active ? 'Hide Item' : 'Show Item' }}"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon :name="$val->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="{{ $valForm }}"
                                        type="submit"
                                        title="Save Item"
                                        aria-label="Save Item"
                                        class="admin-icon-btn admin-icon-btn-primary"
                                    >
                                        <x-ui.icon name="device-floppy" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="val-delete-{{ $val->id }}"
                                        type="submit"
                                        title="Delete Item"
                                        aria-label="Delete Item"
                                        class="admin-icon-btn admin-icon-btn-danger"
                                    >
                                        <x-ui.icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="hidden" aria-hidden="true">
            @foreach($values as $val)
                <form id="val-update-{{ $val->id }}" action="{{ route('admin.about.values.update', $val) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="description_en" value="{{ $val->description_en }}">
                    <input type="hidden" name="description_id" value="{{ $val->description_id }}">
                    <input type="hidden" name="is_active" value="{{ $val->is_active ? 1 : 0 }}">
                </form>
                <form id="val-toggle-{{ $val->id }}" action="{{ route('admin.about.values.toggle', $val) }}" method="POST">
                    @csrf
                    @method('PATCH')
                </form>
                <form id="val-delete-{{ $val->id }}" action="{{ route('admin.about.values.destroy', $val) }}" method="POST" data-confirm="Delete this item?">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
