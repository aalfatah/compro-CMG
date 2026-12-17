@props(['name' => 'cpu'])

@php
    $customClasses = (string) $attributes->get('class', '');
    $defaultSize = preg_match('/\b(w-|h-|size-)/', $customClasses) ? '' : 'w-4 h-4';
@endphp

<svg
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.75"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    {{ $attributes->merge(['class' => trim('inline-block shrink-0 ' . $defaultSize)]) }}
>{!! \App\Core\Support\SvgIcons::innerPaths($name) !!}</svg>
