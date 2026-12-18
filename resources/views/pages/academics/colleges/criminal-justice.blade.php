@extends('layouts.app')

@section('title', 'College of Criminal Justice - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    // Vision and Mission were supplied as "." only, and the social media page was left empty: shown as supplied until the department sends them.
    $vision = '.';

    $mission = '.';

    $contacts = [
        ['name' => 'DR. CAMILLE FRANCISCO ', 'role' => 'Dean, Criminal Justice', 'email' => 'camillef_crim@lyceumalabang.edu.ph'],
    ];

    $socials = [];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN CRIMINOLOGY',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Criminology alumni shall:',
            'peos' => [
                'have career progression in their field of specialization;',
                'demonstrate globally competitive skills and Lycean values; and',
                'engage in community and/or national development.',
            ],
            'piloIntro' => 'At the completion of the BS in Criminology program, the students are expected to:',
            'pilos' => [
                'Conduct criminological research on crimes, crime causation, deviant behavior, victims, and offenders utilizing appropriate methodologies and theoretical frameworks.',
                'Internalize and uphold human rights and promote victim welfare in all facets of criminal justice practice.',
                'Demonstrate broad knowledge and professional competence in law enforcement administration, public safety, and criminal justice practice.',
                'Utilize the principles and techniques of criminalistics and forensic science in the detection, investigation, and resolution of crimes.',
                'Apply the principles of criminal law, rules on evidence, and criminal procedure in the performance of duties within the justice system.',
                'Ensure the welfare, rehabilitation, and reintegration of offenders into the community by implementing restorative justice and correctional programs.',
            ],
        ],
    ];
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
