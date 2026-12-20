@extends('layouts.app')

@section('title', 'College of Business Administration - Lyceum of Alabang')

@php
    // Page content: resources/data/colleges/business-administration.php
    extract(require resource_path('data/colleges/business-administration.php'));
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF BUSINESS ADMINISTRATION"
        :sections="['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS']">

        <x-academics.section id="vision" title="VISION" icon="vision">
            <x-academics.statement :text="$vision" />
        </x-academics.section>

        <x-academics.section id="mission" title="MISSION" icon="mission">
            <x-academics.statement :text="$mission" />
        </x-academics.section>

        <x-academics.section id="contact" title="CONTACT DETAILS" icon="contact">
            <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc" />
        </x-academics.section>

        <x-academics.section id="social" title="SOCIAL MEDIA PAGE" icon="social">
            <x-academics.social :name="$social['name']" />
        </x-academics.section>

        <x-academics.section id="programs" title="PROGRAMS" icon="programs">
            @foreach ($programs as $program)
                <x-academics.program :program="$program" />
            @endforeach
        </x-academics.section>
    </x-academics.department>
@endsection
