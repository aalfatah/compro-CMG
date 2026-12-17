@extends('layouts.admin')

@section('title', 'Solutions & Services')
@section('page-title', 'Solutions, Categories & Sub-Modules')

@section('content')
<div class="space-y-8">
    {{-- Categories Management --}}
    <div class="admin-table-card">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-navy">Solution Categories ({{ $categories->count() }})</h2>
        </div>

        <form action="{{ route('admin.solutions.categories.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end bg-slate-50/70 p-5 border-b border-slate-200">
            @csrf
            <div class="md:col-span-3">
                <label class="admin-label">Category Name (EN) *</label>
                <input type="text" name="name_en" required class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-3">
                <label class="admin-label">Category Name (ID) *</label>
                <input type="text" name="name_id" required class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">SVG Icon Key</label>
                <input type="text" name="icon_class" placeholder="ti-bulb" class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-1">
                <label class="admin-label">Order</label>
                <input type="number" name="sort_order" value="1" required class="admin-input admin-input-compact text-center">
            </div>
            <div class="md:col-span-3">
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="admin-btn-primary w-full">
                    <x-ui.icon name="plus" class="w-4 h-4" />
                    <span>Add Category</span>
                </button>
            </div>
            <div class="md:col-span-6">
                <input type="text" name="short_description_en" placeholder="Short description (EN)" class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-6">
                <input type="text" name="short_description_id" placeholder="Short description (ID)" class="admin-input admin-input-compact">
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th class="w-16">Icon</th>
                        <th>Icon Key</th>
                        <th>Name (EN)</th>
                        <th>Name (ID)</th>
                        <th class="w-24">Count</th>
                        <th class="w-24">Status</th>
                        <th class="w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                        @php $catForm = 'cat-update-' . $cat->id; @endphp
                        <tr>
                            <td>
                                <input form="{{ $catForm }}" type="number" name="sort_order" value="{{ $cat->sort_order }}" required class="admin-input admin-input-compact w-16 text-center font-semibold">
                            </td>
                            <td>
                                <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-navy flex items-center justify-center">
                                    <x-ui.icon :name="$cat->icon_class ?: 'bulb'" class="w-4 h-4" />
                                </span>
                            </td>
                            <td>
                                <input form="{{ $catForm }}" type="text" name="icon_class" value="{{ $cat->icon_class }}" class="admin-input admin-input-compact font-mono w-32">
                            </td>
                            <td>
                                <input form="{{ $catForm }}" type="text" name="name_en" value="{{ $cat->name_en }}" required class="admin-input admin-input-compact min-w-[160px]">
                            </td>
                            <td>
                                <input form="{{ $catForm }}" type="text" name="name_id" value="{{ $cat->name_id }}" required class="admin-input admin-input-compact min-w-[160px]">
                            </td>
                            <td>
                                <span class="admin-badge">{{ $cat->solutions_count }} sol.</span>
                            </td>
                            <td>
                                <span class="admin-badge {{ $cat->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $cat->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        form="cat-toggle-{{ $cat->id }}"
                                        type="submit"
                                        title="{{ $cat->is_active ? 'Hide Category' : 'Activate Category' }}"
                                        aria-label="{{ $cat->is_active ? 'Hide Category' : 'Activate Category' }}"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon :name="$cat->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="{{ $catForm }}"
                                        type="submit"
                                        title="Save Category"
                                        aria-label="Save Category"
                                        class="admin-icon-btn admin-icon-btn-primary"
                                    >
                                        <x-ui.icon name="device-floppy" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="cat-delete-{{ $cat->id }}"
                                        type="submit"
                                        title="Delete Category"
                                        aria-label="Delete Category"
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
            @foreach($categories as $cat)
                <form id="cat-update-{{ $cat->id }}" action="{{ route('admin.solutions.categories.update', $cat) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="short_description_en" value="{{ $cat->short_description_en }}">
                    <input type="hidden" name="short_description_id" value="{{ $cat->short_description_id }}">
                    <input type="hidden" name="is_active" value="{{ $cat->is_active ? 1 : 0 }}">
                </form>
                <form id="cat-toggle-{{ $cat->id }}" action="{{ route('admin.solutions.categories.toggle', $cat) }}" method="POST">
                    @csrf
                    @method('PATCH')
                </form>
                <form id="cat-delete-{{ $cat->id }}" action="{{ route('admin.solutions.categories.destroy', $cat) }}" method="POST" data-confirm="Delete category and all its solutions?">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>

    {{-- Solutions List Table --}}
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-navy">Solutions & Services List</h2>
            <a href="{{ route('admin.solutions.create') }}" class="admin-btn-primary">
                <x-ui.icon name="plus" class="w-4 h-4" />
                <span>Add New Solution</span>
            </a>
        </div>

        <div class="admin-table-card">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="w-20">Order</th>
                            <th>Solution</th>
                            <th>Category</th>
                            <th class="w-28">Modules</th>
                            <th class="w-24">Status</th>
                            <th class="w-36 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($solutions as $sol)
                            <tr>
                                <td class="font-semibold text-navy text-center">{{ $sol->sort_order }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-9 rounded-lg bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                                            @if($sol->thumbnail_path)
                                                <img src="{{ asset($sol->thumbnail_path) }}" alt="{{ $sol->title_en }}" class="w-full h-full object-contain">
                                            @else
                                                <x-ui.icon name="bulb" class="w-4 h-4 text-slate-400" />
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-navy">{{ $sol->title_en }}</div>
                                            <div class="text-xs text-slate-500 font-mono">/solutions/{{ $sol->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge">{{ $sol->category?->name_en }}</span>
                                </td>
                                <td class="text-xs font-semibold text-slate-600 whitespace-nowrap">{{ $sol->items_count }} modules</td>
                                <td>
                                    <span class="admin-badge {{ $sol->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                        <span class="admin-badge-dot"></span>
                                        {{ $sol->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a
                                            href="{{ route('solutions.show', $sol->slug) }}"
                                            target="_blank"
                                            title="View Public Page"
                                            aria-label="View Public Page"
                                            class="admin-icon-btn"
                                        >
                                            <x-ui.icon name="external-link" class="w-4 h-4" />
                                        </a>
                                        <form action="{{ route('admin.solutions.toggle', $sol) }}" method="POST" class="inline-flex">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="{{ $sol->is_active ? 'Hide Solution' : 'Show Solution' }}"
                                                aria-label="{{ $sol->is_active ? 'Hide Solution' : 'Show Solution' }}"
                                                class="admin-icon-btn"
                                            >
                                                <x-ui.icon :name="$sol->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                            </button>
                                        </form>
                                        <a
                                            href="{{ route('admin.solutions.edit', $sol) }}"
                                            title="Edit Solution & Modules"
                                            aria-label="Edit Solution & Modules"
                                            class="admin-icon-btn"
                                        >
                                            <x-ui.icon name="pencil" class="w-4 h-4" />
                                        </a>
                                        <form action="{{ route('admin.solutions.destroy', $sol) }}" method="POST" data-confirm="Delete this solution and its items?" class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Delete Solution"
                                                aria-label="Delete Solution"
                                                class="admin-icon-btn admin-icon-btn-danger"
                                            >
                                                <x-ui.icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
