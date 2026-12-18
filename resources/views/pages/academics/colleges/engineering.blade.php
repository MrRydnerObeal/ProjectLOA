@extends('layouts.app')

@section('title', 'College of Engineering - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it.
    $vision = 'College of Engineering at Lyceum of Alabang envisions to become one of the leading engineering education providers that enhances technical skills, knowledge, and values for personal, community, and national development.';

    $mission = 'College of Engineering at Lyceum of Alabang shall provide topnotch education and industry-standard training through competent personnel and high-end facilities.';

    $contacts = [
        ['name' => 'DR. BARTOLOME T. TANGUILIG III', 'role' => 'Dean, Engineering', 'email' => 'b.tanguilig.college@lyceumalabang.edu.ph'],
        ['name' => 'MR. CRISOSTOMO CALITINA ', 'role' => 'Program Head, BSCpE', 'email' => 'cris.calitina@lyceumalabang.edu.ph'],
        ['name' => 'MR. KRIS ANDREW BORERO', 'role' => 'Program Head, BSIE', 'email' => 'ka.borero.college@lyceumalabang.edu.ph'],
    ];

    $socials = [
        'Lyceum of Alabang College of Engineering Student Society',
    ];

    // Both programs were supplied with the same PEO items.
    $peos = [
        'have career progression in their field of specialization;',
        'demonstrate globally competitive skills and Lycean values; and',
        'engage in community and/or national development.',
    ];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN INDUSTRIAL ENGINEERING',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Industrial Engineering alumni shall:',
            'peos' => $peos,
            'piloIntro' => 'At the completion of the BS in Industrial Engineering program, the students are expected to:',
            'pilos' => [
                'Ability to apply knowledge of mathematics and science to solve complex engineering problems.',
                'Ability to design and conduct experiments, as well as to analyze and interpret data.',
                'Ability to function on multidisciplinary teams.',
                'Ability to identify, formulate, and solve complex engineering problems.',
                'Understanding of professional and ethical responsibility.',
                'Ability to communicate effectively.',
                'Broad education is necessary to understand the impact of engineering solutions in a global, economic, environmental, and societal context.',
                'Recognition of the need for, and an ability to engage in life-long learning.',
                'Knowledge of contemporary issues.',
                'Ability to use techniques, skills, and modern engineering tools necessary for engineering practice.',
                'Knowledge and understanding of engineering and management principles as a member and leader in a team, to manage projects and in multidisciplinary environments.',
            ],
        ],
        [
            'name' => 'BACHELOR OF SCIENCE IN COMPUTER ENGINEERING',
            'numbered' => false,
            'peoIntro' => 'Three to five years after graduation, the BS in Computer Programming Engineering alumni shall:',
            'peos' => $peos,
            'piloIntro' => 'At the completion of the BS in Computer Programming Engineering program, the students are expected to:',
            'pilos' => [
                'Graduates of professional institutions must demonstrate a service orientation in one’s profession.',
                'Graduates of college must participate in various types of employment, development activities, and public discourses, particularly in response to the needs of the communities one serves.',
                'Graduates of universities must participate in the generation of new knowledge or in research and development projects.',
                'Graduates of State Universities and Colleges must, in addition, have the competencies to support “national, regional and local development plans.” (RA 7722).',
                'Graduates of higher educational institutions must preserve and promote the Filipino historical and cultural heritage.',
            ],
        ],
    ];
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF ENGINEERING"
        :sections="['vision' => 'VISION', 'mission' => 'MISSION', 'contact' => 'CONTACT DETAILS', 'social' => 'SOCIAL MEDIA PAGE', 'programs' => 'PROGRAMS']">

        <x-academics.section id="vision" title="VISION" icon="vision">
            <x-academics.statement :text="$vision" />
        </x-academics.section>

        <x-academics.section id="mission" title="MISSION" icon="mission">
            <x-academics.statement :text="$mission" />
        </x-academics.section>

        <x-academics.section id="contact" title="CONTACT DETAILS" icon="contact">
            <x-academics.contacts :contacts="$contacts" tel="(02) 8856-9323 loc 138" />
        </x-academics.section>

        <x-academics.section id="social" title="SOCIAL MEDIA PAGE" icon="social">
            <div class="grid max-w-2xl gap-3">
                @foreach ($socials as $name)
                    <x-academics.social :name="$name" />
                @endforeach
            </div>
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
