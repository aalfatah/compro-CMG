@extends('layouts.admin')

@section('title', $solution->exists ? 'Edit Solution' : 'Create Solution')
@section('page-title', $solution->exists ? 'Edit Solution: ' . $solution->title_en : 'Create New Solution')

@section('content')
<div class="space-y-8">
    <form
        action="{{ $solution->exists ? route('admin.solutions.update', $solution) : route('admin.solutions.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-5"
    >
        @csrf
        @if($solution->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="admin-label">Category *</label>
                <select name="category_id" required class="admin-input">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $solution->category_id) == $cat->id)>{{ $cat->name_en }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Slug (Auto-generated if empty)</label>
                <input type="text" name="slug" value="{{ old('slug', $solution->slug) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Sort Order *</label>
                <input type="number" name="sort_order" required value="{{ old('sort_order', $solution->sort_order) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Title (EN) *</label>
                <input type="text" name="title_en" required value="{{ old('title_en', $solution->title_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Title (ID) *</label>
                <input type="text" name="title_id" required value="{{ old('title_id', $solution->title_id) }}" class="admin-input">
            </div>
            <div class="flex items-center gap-5 pt-5">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $solution->is_featured))> Featured on Home
                </label>
                <label class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $solution->is_active))> Active
                </label>
            </div>
            <div>
                <label class="admin-label">Subtitle (EN)</label>
                <input type="text" name="subtitle_en" value="{{ old('subtitle_en', $solution->subtitle_en) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Subtitle (ID)</label>
                <input type="text" name="subtitle_id" value="{{ old('subtitle_id', $solution->subtitle_id) }}" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-label">Summary (EN)</label>
                <textarea name="summary_en" rows="3" class="admin-input">{{ old('summary_en', $solution->summary_en) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Summary (ID)</label>
                <textarea name="summary_id" rows="3" class="admin-input">{{ old('summary_id', $solution->summary_id) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Rich Content HTML (EN)</label>
                <textarea name="content_en" rows="5" class="admin-input font-mono text-xs">{{ old('content_en', $solution->content_en) }}</textarea>
            </div>
            <div>
                <label class="admin-label">Rich Content HTML (ID)</label>
                <textarea name="content_id" rows="5" class="admin-input font-mono text-xs">{{ old('content_id', $solution->content_id) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
            <div class="rounded-xl border border-slate-200 p-4 space-y-2">
                <label class="admin-label">Thumbnail Image</label>
                <img id="preview-sol-thumb" src="{{ $solution->thumbnail_path ? asset($solution->thumbnail_path) : '' }}" class="max-h-28 object-contain bg-slate-50 rounded p-2 {{ $solution->thumbnail_path ? '' : 'hidden' }}">
                <input type="file" name="thumbnail" accept="image/*" data-preview-target="preview-sol-thumb" class="text-xs">
            </div>
            <div class="rounded-xl border border-slate-200 p-4 space-y-2">
                <label class="admin-label">Banner / Diagram Image</label>
                <img id="preview-sol-banner" src="{{ $solution->banner_path ? asset($solution->banner_path) : '' }}" class="max-h-28 object-contain bg-slate-50 rounded p-2 {{ $solution->banner_path ? '' : 'hidden' }}">
                <input type="file" name="banner" accept="image/*" data-preview-target="preview-sol-banner" class="text-xs">
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.solutions.index') }}" class="admin-btn-secondary">Back</a>
            <button type="submit" class="admin-btn-primary">
                <x-ui.icon name="device-floppy" class="w-4 h-4" />
                <span>Save Solution</span>
            </button>
        </div>
    </form>

    {{-- Sub-Modules / Solution Feature Items --}}
    @if($solution->exists)
        <div class="admin-table-card">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-navy">Solution Modules & Sub-Systems ({{ $solution->items->count() }})</h2>
            </div>

            <form action="{{ route('admin.solutions.items.store', $solution) }}" method="POST" enctype="multipart/form-data" class="bg-slate-50/70 border-b border-slate-200 p-5 space-y-4">
                @csrf
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Add New Feature / Module</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input type="text" name="group_label_en" placeholder="Group Label (EN) e.g. Core System" class="admin-input admin-input-compact">
                    <input type="text" name="group_label_id" placeholder="Group Label (ID)" class="admin-input admin-input-compact">
                    <input type="text" name="icon_class" placeholder="SVG Icon Key e.g. ti-cpu" class="admin-input admin-input-compact">
                    <input type="text" name="title_en" required placeholder="Module Title (EN) *" class="admin-input admin-input-compact">
                    <input type="text" name="title_id" required placeholder="Module Title (ID) *" class="admin-input admin-input-compact">
                    <input type="number" name="sort_order" value="{{ $solution->items->count() + 1 }}" required class="admin-input admin-input-compact">
                    <textarea name="description_en" rows="2" placeholder="Description (EN)" class="admin-input admin-input-compact"></textarea>
                    <textarea name="description_id" rows="2" placeholder="Description (ID)" class="admin-input admin-input-compact"></textarea>
                    <input type="file" name="image" accept="image/*" class="text-xs self-center">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <textarea name="bullets_en" rows="3" placeholder="Bullets (EN) — one per line" class="admin-input admin-input-compact"></textarea>
                    <textarea name="bullets_id" rows="3" placeholder="Bullets (ID) — one per line" class="admin-input admin-input-compact"></textarea>
                </div>
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="admin-btn-primary">
                    <x-ui.icon name="plus" class="w-4 h-4" />
                    <span>Add Module</span>
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="w-20">Order</th>
                            <th>Icon & Group</th>
                            <th>Title & Description (EN / ID)</th>
                            <th>Bullets & Image</th>
                            <th class="w-24">Status</th>
                            <th class="w-24 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($solution->items as $item)
                            @php $itemForm = 'sol-item-update-' . $item->id; @endphp
                            <tr>
                                <td>
                                    <input form="{{ $itemForm }}" type="number" name="sort_order" value="{{ $item->sort_order }}" class="admin-input admin-input-compact w-16 text-center font-semibold">
                                </td>
                                <td>
                                    <div class="space-y-1.5 min-w-[140px]">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-lg bg-slate-100 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                                                <x-ui.icon :name="$item->icon_class ?: 'cpu'" class="w-4 h-4" />
                                            </span>
                                            <input form="{{ $itemForm }}" type="text" name="icon_class" value="{{ $item->icon_class }}" class="admin-input admin-input-compact font-mono">
                                        </div>
                                        <input form="{{ $itemForm }}" type="text" name="group_label_en" value="{{ $item->group_label_en }}" placeholder="Group EN" class="admin-input admin-input-compact">
                                        <input form="{{ $itemForm }}" type="text" name="group_label_id" value="{{ $item->group_label_id }}" placeholder="Group ID" class="admin-input admin-input-compact">
                                    </div>
                                </td>
                                <td>
                                    <div class="space-y-1.5 min-w-[230px]">
                                        <input form="{{ $itemForm }}" type="text" name="title_en" value="{{ $item->title_en }}" required class="admin-input admin-input-compact font-semibold">
                                        <input form="{{ $itemForm }}" type="text" name="title_id" value="{{ $item->title_id }}" required class="admin-input admin-input-compact">
                                        <textarea form="{{ $itemForm }}" name="description_en" rows="2" placeholder="Description EN" class="admin-input admin-input-compact">{{ $item->description_en }}</textarea>
                                        <textarea form="{{ $itemForm }}" name="description_id" rows="2" placeholder="Description ID" class="admin-input admin-input-compact">{{ $item->description_id }}</textarea>
                                    </div>
                                </td>
                                <td>
                                    <div class="space-y-1.5 min-w-[220px]">
                                        <textarea form="{{ $itemForm }}" name="bullets_en" rows="2" placeholder="Bullets EN" class="admin-input admin-input-compact">{{ implode("\n", $item->bullets_en_json ?? []) }}</textarea>
                                        <textarea form="{{ $itemForm }}" name="bullets_id" rows="2" placeholder="Bullets ID" class="admin-input admin-input-compact">{{ implode("\n", $item->bullets_id_json ?? []) }}</textarea>
                                        <div class="flex items-center gap-2">
                                            @if($item->image_path)
                                                <img src="{{ asset($item->image_path) }}" class="h-9 w-14 object-contain bg-slate-50 rounded border border-slate-200 shrink-0">
                                            @endif
                                            <input form="{{ $itemForm }}" type="file" name="image" accept="image/*" class="text-[11px] w-full">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy">
                                        <input form="{{ $itemForm }}" type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                                        <span>{{ $item->is_active ? 'Visible' : 'Hidden' }}</span>
                                    </label>
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            form="{{ $itemForm }}"
                                            type="submit"
                                            title="Save Module"
                                            aria-label="Save Module"
                                            class="admin-icon-btn admin-icon-btn-primary"
                                        >
                                            <x-ui.icon name="device-floppy" class="w-4 h-4" />
                                        </button>
                                        <button
                                            form="sol-item-delete-{{ $item->id }}"
                                            type="submit"
                                            title="Delete Module"
                                            aria-label="Delete Module"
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
                @foreach($solution->items as $item)
                    <form id="sol-item-update-{{ $item->id }}" action="{{ route('admin.solutions.items.update', [$solution, $item]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                    </form>
                    <form id="sol-item-delete-{{ $item->id }}" action="{{ route('admin.solutions.items.destroy', [$solution, $item]) }}" method="POST" data-confirm="Delete this module?">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
