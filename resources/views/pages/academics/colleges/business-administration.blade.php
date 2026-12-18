@extends('layouts.app')

@section('title', 'College of Business Administration - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it (including its spelling and spacing).
    $vision = 'The Bachelor of Science in Business Administration (BSBA) program of Lyceum of Alabang aims to be the prime business education provider that produces graduates who are well-equipped with the skills and knowledge needed to excel in today’s dynamic local and global business environment.';

    $mission = 'Our mission is to empower our students to become ethical and innovative leaders who are capable of making a positive impact on their organizations and communities. We strive to provide our graduates with the skills, knowledge, and mindset necessary to adapt to changing business landscapes, navigate complex challenges, and create value for their stakeholders.';

    $contacts = [
        ['name' => 'DR. ROLLY MENDOZA', 'role' => 'Dean, Business Administration', 'email' => 'rolly.mendoza.college@lyceumalabang.edu.ph'],
        ['name' => 'MA. MARLA B. MALANOG, MBA', 'role' => 'Program Chair, BSBA', 'email' => 'marla_bme@lyceumalabang.edu.ph'],
    ];

    // No link was supplied for this page, so it is shown as text only.
    $social = [
        'name' => 'College of Business Administration Student Association- Lyceum of Alabang ',
    ];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN BUSINESS ADMINISTRATION ',
            'numbered' => false, // the supplied lists carry no numbers
            'parts' => [
                [
                    'heading' => 'Program Educational Objectives (PEOs)',
                    'intro' => 'Three to five years after graduation, the BS in Business Administration Major in Human Resources Development and Management alumni shall:',
                    'items' => [
                        'have career progression in their field of specialization;',
                        'demonstrate globally competitive skills and Lycean values; and',
                        'engage in community and/or national development.',
                    ],
                ],
                [
                    'heading' => 'Program Intended Learning Outcomes (PILOs)',
                    'intro' => 'At the completion of the BS in Business Administration Major in Marketing Management program, the students are expected to:',
                    'items' => [
                        'Demonstrate broad and coherent knowledge and understanding of business principles, theories, and practices across functional areas of management.',
                        'Use information and communication technology (ICT) and other business-related software to support operations and decision-making.',
                        'Communicate effectively in both oral and written forms in diverse business contexts.',
                        'Employ ethical reasoning, integrity, and social responsibility in business decisions and practices.',
                        'Analyze business environments and opportunities, considering both local and international perspectives.',
                        'Apply analytical and problem-solving skills in addressing organizational and business-related issues.',
                        'Conduct business research and demonstrate commitment to continuous professional and personal development.',
                        'Apply marketing principles, tools, and strategies in developing, implementing, and evaluating marketing plans to create value for customers and organizations.',
                    ],
                ],
                [
                    'heading' => 'Program Intended Learning Outcomes (PILOs)',
                    'intro' => 'At the completion of the BS in Business Administration Major in Financial Management program, the students are expected to:',
                    'items' => [
                        'Demonstrate broad and coherent knowledge and understanding of business principles, theories, and practices across functional areas of management.',
                        'Use information and communication technology (ICT) and other business-related software to support operations and decision-making.',
                        'Communicate effectively in both oral and written forms in diverse business contexts.',
                        'Employ ethical reasoning, integrity, and social responsibility in business decisions and practices.',
                        'Analyze business environments and opportunities, considering both local and international perspectives.',
                        'Apply analytical and problem-solving skills in addressing organizational and business-related issues.',
                        'Conduct business research and demonstrate commitment to continuous professional and personal development.',
                        'Utilize financial theories, tools, and techniques in managing financial resources, investments, and risks for sound decision-making.',
                    ],
                ],
                [
                    'heading' => 'Program Intended Learning Outcomes (PILOs)',
                    'intro' => 'At the completion of the BS in Business Administration Major in Human Resources Development and Management program, the students are expected to:',
                    'items' => [
                        'Demonstrate broad and coherent knowledge and understanding of business principles, theories, and practices across functional areas of management.',
                        'Use information and communication technology (ICT) and other business-related software to support operations and decision-making.',
                        'Communicate effectively in both oral and written forms in diverse business contexts.',
                        'Employ ethical reasoning, integrity, and social responsibility in business decisions and practices.',
                        'Analyze business environments and opportunities, considering both local and international perspectives.',
                        'Apply analytical and problem-solving skills in addressing organizational and business-related issues.',
                        'Integrate human resource management concepts and practices in workforce planning, talent development, and organizational performance improvement.',
                    ],
                ],
            ],
        ],
    ];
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
