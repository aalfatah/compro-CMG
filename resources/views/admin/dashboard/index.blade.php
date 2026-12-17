@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'CMS Dashboard & Homepage Sections')

@section('content')
<div class="space-y-8">
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Solutions</span>
                <div class="text-2xl font-bold text-navy mt-1">{{ $stats['solutions'] }}</div>
                <p class="text-xs text-slate-500 mt-1">{{ $stats['categories'] }} categories</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                <x-ui.icon name="bulb" class="w-5 h-5" />
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Projects</span>
                <div class="text-2xl font-bold text-navy mt-1">{{ $stats['projects'] }}</div>
                <p class="text-xs text-slate-500 mt-1">Portfolio references</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                <x-ui.icon name="briefcase" class="w-5 h-5" />
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Partners & Brands</span>
                <div class="text-2xl font-bold text-navy mt-1">{{ $stats['partners'] }}</div>
                <p class="text-xs text-slate-500 mt-1">{{ $stats['legalities'] }} legality / KBLI items</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                <x-ui.icon name="users-group" class="w-5 h-5" />
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Unread Inquiries</span>
                <div class="text-2xl font-bold text-navy mt-1 flex items-center gap-2">
                    <span>{{ $stats['unread_inquiries'] }}</span>
                    @if($stats['unread_inquiries'] > 0)
                        <span class="w-2 h-2 rounded-full bg-gold"></span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">{{ $stats['total_inquiries'] }} total messages</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                <x-ui.icon name="mail" class="w-5 h-5" />
            </span>
        </div>
    </div>

    {{-- Homepage Section Visibility & Ordering Table --}}
    <div class="admin-table-card">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-navy">Homepage Section Visibility & Ordering</h2>
                <p class="text-xs text-slate-500 mt-0.5">Configure bilingual headings, ordering, and public visibility for each homepage section.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-20">Order</th>
                        <th class="w-36">Section</th>
                        <th>Eyebrow (EN / ID)</th>
                        <th>Title (EN / ID)</th>
                        <th>Subtitle (EN / ID)</th>
                        <th class="w-24">Status</th>
                        <th class="w-24 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sections as $section)
                        @php $formId = 'section-update-' . $section->id; @endphp
                        <tr>
                            <td>
                                <input form="{{ $formId }}" type="number" name="sort_order" value="{{ $section->sort_order }}" required class="admin-input admin-input-compact w-16 text-center font-semibold">
                            </td>
                            <td>
                                <span class="admin-badge font-mono uppercase">{{ $section->section_key }}</span>
                            </td>
                            <td>
                                <div class="space-y-1.5 min-w-[150px]">
                                    <input form="{{ $formId }}" type="text" name="eyebrow_en" value="{{ $section->eyebrow_en }}" placeholder="Eyebrow EN" class="admin-input admin-input-compact">
                                    <input form="{{ $formId }}" type="text" name="eyebrow_id" value="{{ $section->eyebrow_id }}" placeholder="Eyebrow ID" class="admin-input admin-input-compact">
                                </div>
                            </td>
                            <td>
                                <div class="space-y-1.5 min-w-[200px]">
                                    <input form="{{ $formId }}" type="text" name="title_en" value="{{ $section->title_en }}" required placeholder="Title EN" class="admin-input admin-input-compact font-semibold">
                                    <input form="{{ $formId }}" type="text" name="title_id" value="{{ $section->title_id }}" required placeholder="Title ID" class="admin-input admin-input-compact">
                                </div>
                            </td>
                            <td>
                                <div class="space-y-1.5 min-w-[220px]">
                                    <input form="{{ $formId }}" type="text" name="subtitle_en" value="{{ $section->subtitle_en }}" placeholder="Subtitle EN" class="admin-input admin-input-compact">
                                    <input form="{{ $formId }}" type="text" name="subtitle_id" value="{{ $section->subtitle_id }}" placeholder="Subtitle ID" class="admin-input admin-input-compact">
                                </div>
                            </td>
                            <td>
                                <span class="admin-badge {{ $section->is_active ? 'admin-badge-active' : 'admin-badge-hidden' }}">
                                    <span class="admin-badge-dot"></span>
                                    {{ $section->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        form="section-toggle-{{ $section->id }}"
                                        type="submit"
                                        title="{{ $section->is_active ? 'Hide Section' : 'Show Section' }}"
                                        aria-label="{{ $section->is_active ? 'Hide Section' : 'Show Section' }}"
                                        class="admin-icon-btn"
                                    >
                                        <x-ui.icon :name="$section->is_active ? 'eye' : 'eye-off'" class="w-4 h-4" />
                                    </button>
                                    <button
                                        form="{{ $formId }}"
                                        type="submit"
                                        title="Save Section"
                                        aria-label="Save Section"
                                        class="admin-icon-btn admin-icon-btn-primary"
                                    >
                                        <x-ui.icon name="device-floppy" class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="hidden" aria-hidden="true">
            @foreach($sections as $section)
                <form id="section-update-{{ $section->id }}" action="{{ route('admin.sections.update', $section) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_active" value="{{ $section->is_active ? 1 : 0 }}">
                </form>
                <form id="section-toggle-{{ $section->id }}" action="{{ route('admin.sections.toggle', $section) }}" method="POST">
                    @csrf
                    @method('PATCH')
                </form>
            @endforeach
        </div>
    </div>

    {{-- Recent Inquiries Table --}}
    <div class="admin-table-card">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-navy">Recent Contact Inquiries</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-navy hover:underline">
                <span>Open Inbox</span>
                <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentInquiries as $inq)
                        <tr>
                            <td class="text-xs text-slate-500 whitespace-nowrap">{{ $inq->created_at->diffForHumans() }}</td>
                            <td>
                                <div class="font-semibold text-navy">{{ $inq->name }}</div>
                                <div class="text-xs text-slate-500">{{ $inq->email }}</div>
                            </td>
                            <td class="font-medium text-navy">{{ $inq->subject }}</td>
                            <td>
                                <span class="admin-badge {{ $inq->status === 'unread' ? 'admin-badge-unread' : 'admin-badge-active' }}">
                                    {{ ucfirst($inq->status) }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.inquiries.show', $inq) }}" title="View Inquiry" aria-label="View Inquiry" class="admin-icon-btn">
                                    <x-ui.icon name="eye" class="w-4 h-4" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-slate-500">No contact inquiries received yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
