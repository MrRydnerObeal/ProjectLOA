@php
    $defaultImages = [
        'Basic Education' => 'images/JuniorHigh.webp',
        'Senior High School' => 'images/SeniorHigh.webp',
        'Tech-Voc' => 'images/Tvl.webp',
        'College' => 'images/College.webp',
    ];

    $programs = $programs ?? [
        [
            'route' => 'academics.basic-education',
            'level' => 'Basic Education',
            'title' => 'Preschool to Junior High',
            'text' => 'Write a short description of the basic education program here.',
            'image' => 'images/JuniorHigh.webp',
        ],
        [
            'route' => 'academics.shs',
            'level' => 'Senior High School',
            'title' => 'Grades 11 and 12',
            'text' => 'Write a short description of the senior high strands here.',
            'image' => 'images/SeniorHigh.webp',
        ],
        [
            'route' => 'academics.tech-voc',
            'level' => 'Tech-Voc',
            'title' => 'Technical-Vocational',
            'text' => 'Write a short description of the tech-voc courses here.',
            'image' => 'images/Tvl.webp',
        ],
        [
            'route' => 'academics.college',
            'level' => 'College',
            'title' => 'Degree Programs',
            'text' => 'Write a short description of the college programs here.',
            'image' => 'images/College.webp',
        ],
    ];
@endphp

<section class="mx-auto max-w-6xl px-4 py-16 sm:py-20" aria-label="Academics">
    <x-section-title eyebrow="Academics" title="Find the right program for you"
        intro="From the early grades to college, explore what you can study at Lyceum of Alabang." />

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($programs as $program)
            @php
                $imagePath = $program['image'] ?? ($defaultImages[$program['level']] ?? 'images/College.webp');
            @endphp
            <a
                href="{{ route($program['route']) }}"
                class="group relative isolate flex min-h-[17.5rem] flex-col justify-end overflow-hidden rounded-2xl bg-indigo-950 p-6 text-white shadow-md ring-1 ring-slate-900/10 transition-[transform,box-shadow] duration-300 ease-out hover:shadow-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700 motion-safe:hover:-translate-y-1 sm:min-h-[21rem] lg:min-h-[22.5rem]"
            >
                <img
                    src="{{ asset($imagePath) }}"
                    alt=""
                    loading="lazy"
                    decoding="async"
                    class="absolute inset-0 -z-20 size-full object-cover object-center transition-transform duration-500 ease-out motion-safe:group-hover:scale-105"
                >

                {{-- Subtle dark gradient overlay that deepens slightly on hover for crisp readability --}}
                <div
                    aria-hidden="true"
                    class="absolute inset-0 -z-10 bg-linear-to-t from-indigo-950/95 via-indigo-950/70 to-indigo-950/30"
                ></div>
                <div
                    aria-hidden="true"
                    class="absolute inset-0 -z-10 bg-indigo-950/0 transition-colors duration-300 group-hover:bg-indigo-950/20"
                ></div>
                <div
                    aria-hidden="true"
                    class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-inset ring-white/15"
                ></div>

                <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">
                    {{ $program['level'] }}
                </p>
                <h3 class="mt-1.5 text-xl font-bold tracking-tight text-white">
                    {{ $program['title'] }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-indigo-100">
                    {{ $program['text'] }}
                </p>
                <p class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-300 transition-colors duration-200 group-hover:text-amber-200">
                    <span>Learn more</span>
                    <span aria-hidden="true" class="transition-transform duration-300 motion-safe:group-hover:translate-x-1.5">&rarr;</span>
                </p>
            </a>
        @endforeach
    </div>
</section>
