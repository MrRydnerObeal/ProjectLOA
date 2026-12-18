@extends('layouts.app')

@section('title', 'College of Accountancy - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it (including its spelling).
    $vision = 'To be a leading center of excellence in accountancy education in the Philippines, fostering innovation, integrity and global competitiveness in the accounting profession.';

    $mission = 'Our mission is to provide high-quality, practical, and ethically grounded education in accountancy. We aim to equip students with the technical skills, critical thinking, and professional values necessary to excel in the global accounting landscape and contribute to the sustainable development of businesses and societies.';

    $contacts = [
        ['name' => 'ATTY. JOHN TITAN', 'role' => 'Dean, Accountancy', 'email' => 'att.johntitan@titanlaw.ph/ jtitan888@yahoo.com'],
        ['name' => 'MR. CESAR V. RAMIREZ, CPA', 'role' => 'Program Chair, BSA', 'email' => 'cesar_bme@lyceumalabang.edu.ph'],
    ];

    // No link was supplied for this page, so it is shown as text only.
    $social = [
        'name' => 'JPIA – Lyceum of Alabang (Official)',
    ];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN ACCOUNTANCY',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Accountancy alumni shall:',
            'peos' => [
                'have career progression in their field of specialization;',
                'demonstrate globally competitive skills and Lycean values; and',
                'engage in community and/or national development.',
            ],
            'piloIntro' => 'At the completion of the BS in Accountancy program, the students are expected to:',
            'pilos' => [
                'Comprehensive knowledge and technical proficiency in financial accounting, cost accounting, taxation, accounting information systems, and management control to analyze and resolve complex business problems from both global and strategic perspectives.',
                'Conduct independent accounting research by critically reviewing relevant literature and applying appropriate accounting theories and methodologies to contribute to the body of knowledge.',
                'Leverage technology to capture financial and non-financial data, generate insightful reports, and make informed business decisions.',
                'Apply accounting knowledge and skills to successfully meet the requirements of professional licensure examinations and certifications.',
                'Exhibit a strong commitment to ethical practice, corporate citizenship, and social responsibility in all aspects of professional accounting.',
                'Consider the general requirements for disclosure and sustainability of related financial information and impact of climate changes in all aspects of the accounting profession.',
            ],
        ],
    ];
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF ACCOUNTANCY"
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
