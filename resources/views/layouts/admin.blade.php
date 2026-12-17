<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        try {
            if (window.localStorage.getItem('cmg_admin_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('admin-sidebar-collapsed');
            }
        } catch (e) {}
    </script>
    <link rel="icon" type="image/png" href="{{ asset($siteSettings->favicon_path ?? 'assets/frontend/images/brand/cmg-favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom/cmg-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
    <script src="{{ asset('assets/frontend/js/vendor/tailwind.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom/tailwind.config.js') }}"></script>
    <title>@yield('title', 'CMS Admin') | {{ $siteSettings->company_name ?? 'PT Citra Media Group' }}</title>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex">
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 bg-navy/50 backdrop-blur-[1px] opacity-0 pointer-events-none transition-opacity duration-200 lg:hidden"></div>

    @include('partials.admin.sidebar')

    <div id="admin-main-wrapper" class="flex-1 flex flex-col min-w-0">
        @include('partials.admin.topbar')

        <main class="flex-1 p-5 md:p-8 max-w-7xl w-full mx-auto">
            @include('partials.admin.flash-alerts')
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/admin/js/admin.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
