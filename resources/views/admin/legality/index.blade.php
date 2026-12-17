@extends('layouts.admin')

@section('title', 'Company Legality & KBLI')
@section('page-title', 'Company Legality, Deeds, Board & KBLI 2020')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Manage official registration numbers (AHU, NIB, NPWP), Notarial Deeds, Governance, and KBLI 2020 scopes.</p>
        <a href="{{ route('admin.legality.create') }}" class="admin-btn-primary">
            <x-ui.icon name="plus" class="w-4 h-4" />
            <span>Add Legality / KBLI Record</span>
        </a>
    </div>

    <div class="admin-table-card">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th class="w-36">Category</th>
                        <th>Code / Number</th>
                        <th>Title (EN)</th>
                        <th class="w-24">Status</th>
                        <th class="w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($legalities as $item)
                        <tr>
                            <td class="font-semibold text-navy text-center">{{ $item->sort_order }}</td>
                            <td>
                                <span class="admin-badge uppercase font-semibold">{{ str_replace('_', ' ', $item->category) }}</span>
                            </td>
                            <td class="font-mono text-xs font-bold text-navy whitespace-nowrap">{{ $item->code_or_number }}</td>
                            <td class="font-semibold text-navy">{{ $item->title_en }}</td>
                            <td>
                                <span class="admin-badge {{ $item->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $item->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('admin.legality.toggle', $item) }}" method="POST" class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="{{ $item->is_active ? 'Hide Record' : 'Activate Record' }}"
                                            aria-label="{{ $item->is_active ? 'Hide Record' : 'Activate Record' }}"
                                            class="admin-icon-btn"
                                        >
                                            <x-ui.icon :name="$item->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                        </button>
                                    </form>
                                    <a
                                        href="{{ route('admin.legality.edit', $item) }}"
                                        title="Edit Record"
                                        aria-label="Edit Record"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon name="pencil" class="w-4 h-4" />
                                    </a>
                                    <form action="{{ route('admin.legality.destroy', $item) }}" method="POST" data-confirm="Delete this record?" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Delete Record"
                                            aria-label="Delete Record"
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
@endsection
