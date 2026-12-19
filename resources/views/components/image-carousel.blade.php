{{-- Reusable 4:3 Image Carousel with temporary white placeholders & automatic looping slideshow.
     Pass $slides as [['src' => asset('...'), 'alt' => '...', 'label' => 'IMAGE 1'], ...] --}}
@props([
    'slides' => [
        ['src' => null, 'alt' => 'Community and Extension Program photo 1', 'label' => 'IMAGE 1'],
        ['src' => null, 'alt' => 'Community and Extension Program photo 2', 'label' => 'IMAGE 2'],
        ['src' => null, 'alt' => 'Community and Extension Program photo 3', 'label' => 'IMAGE 3'],
        ['src' => null, 'alt' => 'Community and Extension Program photo 4', 'label' => 'IMAGE 4'],
    ],
    'label' => 'Program gallery',
    'interval' => 4500,
])

@php
    $slideCount = count($slides);
    $canLoop = $slideCount >= 3;
@endphp

<div
    data-carousel
    data-interval="{{ $interval }}"
    role="region"
    aria-roledescription="carousel"
    aria-label="{{ $label }}"
    class="relative w-full"
>
    <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        @if ($slideCount > 1)
            {{-- Previous / Next controls sit before the track in DOM order --}}
            <div class="pointer-events-none absolute inset-y-0 inset-x-3 z-10 flex items-center justify-between">
                <button
                    type="button"
                    data-carousel-prev
                    aria-label="Previous slide"
                    class="pointer-events-auto inline-flex size-10 cursor-pointer touch-manipulation items-center justify-center rounded-full border border-white/25 bg-indigo-950/75 text-white shadow-sm backdrop-blur-xs transition-colors hover:bg-indigo-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700"
                >
                    <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12.5 15 7.5 10l5-5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <button
                    type="button"
                    data-carousel-next
                    aria-label="Next slide"
                    class="pointer-events-auto inline-flex size-10 cursor-pointer touch-manipulation items-center justify-center rounded-full border border-white/25 bg-indigo-950/75 text-white shadow-sm backdrop-blur-xs transition-colors hover:bg-indigo-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700"
                >
                    <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m7.5 5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        @endif

        <div
            data-carousel-track
            @if ($canLoop) data-loop="true" @endif
            tabindex="0"
            role="group"
            aria-label="Slides"
            class="carousel-track aspect-[4/3] w-full focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700"
        >
            @foreach ($slides as $slide)
                @php
                    $index = $loop->iteration;
                    $placeholderLabel = $slide['label'] ?? ('IMAGE ' . $index);
                @endphp
                <div
                    role="group"
                    aria-roledescription="slide"
                    aria-label="{{ $index }} of {{ $slideCount }}"
                    data-marker-name="Go to slide {{ $index }}"
                    class="relative aspect-[4/3] w-full bg-white"
                >
                    @if (!empty($slide['src']))
                        <img
                            src="{{ $slide['src'] }}"
                            alt="{{ $slide['alt'] ?? $placeholderLabel }}"
                            width="1200"
                            height="900"
                            loading="lazy"
                            decoding="async"
                            class="size-full object-cover object-center"
                        >
                    @else
                        <div
                            role="img"
                            aria-label="{{ $slide['alt'] ?? $placeholderLabel }}"
                            class="flex size-full items-center justify-center bg-white select-none"
                        >
                            <span class="text-sm font-semibold tracking-[0.2em] text-slate-400 uppercase sm:text-base">
                                {{ $placeholderLabel }}
                            </span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <p data-carousel-status class="sr-only" role="status" aria-live="polite"></p>

    @if ($slideCount > 1)
        <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
            <nav data-carousel-markers aria-label="Choose a slide" class="flex items-center justify-center gap-1"></nav>

            <button
                type="button"
                data-carousel-autoplay-toggle
                class="inline-flex min-h-7 cursor-pointer items-center gap-1.5 rounded-full border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700"
            >
                <svg data-carousel-pause-icon class="size-3 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M5.75 3a.75.75 0 0 0-.75.75v12.5c0 .414.336.75.75.75h1.5a.75.75 0 0 0 .75-.75V3.75A.75.75 0 0 0 7.25 3h-1.5Zm7 0a.75.75 0 0 0-.75.75v12.5c0 .414.336.75.75.75h1.5a.75.75 0 0 0 .75-.75V3.75a.75.75 0 0 0-.75-.75h-1.5Z" />
                </svg>
                <svg data-carousel-play-icon class="hidden size-3 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M6.3 2.84A1.5 1.5 0 0 0 4 4.11v11.78a1.5 1.5 0 0 0 2.3 1.27l9.344-5.891a1.5 1.5 0 0 0 0-2.538L6.3 2.841Z" />
                </svg>
                <span data-carousel-autoplay-label>Pause slideshow</span>
            </button>
        </div>
    @endif
</div>
