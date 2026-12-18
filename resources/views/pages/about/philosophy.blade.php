@extends('layouts.about')

@php
    // Icon paths (24x24, stroke) for the statement cards.
    $icons = [
        'philosophy' => 'M12 6.04A8.97 8.97 0 0 0 6 3.75c-1.05 0-2.06.18-3 .51v14.25A8.99 8.99 0 0 1 6 18c2.3 0 4.4.87 6 2.29m0-14.25a8.97 8.97 0 0 1 6-2.29c1.05 0 2.06.18 3 .51v14.25A8.99 8.99 0 0 0 18 18a8.97 8.97 0 0 0-6 2.29m0-14.25v14.25',
        'vision' => 'M2.04 12.32a1 1 0 0 1 0-.64C3.42 7.51 7.36 4.5 12 4.5c4.64 0 8.57 3.01 9.96 7.18.07.2.07.43 0 .64C20.58 16.49 16.64 19.5 12 19.5c-4.64 0-8.57-3.01-9.96-7.18ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'mission' => 'M3 3v1.5M3 21v-6m0 0 2.77-.69a9 9 0 0 1 6.21.66l.11.05a9 9 0 0 0 6.21.67l3.11-.78A41.2 41.2 0 0 1 21 4.5l-3.11.78a9 9 0 0 1-6.21-.67l-.11-.05a9 9 0 0 0-6.21-.66L3 4.5M3 15V4.5',
        'quality' => 'M9 12.75 11.25 15 15 9.75m-3-7.04A11.96 11.96 0 0 1 3.6 6 12 12 0 0 0 3 9.75c0 5.59 3.82 10.29 9 11.62 5.18-1.33 9-6.03 9-11.62 0-1.31-.21-2.57-.6-3.75h-.15c-3.2 0-6.1-1.25-8.25-3.29Z',
    ];

    $statements = [
        ['title' => 'Vision', 'icon' => 'vision', 'text' => "The Lyceum of Alabang, Inc. envisions becoming one of the nation's leading institutions in technology-driven education, advancing competencies in various fields for personal success, community progress, and national development."],
        ['title' => 'Mission', 'icon' => 'mission', 'text' => 'Lyceum of Alabang, Inc. shall provide world-class education and training through competent personnel, high-end facilities and equipment, and accredited technology-driven programs.'],
    ];

    $coreValues = [
        ['title' => 'EXCELLENT AND DYNAMIC SERVICES.', 'text' => 'We commit to excellence in the performance of our services through dynamic education programs and modernization of resources for global competitiveness.'],
        ['title' => 'EDUCATIONAL PARTNERSHIP.', 'text' => 'We enter sustainable alliance with earnest parents and enthusiastic learners, creating a community o responsible partners in the nation building.'],
        ['title' => 'HUMAN RESOURCE DEVELOPMENT.', 'text' => 'We equip and empower our human resources through continuous training for personal and professional development, creating a workforce responsive to the demand, changes and innovations of the modern and fast-faced society.'],
        ['title' => 'MORAL AND SPIRITUAL LEADERSHIP.', 'text' => 'We pursue moral and spiritual leadership in inspiring our students to embrace our core values anchored in the unchanging truth o the word of God.'],
    ];

    $outcomes = [
        ['title' => 'Critical and Creative Thinkers.', 'text' => 'Demonstrate the ability to apply critical judgement, intellectual curiosity, and creative imagination in solving complex problems across diverse disciplines and contexts, contributing to personal, community, and national development;'],
        ['title' => 'Ethical and Moral Leaders grounded in cultural heritage.', 'text' => "Exhibit ethical awareness, integrity, and moral leadership, guided by principles of social responsibility, personal accountability, and deep respect or the nation's cultural and historical heritage, contributing to societal growth and national development;"],
        ['title' => 'Lifelong learners, Innovators or Researchers.', 'text' => 'Embrace lifelong learning and demonstrate the ability to innovate in their chosen fields through continual improvement. They shall effectively utilize advanced facilities, technologies, and evolving trends while researching to generate new knowledge and solutions that address the needs of a dynamic society;'],
        ['title' => 'Professional Competent and Collaborators.', 'text' => 'Possess the skills and knowledge required for professional excellence and demonstrate the ability to work collaboratively with diverse groups to foster mutual growth and achieve collective goals;'],
        ['title' => 'Socially Responsive and Engage in Community/ National Development.', 'text' => 'Demonstrate a strong commitment to community service, social responsibility, and active engagement in initiatives that enhance personal, community and national well-being;'],
        ['title' => 'Technologically Proficient and Adaptable Professionals.', 'text' => 'Be proficient in using modern technologies and adaptable to emerging tools and platforms, ensuring they remain relevant and competitive in a rapidly changing global landscape; and'],
        ['title' => 'Effective Communicators.', 'text' => 'exhibit strong communication skills, both oral and written and demonstrate leadership abilities in various professional and community settings, contributing to positive organizational and societal outcomes.'],
    ];
