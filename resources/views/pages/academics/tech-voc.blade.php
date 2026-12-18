@extends('layouts.app')

@section('title', 'Tech-Voc - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    $vision = 'Lyceum of Alabang envisions becoming one of the nation’s leading educational institutions involved in the pursuit of the advancement of knowledge, skills and values for personal, community and national development and produce globally competitive, skilled and morally upright graduates.';

    $mission = 'Lyceum of Alabang shall provide world-class education and training through competent personnel, high-end facilities, advance technology and equipment. accredited industry-based programs. It will provide a learning environment that develops practical skills and 21st century competencies and build strong partnerships with industry and community.';

    $contacts = [
        ['name' => 'MS. EVELLA M. ARIAS', 'role' => 'Administrator- Technology Department'],
        ['name' => 'MS. ABIGAEL D. GUDA', 'role' => 'Registrar- Technology Department'],
        ['name' => 'MR. MELVIN DELOS REYES', 'role' => 'AC Processing Officer'],
    ];

    $social = [
        'name' => 'TESDA Lyceum of Alabang',
        'url' => 'https://www.facebook.com/profile.php?id=100083313312165',
    ];

@endphp

@section('content')
    <x-academics.department title="TECHNICAL-VOCATIONAL EDUCATION DEPARTMENT" logo
        :sections="['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE']">

        <x-academics.section id="vision" title="VISION" icon="vision">
            <x-academics.statement :text="$vision" />
        </x-academics.section>

        <x-academics.section id="mission" title="MISSION" icon="mission">
            <x-academics.statement :text="$mission" />
        </x-academics.section>

        <x-academics.section id="contact" title="CONTACT DETAILS" icon="contact">
            <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc 148 | 146" />
        </x-academics.section>

        <x-academics.section id="social" title="SOCIAL MEDIA PAGE" icon="social">
            <x-academics.social :name="$social['name']" :url="$social['url']" show-url />
        </x-academics.section>
    </x-academics.department>
@endsection
