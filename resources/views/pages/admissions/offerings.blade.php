@extends('layouts.about', ['module' => 'Admissions', 'pageTitle' => 'Program Offerings'])

@php
    // Official program list. Wording is copied exactly from the school's website: do not edit it.
    // A panel has either 'items' (one list) or 'groups' (a heading per college/centre, each with its own list).
    // List items are strings, or ['label' => ..., 'children' => [...]] to nest; 'strong' => true bolds a group label.
    $panels = [
        [
            'title' => 'Basic Education',
            'open' => true,
            'items' => [
                'Complete Elementary Program: Kindergarten to Grade 6',
                'Junior High School: Grade 7 to Grade 10',
                ['label' => 'Senior High School: Grade 11 to Grade 12', 'children' => [
                    ['label' => 'Academic Tracks:', 'strong' => true, 'children' => [
                        'Science, Technology, Engineering, and Mathematics (STEM) Strand',
                        'Accountancy, Business, and Management (ABM) Strand',
                        'Humanities and Social Sciences (HUMMS) Strand',
                        'General Academic Strand (GAS)',
                    ]],
                    ['label' => 'Technical-Vocational and Livelihood (TVL) Tracks:', 'strong' => true, 'children' => [
                        'Information and Communication Technology (ICT) Strand',
                        'Home Economics (HE) Strand',
                        'Industrial Arts (IA) Strand',
                    ]],
                ]],
            ],
        ],
        [
            'title' => 'Tertiary Education',
            'groups' => [
                'College of Arts and Sciences' => [
                    'Bachelor of Science in Psychology',
                ],
                'College of Business Management Education' => [
                    'Bachelor of Science in Accountancy',
                    'Bachelor of Science in Customs Administration',
                    ['label' => 'Bachelor of Science in Business Administration', 'children' => [
                        'Major in Marketing Management',
                        'Major in Financial Management',
                        'Major in Human Resource Development Management',
                    ]],
                ],
                'College of Criminal Justice' => [
                    'Bachelor of Science in Criminology',
                ],
                'College of Computer Studies' => [
                    'Bachelor of Science in Computer Science',
                    'Bachelor of Science in Information Technology',
                ],
                'College of Education' => [
                    'Bachelor of Elementary Education',
                    ['label' => 'Bachelor of Secondary Education', 'children' => [
                        'Major in English',
                        'Major in Filipino',
                        'Major in Mathematics',
                    ]],
                    ['label' => 'Bachelor of Technical Vocational for Teacher Education', 'children' => [
                        'Major in Automotive Technology',
                        'Major in Computer Programming',
                        'Major in Food Service Management',
                        'Major in Electronics Technology',
                        'Major in Welding and Fabrication',
                    ]],
                ],
                'College of Engineering' => [
                    'Bachelor of Science in Industrial Engineering',
                    'Bachelor of Science in Computer Engineering',
                ],
                'College of Law' => [
                    'Juris Doctor Program',
                ],
                'College of Real Estate Management' => [
                    'Bachelor of Science in Real Estate Management',
                ],
                'College of Tourism and Hospitality Management' => [
                    'Bachelor of Science in Tourism Management',
                    'Bachelor of Science in Hospitality Management',
                ],
            ],
        ],
        [
            'title' => 'Technical-Vocational Education',
            'groups' => [
                'Technology Education Program:' => [
                    'Diploma in Information and Communication Technology',
                    'Diploma in Hotel and Restaurant Services',
                ],
                'TESDA Accredited Training Center:' => [
                    'Trainers Methodology I',
                    'Cookery NC II',
                    'Carpentry NC II',
                    'Bookkeeping NC II',
                    'Computer System Servicing NC II',
                    'Electronic Products and Assembly Servicing NC II',
                    'Massage Therapy NC II',
                    'Housekeeping NC II',
                    'Bread and Pastry Production NC II',
                    'Food and Beverage Services NC II and NC III',
                    'Bartending NC II',
                    'Beauty Care NC II',
                    'Automotive NC I and NC II',
                ],
                'TESDA Assessment Center:' => [
                    'Trainers Methodology I',
                    'Scaffold Erection NC II',
                    'Cookery NC II',
                    'Carpentry NC II',
                    'Bookkeeping NC II',
                    'Computer System Servicing NC II',
                    'Electronic Products and Assembly Servicing NC II',
                    'Massage Therapy NC II',
                    'Housekeeping NC II',
                    'Bread and Pastry Production NC II',
                    'Food and Beverage Services NC II and NC III',
                    'Bartending NC II',
                    'Beauty Care NC II',
                    'Front Office Services NC II',
                    'Hairdressing NC II',
                    'Automotive NC I and NC II',
                    'Events Management NC III',
                ],
            ],
        ],
        [
            'title' => 'Extension Program',
            'items' => [
                'Professional Teaching Certificate Program (PTCP)',
            ],
        ],
    ];
