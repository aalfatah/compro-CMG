<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset($siteSettings->favicon_path ?? 'assets/frontend/images/brand/cmg-favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom/cmg-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
    <script src="{{ asset('assets/frontend/js/vendor/tailwind.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom/tailwind.config.js') }}"></script>
    <title>@yield('title', 'Admin Login') | {{ $siteSettings->company_name ?? 'PT Citra Media Group' }}</title>
</head>
<body class="min-h-screen bg-navy flex items-center justify-center p-6">
    @yield('content')
</body>
</html>
