@extends('layouts.admin')

@section('title', 'View Inquiry')
@section('page-title', 'Inquiry Details')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
        <div>
            <span class="text-xs text-slate-400">{{ $inquiry->created_at->format('d M Y, H:i') }} WIB</span>
            <h2 class="text-xl font-bold text-navy mt-1">{{ $inquiry->subject }}</h2>
            @if($inquiry->solution_interest)
                <span class="admin-badge mt-2">{{ $inquiry->solution_interest }}</span>
            @endif
        </div>
        <form action="{{ route('admin.inquiries.status', $inquiry) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status" class="admin-input admin-input-compact w-32">
                <option value="unread" @selected($inquiry->status === 'unread')>Unread</option>
                <option value="read" @selected($inquiry->status === 'read')>Read</option>
                <option value="replied" @selected($inquiry->status === 'replied')>Replied</option>
            </select>
            <button type="submit" class="admin-btn-primary">
                <x-ui.icon name="device-floppy" class="w-4 h-4" />
                <span>Update</span>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-slate-50 rounded-xl p-4 border border-slate-200">
        <div><strong class="text-navy">Sender:</strong> {{ $inquiry->name }}</div>
        <div><strong class="text-navy">Company:</strong> {{ $inquiry->company_name ?: '-' }}</div>
        <div><strong class="text-navy">Email:</strong> <a href="mailto:{{ $inquiry->email }}" class="text-navy underline">{{ $inquiry->email }}</a></div>
        <div><strong class="text-navy">Phone:</strong> {{ $inquiry->phone ?: '-' }}</div>
    </div>

    <div class="rounded-xl border border-slate-200 p-5 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
        {{ $inquiry->message }}
    </div>

    <div class="flex justify-between items-center pt-2">
        <a href="{{ route('admin.inquiries.index') }}" class="admin-btn-secondary">
            <x-ui.icon name="arrow-left" class="w-4 h-4" />
            <span>Back to Inbox</span>
        </a>
        <a href="mailto:{{ $inquiry->email }}?subject={{ urlencode('Re: ' . $inquiry->subject) }}" class="admin-btn-primary">
            <x-ui.icon name="mail" class="w-4 h-4" />
            <span>Reply via Email</span>
        </a>
    </div>
</div>
@endsection
