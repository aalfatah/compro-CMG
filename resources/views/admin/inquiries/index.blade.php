@extends('layouts.admin')

@section('title', 'Contact Inquiries')
@section('page-title', 'Contact Form Inquiries Inbox')

@section('content')
<div class="admin-table-card">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Sender</th>
                    <th>Subject / Interest</th>
                    <th class="w-28">Status</th>
                    <th class="w-24 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inq)
                    <tr>
                        <td class="text-xs text-slate-500 whitespace-nowrap">{{ $inq->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="font-bold text-navy">{{ $inq->name }}</div>
                            <div class="text-xs text-slate-500">{{ $inq->company_name ?: '-' }} • {{ $inq->email }}</div>
                        </td>
                        <td>
                            <div class="font-semibold text-navy">{{ $inq->subject }}</div>
                            @if($inq->solution_interest)
                                <span class="text-xs text-slate-500">{{ $inq->solution_interest }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="admin-badge {{ $inq->status === 'unread' ? 'admin-badge-unread' : ($inq->status === 'replied' ? 'admin-badge-active' : 'admin-badge-hidden') }}">
                                <span class="admin-badge-dot"></span>
                                {{ ucfirst($inq->status) }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a
                                    href="{{ route('admin.inquiries.show', $inq) }}"
                                    title="Read Inquiry"
                                    aria-label="Read Inquiry"
                                    class="admin-icon-btn"
                                >
                                    <x-ui.icon name="eye" class="w-4 h-4" />
                                </a>
                                <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" data-confirm="Delete this inquiry?" class="inline-flex">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        title="Delete Inquiry"
                                        aria-label="Delete Inquiry"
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
                        <td colspan="5" class="py-10 text-center text-sm text-slate-500">No inquiries yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inquiries->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $inquiries->links() }}</div>
    @endif
</div>
@endsection
