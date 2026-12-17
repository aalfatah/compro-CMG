@php
    $pageTitle = $metaTitle ?? ($siteSettings->translated('meta_title') ?: $siteSettings->company_name);
    $pageDescription = $metaDescription ?? ($siteSettings->translated('meta_description') ?: $siteSettings->translated('tagline'));
    $faviconUrl = asset($siteSettings->favicon_path ?: 'assets/frontend/images/brand/cmg-favicon.png');
    $ogImageUrl = asset($siteSettings->og_image_path ?: 'assets/frontend/images/brand/cmg-og.jpg');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="icon" type="image/png" href="{{ $faviconUrl }}">
<link rel="apple-touch-icon" href="{{ $faviconUrl }}">

<link rel="preload" as="font" href="{{ asset('assets/frontend/fonts/PlusJakartaSans%5Bwght%5D.woff2') }}" type="font/woff2" crossorigin="anonymous">
<link rel="preload" as="font" href="{{ asset('assets/frontend/fonts/PlusJakartaSans-Italic%5Bwght%5D.woff2') }}" type="font/woff2" crossorigin="anonymous">

<link rel="stylesheet" href="{{ asset('assets/frontend/css/custom/cmg-theme.css') }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/swiper-lite.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/tabler-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/aos.min.css') }}">

@if(!empty($siteSettings->ga_measurement_id))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ e($siteSettings->ga_measurement_id) }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($siteSettings->ga_measurement_id));
    </script>
@endif

<script src="{{ asset('assets/frontend/js/vendor/tailwind.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/custom/tailwind.config.js') }}"></script>
<script src="{{ asset('assets/frontend/js/vendor/loadjs.min.js') }}" defer></script>
<script src="{{ asset('assets/frontend/js/vendor/aos.min.js') }}" defer></script>

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
@if(!empty($siteSettings->meta_keywords))
    <meta name="keywords" content="{{ $siteSettings->meta_keywords }}">
@endif
<meta name="robots" content="index, follow">
<meta name="author" content="{{ $siteSettings->company_name }}">

<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:image" content="{{ $ogImageUrl }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $ogImageUrl }}">

<link rel="canonical" href="{{ url()->current() }}">
