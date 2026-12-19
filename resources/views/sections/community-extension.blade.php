{{-- Community and Extension Program section. Later PageController can pass $communitySlides with actual image URLs. --}}
@php
    $communitySlides = $communitySlides ?? [
        ['src' => null, 'alt' => 'Community and Extension Program photo 1', 'label' => 'IMAGE 1'],
        ['src' => null, 'alt' => 'Community and Extension Program photo 2', 'label' => 'IMAGE 2'],
        ['src' => null, 'alt' => 'Community and Extension Program photo 3', 'label' => 'IMAGE 3'],
        ['src' => null, 'alt' => 'Community and Extension Program photo 4', 'label' => 'IMAGE 4'],
    ];
@endphp

<section class="border-t border-slate-200/70 bg-white py-16 sm:py-24" aria-labelledby="community-extension-title">
    <div class="mx-auto max-w-6xl px-4">
        <h2
            id="community-extension-title"
            class="text-center text-2xl font-bold uppercase tracking-wide text-indigo-950 sm:text-3xl"
        >
            COMMUNITY AND EXTENSION PROGRAM
        </h2>

        <div class="mt-12 grid grid-cols-1 items-center gap-10 md:grid-cols-2 lg:gap-14">
            <div>
                <div class="space-y-5 text-base leading-relaxed text-slate-700">
                    <p>
                        The Community Service Unit of Lyceum of Alabang leads the university’s efforts in volunteerism, civic engagement, and social responsibility. Guided by the mission of producing competent and socially responsible graduates, CSU creates opportunities for meaningful outreach, sustainable partnerships, and nation-building initiatives.
                    </p>
                    <p>
                        Aligned with Republic Act 9418 (Volunteerism Act of 2007), CHED, and DepEd directives, CSU integrates service and extension programs into the academic and co-curricular life of Lyceans. Its projects also support the UN Sustainable Development Goals, focusing on community empowerment, environmental sustainability, and capacity-building.
                    </p>
                    <p>
                        Through volunteer work, leadership training, and development programs, CSU equips students to extend learning beyond the classroom and become compassionate, responsible citizens who contribute to a resilient and progressive society.
                    </p>
                </div>

                <a
                    href="{{ Route::has('community-extension') ? route('community-extension') : route('admissions.offerings') }}"
                    class="group mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-950 underline-offset-4 transition-colors hover:text-indigo-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700"
                >
                    <span>Explore Programs</span>
                    <span aria-hidden="true" class="text-amber-600 transition-transform duration-200 motion-safe:group-hover:translate-x-1">&rarr;</span>
                </a>
            </div>

            <div class="w-full min-w-0">
                <x-image-carousel
                    :slides="$communitySlides"
                    label="Community and Extension Program gallery"
                    :interval="4500"
                />
            </div>
        </div>
    </div>
</section>