@endphp

@section('about-content')
    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="flex items-center gap-3 text-xl font-bold text-indigo-950">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.26 10.15A50.6 50.6 0 0 0 2.66 15.4 60.4 60.4 0 0 1 12 20.9a60.4 60.4 0 0 1 9.34-5.5 50.6 50.6 0 0 0-1.6-5.25m-15.48 0a49.03 49.03 0 0 0-1.94-.94A59.9 59.9 0 0 1 12 3.49a59.9 59.9 0 0 1 10.4 5.72c-.66.31-1.3.62-1.94.94m-15.48 0A50.7 50.7 0 0 1 12 13.49a50.7 50.7 0 0 1 7.74-3.34M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.68A55.4 55.4 0 0 1 12 8.44m-7.01 10.29a5.97 5.97 0 0 0 1.76-4.24v-1.5" /></svg>
            </span>
            ACADEMIC PROGRAMS
        </h2>

        <div data-accordion class="mt-6 space-y-3">
            @foreach ($panels as $panel)
                @php $id = 'program-panel-' . $loop->index; @endphp
                <div data-accordion-item @if ($panel['open'] ?? false) data-open @endif
                    class="group overflow-hidden rounded-xl border border-l-4 border-slate-200 border-l-transparent transition-colors data-open:border-l-amber-400 data-open:shadow-sm">
                    <h3>
                        <button type="button" data-accordion-trigger id="{{ $id }}-button" aria-controls="{{ $id }}"
                            aria-expanded="{{ ($panel['open'] ?? false) ? 'true' : 'false' }}"
                            class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left font-semibold text-slate-800 transition-colors hover:bg-slate-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700 group-data-open:bg-indigo-50 group-data-open:text-indigo-950">
                            {{ $panel['title'] }}
                            <svg class="size-5 shrink-0 text-amber-600 transition-transform duration-300 group-data-open:rotate-180 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </h3>

                    {{-- Height animates by moving the grid row between 0fr and 1fr. --}}
                    <div data-accordion-panel id="{{ $id }}" role="region" aria-labelledby="{{ $id }}-button"
                        class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 ease-in-out group-data-open:grid-rows-[1fr] motion-reduce:transition-none">
                        <div class="min-h-0 overflow-hidden">
                            <div class="border-t border-slate-100 px-5 py-5">
                                @isset($panel['items'])
                                    <x-nested-list :items="$panel['items']" />
                                @endisset

                                @isset($panel['groups'])
                                    <div class="grid gap-x-8 gap-y-6 md:grid-cols-2">
                                        @foreach ($panel['groups'] as $heading => $items)
                                            {{-- Long TESDA lists span both columns and split into two inside. --}}
                                            <section class="{{ count($items) > 8 ? 'md:col-span-2' : '' }}">
                                                <h4 class="border-b border-amber-200 pb-1.5 font-bold text-indigo-950">{{ $heading }}</h4>
                                                <x-nested-list :items="$items" class="mt-3 {{ count($items) > 8 ? 'sm:columns-2 sm:gap-8 [&>li]:break-inside-avoid' : '' }}" />
                                            </section>
                                        @endforeach
                                    </div>
                                @endisset
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </article>
@endsection
