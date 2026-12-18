@extends('layouts.app')

@section('title', 'College of Customs Administration - Lyceum of Alabang')

@php
    // Page content. Keep the wording exactly as the department supplied it (including its spelling and punctuation).
    $vision = 'Bachelor of Science in Customs Administration-Lyceum of Alabang envisions to produce ethically and socially Filipino broker professionals whose skills and competence are in compliance with the International standards and best customs practice.';

    $mission = 'To offer an essential course that is needed in the growth of the country’s economy with the help of the competent and experienced Filipino Licensed Customs Brokers Professors, high-end facilities, and a recognized industry-based program in the Lyceum Alabang.';

    $contacts = [
        ['name' => 'DR. ANTHONY A. CRISTOBAL', 'role' => 'Dean, Customs Administration', 'email' => 'anthony_bme@lyceumalabang.edu.ph'],
        ['name' => 'MS. JONALYN BONCOLMO', 'role' => 'Program Chair, BSCA', 'email' => 'jonalyn@lyceumalabang.edu.ph'],
    ];

    // No link was supplied for this page, so it is shown as text only.
    $socials = [
        'Loa – BSBA',
    ];

    $programs = [
        [
            'name' => 'BACHELOR OF SCIENCE IN CUSTOMS ADMINISTRATION',
            'numbered' => false, // the supplied lists carry no numbers
            'peoIntro' => 'Three to five years after graduation, the BS in Customs Administration alumni shall:',
            'peos' => [
                'have career progression in their field of specialization;',
                'demonstrate globally competitive skills and Lycean values; and',
                'engage in community and/or national development.',
            ],
            'piloIntro' => 'At the completion of the BS in Customs Administration program, the students are expected to:',
            'pilos' => [
                'Articulate the provisions of tariff and customs laws, rules and regulations, as well as international trade laws and agreements.',
                'Perform the different customs valuation and classification concepts and application systems, techniques and remedies.',
                'Detect and prevent fraud in the area occupation',
                'Apply disaster management and risk reduction approaches',
                'Demonstrate self-confidence in dealing with clients, fellow professionals and various government agencies.',
                'Innovate supply chain and risk management approaches and methodologies.',
                'Demonstrate technological proficiency in the workplace.',
                'Introduce new ideas for the improvement of the practice of the profession as customs broker and as a supply chain practitioner.',
                'Preserve and promote “Filipino historical and cultural heritage” (based on RA 7722)',
            ],
        ],
    ];
@endphp

@section('content')
    {{-- No seal in the banner until the college has its own logo. --}}
    <x-academics.department title="COLLEGE OF CUSTOMS ADMINISTRATION"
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
