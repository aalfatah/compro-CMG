@extends('layouts.admin')

@section('title', 'Project References')
@section('page-title', 'Project References & Portfolio')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Manage field project documentation, client references, and photo galleries.</p>
        <a href="{{ route('admin.projects.create') }}" class="admin-btn-primary">
            <x-ui.icon name="plus" class="w-4 h-4" />
            <span>Add Project Reference</span>
        </a>
    </div>

    <div class="admin-table-card">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th>Project</th>
                        <th>Category</th>
                        <th>Client / Year</th>
                        <th class="w-24">Status</th>
                        <th class="w-36 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td class="font-semibold text-navy text-center">{{ $project->sort_order }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-11 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                                        @if($project->cover_image_path)
                                            <img src="{{ asset($project->cover_image_path) }}" alt="{{ $project->title_en }}" class="w-full h-full object-cover">
                                        @else
                                            <x-ui.icon name="photo" class="w-4 h-4 text-slate-400" />
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-navy truncate max-w-xs">{{ $project->title_en }}</div>
                                        <div class="text-xs text-slate-500 font-mono truncate max-w-xs">/projects/{{ $project->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="admin-badge">{{ $project->category?->name_en ?? 'General' }}</span>
                            </td>
                            <td class="text-xs">
                                <div class="font-semibold text-navy">{{ $project->client_name ?: 'Enterprise Client' }}</div>
                                <div class="text-slate-500">{{ $project->location ?: 'Indonesia' }} • {{ $project->project_year ?: '-' }}</div>
                            </td>
                            <td>
                                <span class="admin-badge {{ $project->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $project->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a
                                        href="{{ route('projects.show', $project->slug) }}"
                                        target="_blank"
                                        title="View Public Page"
                                        aria-label="View Public Page"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon name="external-link" class="w-4 h-4" />
                                    </a>
                                    <form action="{{ route('admin.projects.toggle', $project) }}" method="POST" class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="{{ $project->is_active ? 'Hide Project' : 'Show Project' }}"
                                            aria-label="{{ $project->is_active ? 'Hide Project' : 'Show Project' }}"
                                            class="admin-icon-btn"
                                        >
                                            <x-ui.icon :name="$project->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                        </button>
                                    </form>
                                    <a
                                        href="{{ route('admin.projects.edit', $project) }}"
                                        title="Edit Project"
                                        aria-label="Edit Project"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon name="pencil" class="w-4 h-4" />
                                    </a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" data-confirm="Delete this project?" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Delete Project"
                                            aria-label="Delete Project"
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
                            <td colspan="6" class="py-10 text-center text-sm text-slate-500">No project references found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
