<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="antialiased">
<head>
    @include('partials.frontend.head-meta')
    @stack('head')
</head>
<body class="overflow-x-hidden bg-white text-grey-800">
    @if(!empty($siteSettings->show_preloader))
        @include('partials.frontend.preloader')
    @endif

    @include('partials.frontend.navbar', ['solidHeader' => $solidHeader ?? false])

    <main class="page min-h-screen {{ $mainClass ?? '' }}">
        @yield('content')
    </main>

    @include('partials.frontend.modal')
    @include('partials.frontend.footer')
    @include('partials.frontend.scripts')
    @stack('scripts')
</body>
</html>
