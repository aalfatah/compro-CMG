@extends('layouts.admin')

@section('title', 'Change Password')
@section('page-title', 'Security & Password')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm">
    <h2 class="text-lg font-bold text-navy mb-1">Update Administrator Password</h2>
    <p class="text-xs text-slate-500 mb-6">Use at least 8 characters with uppercase, lowercase, and numbers.</p>

    <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="admin-label">Current Password</label>
            <input id="current_password" name="current_password" type="password" required class="admin-input">
        </div>
        <div>
            <label for="password" class="admin-label">New Password</label>
            <input id="password" name="password" type="password" required class="admin-input">
        </div>
        <div>
            <label for="password_confirmation" class="admin-label">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="admin-input">
        </div>

        <button type="submit" class="admin-btn-primary">
            <x-ui.icon name="lock" class="w-4 h-4" />
            <span>Save New Password</span>
        </button>
    </form>
</div>
@endsection
