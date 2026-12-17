@php
    $programs = $programs ?? [
        ['route' => 'academics.basic-education', 'level' => 'Basic Education', 'title' => 'Preschool to Junior High', 'text' => 'Write a short description of the basic education program here.'],
        ['route' => 'academics.shs', 'level' => 'Senior High School', 'title' => 'Grades 11 and 12', 'text' => 'Write a short description of the senior high strands here.'],
        ['route' => 'academics.tech-voc', 'level' => 'Tech-Voc', 'title' => 'Technical-Vocational', 'text' => 'Write a short description of the tech-voc courses here.'],
        ['route' => 'academics.college', 'level' => 'College', 'title' => 'Degree Programs', 'text' => 'Write a short description of the college programs here.'],
    ];
@endphp

<section class="mx-auto max-w-6xl px-4 py-16 sm:py-20">
    <x-section-title eyebrow="Academics" title="Find the right program for you"
        intro="From the early grades to college, explore what you can study at Lyceum of Alabang." />

    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($programs as $program)
            <x-info-card :href="route($program['route'])" :eyebrow="$program['level']" :title="$program['title']">
                {{ $program['text'] }}
            </x-info-card>
        @endforeach
    </div>
</section>
