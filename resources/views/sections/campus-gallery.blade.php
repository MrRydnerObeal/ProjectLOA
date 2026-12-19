{{-- Campus Life Gallery section. Later PageController can pass $campusGallery with real photo paths. --}}
@php
    $categories = ['All', 'Academic Life', 'Campus Events', 'Student Activities', 'Community Engagement'];

    $galleryItems = $campusGallery ?? [
        [
            'size' => 'featured',
            'category' => 'Campus Events',
            'label' => 'IMAGE 1',
            'src' => null,
            'caption' => 'Annual Foundation Week celebration and campus showcase',
        ],
        [
            'size' => 'medium',
            'category' => 'Academic Life',
            'label' => 'IMAGE 2',
            'src' => null,
            'caption' => 'Collaborative laboratory and classroom learning sessions',
        ],
        [
            'size' => 'medium',
            'category' => 'Student Activities',
            'label' => 'IMAGE 3',
            'src' => null,
            'caption' => 'Student organizations and leadership assemblies',
        ],
        [
            'size' => 'small',
            'category' => 'Community Engagement',
            'label' => 'IMAGE 4',
            'src' => null,
            'caption' => 'Community outreach and volunteer service initiatives',
        ],
        [
            'size' => 'small',
            'category' => 'Academic Life',
            'label' => 'IMAGE 5',
            'src' => null,
            'caption' => 'Practical skills training and academic workshops',
        ],
        [
            'size' => 'small',
            'category' => 'Campus Events',
            'label' => 'IMAGE 6',
            'src' => null,
            'caption' => 'University sports fest and cultural highlights',
        ],
    ];

    $galleryIndexUrl = Route::has('gallery.index') ? route('gallery.index') : route('student-life.activities');
@endphp

<section
    data-campus-gallery
    class="section-reveal border-t border-slate-200/70 bg-slate-50 py-16 sm:py-20"
    aria-label="Campus Life Gallery"
>
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-title
                eyebrow="Campus Life"
                title="Life at Lyceum of Alabang"
                intro="Explore the experiences, achievements, activities, and memorable moments that make up the Lyceum of Alabang community."
            />

            <a
                href="{{ $galleryIndexUrl }}"
                class="inline-flex items-center gap-1.5 font-semibold text-indigo-900 underline-offset-4 transition-colors hover:text-indigo-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700"
            >
                <span>View All Gallery</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        {{-- Interactive Category Filters --}}
        <div role="group" aria-label="Filter gallery by category" class="mt-8 flex flex-wrap gap-2">
            @foreach ($categories as $category)
                <button
                    type="button"
                    data-gallery-filter="{{ $category }}"
                    aria-pressed="{{ $category === 'All' ? 'true' : 'false' }}"
                    class="gallery-filter-btn min-h-10 cursor-pointer rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700"
                >
                    {{ $category }}
                </button>
            @endforeach
        </div>

        <p data-gallery-status class="sr-only" role="status" aria-live="polite"></p>

        {{-- Asymmetric Editorial Gallery Grid: 1 featured + 2 medium + 3 smaller on desktop --}}
        <div
            data-gallery-grid
            class="gallery-grid mt-8 grid grid-cols-1 gap-4 min-[480px]:grid-cols-2 lg:auto-rows-[13.5rem] lg:grid-cols-12"
        >
            @foreach ($galleryItems as $item)
                <x-gallery-card :item="$item" :index="$loop->index" />
            @endforeach
        </div>
    </div>

    <x-gallery-lightbox />
</section>
