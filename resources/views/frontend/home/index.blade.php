@extends('layouts.frontend', [
    'solidHeader' => false,
    'mainClass' => 'home-page',
])

@section('content')
    @php
        $partialMap = [
            'hero' => 'frontend.hero.section',
            'about' => 'frontend.about.section',
            'vision_mission' => 'frontend.vision-mission.section',
            'solutions' => 'frontend.solutions.section',
            'projects' => 'frontend.projects.section',
            'legality' => 'frontend.legality.section',
            'partners' => 'frontend.partners.section',
            'contact' => 'frontend.contact.section',
        ];
    @endphp

    @foreach($sections as $key => $sectionConfig)
        @if(isset($partialMap[$key]))
            @include($partialMap[$key], ['section' => $sectionConfig])
        @endif
    @endforeach
@endsection
