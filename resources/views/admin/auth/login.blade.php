@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 border border-slate-200">
    <div class="text-center mb-7">
        <img
            src="{{ asset($siteSettings->logo_dark_path ?? 'assets/frontend/images/brand/cmg-logo-dark.png') }}"
            alt="{{ $siteSettings->company_name ?? 'PT Citra Media Group' }}"
            class="h-12 mx-auto object-contain mb-4"
        >
        <h1 class="text-xl font-bold text-navy">CMS Administration Panel</h1>
        <p class="text-xs text-slate-500 mt-1">{{ $siteSettings->legal_name ?? 'PT. CITRA MEDIA TECHNOLOGY GROUPS' }}</p>
    </div>

    @include('partials.admin.flash-alerts')

    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="admin-label">Admin Email</label>
            <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" class="admin-input" placeholder="admin@citramedia.group">
        </div>

        <div>
            <label for="password" class="admin-label">Password</label>
            <input id="password" name="password" type="password" required class="admin-input" placeholder="••••••••">
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300">
            <span>Keep me signed in on this device</span>
        </label>

        <button type="submit" class="w-full rounded-xl bg-navy hover:bg-navy-light text-white font-bold py-3 text-sm transition shadow">
            Sign In to CMS
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-navy transition">
            <x-ui.icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>Back to Public Website</span>
        </a>
    </div>
</div>
@endsection
