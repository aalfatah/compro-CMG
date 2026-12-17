@extends('layouts.admin')

@section('title', 'Partners & Customers')
@section('page-title', 'Partners, Customers & Technology Brands')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Manage partner logos, enterprise customers, and technology principals displayed across the website.</p>
        <a href="{{ route('admin.partners.create') }}" class="admin-btn-primary">
            <x-ui.icon name="plus" class="w-4 h-4" />
            <span>Add Partner / Brand</span>
        </a>
    </div>

    <div class="admin-table-card">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th>Partner / Brand</th>
                        <th class="w-40">Type</th>
                        <th>Category</th>
                        <th class="w-24">Status</th>
                        <th class="w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partners as $partner)
                        <tr>
                            <td class="font-semibold text-navy text-center">{{ $partner->sort_order }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-10 rounded-lg bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
                                        @if($partner->logo_path)
                                            <img src="{{ asset($partner->logo_path) }}" alt="{{ $partner->name }}" class="max-h-full w-auto object-contain">
                                        @else
                                            <x-ui.icon name="building" class="w-4 h-4 text-slate-400" />
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-navy">{{ $partner->name }}</div>
                                        @if($partner->website_url)
                                            <div class="text-xs text-slate-500 font-mono truncate max-w-xs">{{ $partner->website_url }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="admin-badge uppercase">{{ str_replace('_', ' ', $partner->type) }}</span>
                            </td>
                            <td class="text-xs font-medium text-slate-600">
                                {{ $partner->solutionCategory?->name_en ?? 'General / All' }}
                            </td>
                            <td>
                                <span class="admin-badge {{ $partner->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $partner->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('admin.partners.toggle', $partner) }}" method="POST" class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="{{ $partner->is_active ? 'Hide Partner' : 'Show Partner' }}"
                                            aria-label="{{ $partner->is_active ? 'Hide Partner' : 'Show Partner' }}"
                                            class="admin-icon-btn"
                                        >
                                            <x-ui.icon :name="$partner->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                        </button>
                                    </form>
                                    <a
                                        href="{{ route('admin.partners.edit', $partner) }}"
                                        title="Edit Partner"
                                        aria-label="Edit Partner"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon name="pencil" class="w-4 h-4" />
                                    </a>
                                    <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" data-confirm="Delete {{ $partner->name }}?" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Delete Partner"
                                            aria-label="Delete Partner"
                                            class="admin-icon-btn admin-icon-btn-danger"
                                        >
                                            <x-ui.icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-slate-500">No partners added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
