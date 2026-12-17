@extends('layouts.admin')

@section('title', 'Navigation Menus')
@section('page-title', 'Header & Footer Navigation Menus')

@section('content')
<div class="space-y-6">
    {{-- Add Menu Item Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-base font-bold text-navy mb-4">Add New Menu Link</h2>
        <form action="{{ route('admin.navigation.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="md:col-span-3">
                <label class="admin-label">Location</label>
                <select name="location" class="admin-input admin-input-compact" required>
                    @foreach($locations as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">Label (EN) *</label>
                <input type="text" name="label_en" required class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">Label (ID) *</label>
                <input type="text" name="label_id" required class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-2">
                <label class="admin-label">URL *</label>
                <input type="text" name="url" required placeholder="/solutions" class="admin-input admin-input-compact">
            </div>
            <div class="md:col-span-1">
                <label class="admin-label">Target</label>
                <select name="target" class="admin-input admin-input-compact">
                    <option value="_self">_self</option>
                    <option value="_blank">_blank</option>
                </select>
            </div>
            <div class="md:col-span-1">
                <label class="admin-label">Order</label>
                <input type="number" name="sort_order" value="1" required class="admin-input admin-input-compact text-center">
            </div>
            <div class="md:col-span-1">
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="admin-btn-primary w-full">
                    <x-ui.icon name="plus" class="w-4 h-4" />
                    <span>Add</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Menu Items Table --}}
    <div class="admin-table-card">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-navy">Existing Menu Items ({{ $menus->count() }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th class="w-44">Location</th>
                        <th>Label (EN)</th>
                        <th>Label (ID)</th>
                        <th>URL</th>
                        <th class="w-24">Target</th>
                        <th class="w-24">Status</th>
                        <th class="w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        @php $formId = 'nav-update-' . $menu->id; @endphp
                        <tr>
                            <td>
                                <input form="{{ $formId }}" type="number" name="sort_order" value="{{ $menu->sort_order }}" required class="admin-input admin-input-compact w-16 text-center font-semibold">
                            </td>
                            <td>
                                <select form="{{ $formId }}" name="location" class="admin-input admin-input-compact min-w-[155px]">
                                    @foreach($locations as $key => $label)
                                        <option value="{{ $key }}" @selected($menu->location === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input form="{{ $formId }}" type="text" name="label_en" value="{{ $menu->label_en }}" required class="admin-input admin-input-compact min-w-[130px]">
                            </td>
                            <td>
                                <input form="{{ $formId }}" type="text" name="label_id" value="{{ $menu->label_id }}" required class="admin-input admin-input-compact min-w-[130px]">
                            </td>
                            <td>
                                <input form="{{ $formId }}" type="text" name="url" value="{{ $menu->url }}" required class="admin-input admin-input-compact font-mono min-w-[140px]">
                            </td>
                            <td>
                                <select form="{{ $formId }}" name="target" class="admin-input admin-input-compact">
                                    <option value="_self" @selected($menu->target === '_self')>_self</option>
                                    <option value="_blank" @selected($menu->target === '_blank')>_blank</option>
                                </select>
                            </td>
                            <td>
                                <span class="admin-badge {{ $menu->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $menu->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        form="nav-toggle-{{ $menu->id }}"
                                        type="submit"
                                        title="{{ $menu->is_active ? 'Hide Menu' : 'Activate Menu' }}"
                                        aria-label="{{ $menu->is_active ? 'Hide Menu' : 'Activate Menu' }}"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon :name="$menu->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="{{ $formId }}"
                                        type="submit"
                                        title="Save Menu"
                                        aria-label="Save Menu"
                                        class="admin-icon-btn admin-icon-btn-primary"
                                    >
                                        <x-ui.icon name="device-floppy" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="nav-delete-{{ $menu->id }}"
                                        type="submit"
                                        title="Delete Menu"
                                        aria-label="Delete Menu"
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
            @foreach($menus as $menu)
                <form id="nav-update-{{ $menu->id }}" action="{{ route('admin.navigation.update', $menu) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_active" value="{{ $menu->is_active ? 1 : 0 }}">
                </form>
                <form id="nav-toggle-{{ $menu->id }}" action="{{ route('admin.navigation.toggle', $menu) }}" method="POST">
                    @csrf
                    @method('PATCH')
                </form>
                <form id="nav-delete-{{ $menu->id }}" action="{{ route('admin.navigation.destroy', $menu) }}" method="POST" data-confirm="Delete this menu link?">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