@endphp

@section('about-content')
    <div class="space-y-6">
        {{-- Philosophy --}}
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="flex items-center gap-3 text-xl font-bold text-indigo-950">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['philosophy'] }}" /></svg>
                </span>
                Philosophy
            </h2>
            <p class="mt-4 leading-relaxed text-slate-700">An institution that provides quality and relevant instructions and innovation for the next generation to improve the lives of individuals: physically, emotionally, morally, and spiritually adhere to the principle of God.</p>
            <blockquote class="mt-5 border-l-4 border-amber-400 bg-amber-50 px-5 py-4 text-slate-800">
                <p class="italic">&ldquo;I will instruct you and teach you in the way you should go; I will counsel you with my loving eye on you.&rdquo;</p>
                <footer class="mt-2 text-sm font-semibold text-amber-800">&ndash; Psalm 32:8</footer>
            </blockquote>
        </article>

        {{-- Vision and Mission --}}
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($statements as $statement)
                <article class="rounded-2xl bg-indigo-950 p-6 text-white shadow-sm sm:p-8">
                    <h2 class="flex items-center gap-3 text-xl font-bold">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-amber-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$statement['icon']] }}" /></svg>
                        </span>
                        {{ $statement['title'] }}
                    </h2>
                    <p class="mt-4 leading-relaxed text-indigo-100">{{ $statement['text'] }}</p>
                </article>
            @endforeach
        </div>

        {{-- Quality Policy --}}
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="flex items-center gap-3 text-xl font-bold text-indigo-950">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['quality'] }}" /></svg>
                </span>
                Quality Policy
            </h2>
            <p class="mt-4 leading-relaxed text-slate-700">Lyceum of Alabang, Inc. is committed to world-class, technology-driven education through excellence in instruction, facilities, programs, and research. Guided by accredited standards and continual improvement under the Educational Organizations empower learners, strengthen communities, and support national development. We value our stakeholders as partners in sustaining quality and uphold responsible management of intellectual property to protect and promote innovation and research outputs.</p>
        </article>

        {{-- Core Values --}}
        <section class="pt-6">
            <x-section-title eyebrow="What we stand for" title="Core Values" />
            <ul class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ($coreValues as $value)
                    <li class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span aria-hidden="true" class="mt-1 size-3 shrink-0 rounded-full bg-amber-400 ring-4 ring-amber-100"></span>
                        <div>
                            <p class="font-semibold text-indigo-950">{{ $value['title'] }}</p>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $value['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Institutional Outcomes --}}
        <section class="pt-6">
            <x-section-title eyebrow="What our graduates become" title="Institutional Outcomes" />
            <p class="mt-6 leading-relaxed text-slate-700">Lyceum of Alabang graduates shall be:</p>
            <ol class="mt-6 space-y-3">
                @foreach ($outcomes as $outcome)
                    <li class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-950 text-sm font-bold text-amber-300">{{ $loop->iteration }}</span>
                        <div>
                            <p class="font-semibold text-indigo-950">{{ $outcome['title'] }}</p>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $outcome['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
@endsection
