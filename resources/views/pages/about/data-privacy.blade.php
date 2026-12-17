@extends('layouts.app')

@section('title', 'Data Privacy - Lyceum of Alabang')

@php
    // TODO content: replace with the school's official privacy notice, approved by its Data Protection Officer.
    $sections = [
        'What information we collect' => 'List the personal data the school collects from students, parents, employees and visitors.',
        'How we use your information' => 'Explain why the data is collected and how it is used.',
        'How we protect your information' => 'Describe how the data is stored and kept safe.',
        'Who we share it with' => 'List who the data may be shared with, and when.',
        'Your rights' => 'Explain the rights of data subjects under the Data Privacy Act of 2012 (Republic Act No. 10173).',
        'Contact our Data Protection Officer' => 'Give the name, email and office of the Data Protection Officer.',
    ];
@endphp

@section('content')
    <x-page-header module="About Us" title="Data Privacy" intro="How Lyceum of Alabang collects, uses and protects your personal information." />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[16rem_1fr]">
        <nav aria-label="On this page" class="lg:sticky lg:top-6 lg:self-start">
            <p class="text-sm font-semibold uppercase tracking-wider text-slate-500">On this page</p>
            <ul class="mt-3 space-y-2 text-sm">
                @foreach (array_keys($sections) as $heading)
                    <li><a href="#privacy-{{ $loop->iteration }}" class="text-indigo-800 hover:underline">{{ $heading }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="space-y-10">
            @foreach ($sections as $heading => $text)
                <section id="privacy-{{ $loop->iteration }}" class="scroll-mt-6">
                    <h2 class="text-xl font-bold text-slate-900">{{ $loop->iteration }}. {{ $heading }}</h2>
                    <p class="mt-3 leading-relaxed text-slate-700">{{ $text }}</p>
                </section>
            @endforeach
        </div>
    </section>
@endsection
