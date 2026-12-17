@extends('layouts.admin')

@section('title', 'Hero Slides')
@section('page-title', 'Homepage Hero Slides')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Manage hero banner slides, headlines, CTA links, and background visuals.</p>
        <a href="{{ route('admin.hero.create') }}" class="admin-btn-primary">
            <x-ui.icon name="plus" class="w-4 h-4" />
            <span>Add Hero Slide</span>
        </a>
    </div>

    <div class="admin-table-card">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th class="w-28">Preview</th>
                        <th>Headline (EN / ID)</th>
                        <th>Primary CTA</th>
                        <th class="w-24">Status</th>
                        <th class="w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slides as $slide)
                        <tr>
                            <td class="font-semibold text-navy text-center">{{ $slide->sort_order }}</td>
                            <td>
                                <div class="w-24 h-14 rounded-lg bg-navy overflow-hidden border border-slate-200 flex items-center justify-center">
                                    @if($slide->background_image_path)
                                        <img src="{{ asset($slide->background_image_path) }}" alt="{{ $slide->title_en }}" class="w-full h-full object-cover">
                                    @else
                                        <x-ui.icon name="photo" class="w-5 h-5 text-slate-400" />
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="font-bold text-navy">{{ $slide->title_en }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $slide->title_id }}</div>
                            </td>
                            <td class="text-xs">
                                <div class="font-semibold text-navy">{{ $slide->cta_label_en ?: '-' }}</div>
                                <div class="font-mono text-slate-500">{{ $slide->cta_url ?: '-' }}</div>
                            </td>
                            <td>
                                <span class="admin-badge {{ $slide->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $slide->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('admin.hero.toggle', $slide) }}" method="POST" class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="{{ $slide->is_active ? 'Hide Slide' : 'Activate Slide' }}"
                                            aria-label="{{ $slide->is_active ? 'Hide Slide' : 'Activate Slide' }}"
                                            class="admin-icon-btn"
                                        >
                                            <x-ui.icon :name="$slide->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                        </button>
                                    </form>
                                    <a
                                        href="{{ route('admin.hero.edit', $slide) }}"
                                        title="Edit Hero Slide"
                                        aria-label="Edit Hero Slide"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon name="pencil" class="w-4 h-4" />
                                    </a>
                                    <form action="{{ route('admin.hero.destroy', $slide) }}" method="POST" data-confirm="Delete this hero slide?" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Delete Hero Slide"
                                            aria-label="Delete Hero Slide"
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
                            <td colspan="6" class="py-10 text-center text-sm text-slate-500">No hero slides found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
