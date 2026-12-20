@extends('layouts.app')

@section('title', 'College of Criminal Justice - Lyceum of Alabang')

@php
    // Page content: resources/data/colleges/criminal-justice.php
    extract(require resource_path('data/colleges/criminal-justice.php'));
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF CRIMINAL JUSTICE"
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
            @if ($socials)
                <div class="grid max-w-2xl gap-3">
                    @foreach ($socials as $name)
                        <x-academics.social :name="$name" />
                    @endforeach
                </div>
            @endif
        </x-academics.section>

        <x-academics.section id="programs" title="PROGRAMS" icon="programs">
            <div class="space-y-8">
                @foreach ($programs as $program)
                    <x-academics.program :program="$program" />
                @endforeach
            </div>
        </x-academics.section>
    </x-academics.department>
@endsection
