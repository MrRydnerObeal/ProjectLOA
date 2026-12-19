{{-- Home hero banner: responsive full-screen campus showcase with scroll-driven zoom,
     idle immersive video mode, and playback fallback.
     Optional $hero keys (for Homepage CMS / PageController):
       eyebrow, title, text, image, alt, video_webm, video_mp4, gif --}}
@php
    $hero = $hero ?? [];
    $eyebrow = $hero['eyebrow'] ?? 'Welcome to';
    $title = $hero['title'] ?? 'Lyceum of Alabang';
    $text = $hero['text'] ?? 'Write a short welcome message or the school tagline here.';
    $fallbackImage = $hero['image'] ?? asset('images/splash-bg.jpg');
    $mediaAlt = $hero['alt'] ?? 'Lyceum of Alabang main campus';

    $videoWebm = $hero['video_webm'] ?? (file_exists(public_path('videos/campus-hero.webm')) ? asset('videos/campus-hero.webm') : null);
    $videoMp4 = $hero['video_mp4'] ?? (file_exists(public_path('videos/campus-hero.mp4')) ? asset('videos/campus-hero.mp4') : null);
    $gifUrl = $hero['gif'] ?? (file_exists(public_path('images/campus-hero.gif')) ? asset('images/campus-hero.gif') : null);
    $hasVideo = filled($videoWebm) || filled($videoMp4);
@endphp

<section
    data-hero-banner
    aria-labelledby="hero-title"
    class="hero-banner relative isolate flex min-h-[max(34rem,82dvh)] items-center bg-indigo-950 text-white sm:min-h-[max(38rem,calc(100dvh-4.75rem))]"
>
    {{-- Outer frame unclips seamlessly into full-screen immersive mode; inner stage handles scroll shrink --}}
    <div class="hero-media-frame pointer-events-none overflow-hidden">
        <div class="hero-media-stage absolute inset-0 overflow-hidden bg-indigo-950">
            {{-- Always-present fallback / poster image for fast LCP and guaranteed visual resilience --}}
            <img
                src="{{ $fallbackImage }}"
                alt="{{ $mediaAlt }}"
                width="1920"
                height="1080"
                fetchpriority="high"
                loading="eager"
                decoding="async"
                class="hero-media-asset hero-media-fallback absolute inset-0 size-full object-cover object-[65%_40%] sm:object-center"
            >

            @if ($hasVideo)
                <video
                    data-hero-video
                    class="hero-media-asset hero-media-video absolute inset-0 size-full object-cover object-[65%_40%] transition-opacity duration-500 sm:object-center"
                    width="1920"
                    height="1080"
                    poster="{{ $fallbackImage }}"
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    disablepictureinpicture
                    aria-hidden="true"
                >
                    @if ($videoWebm)
                        <source src="{{ $videoWebm }}" type="video/webm">
                    @endif
                    @if ($videoMp4)
                        <source src="{{ $videoMp4 }}" type="video/mp4">
                    @endif
                </video>
            @elseif ($gifUrl)
                <img
                    src="{{ $gifUrl }}"
                    alt=""
                    width="1920"
                    height="1080"
                    decoding="async"
                    aria-hidden="true"
                    onerror="this.classList.add('hidden')"
                    class="hero-media-asset absolute inset-0 size-full object-cover object-[65%_40%] sm:object-center"
                >
            @endif

            {{-- Cinematic gradient scrims fade out in immersive mode for distraction-free video viewing --}}
            <div class="hero-scrim absolute inset-0 bg-linear-to-r from-indigo-950/92 via-indigo-950/70 to-indigo-950/20"></div>
            <div class="hero-scrim absolute inset-0 bg-linear-to-t from-indigo-950/80 via-indigo-950/15 to-indigo-950/25"></div>
            <div class="hero-scrim absolute inset-0 ring-1 ring-inset ring-white/10"></div>
        </div>
    </div>

    <div class="hero-content mx-auto grid w-full max-w-6xl items-center gap-10 px-4 pt-14 pb-24 sm:px-6 sm:pt-20 sm:pb-28 lg:grid-cols-[1fr_auto]">
        <div class="max-w-2xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-indigo-950/55 px-3.5 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-amber-300 backdrop-blur-xs">
                {{ $eyebrow }}
            </p>
            <h1 id="hero-title" class="mt-4 text-[clamp(2.25rem,1.4rem+3.4vw,4.25rem)] font-bold leading-[1.06] tracking-tight text-white drop-shadow-sm">
                {{ $title }}
            </h1>
            <p class="mt-5 max-w-xl text-[clamp(1rem,0.92rem+0.45vw,1.25rem)] leading-relaxed text-indigo-100/95">
                {{ $text }}
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('admissions.procedures') }}"
                    class="rounded-md bg-amber-400 px-6 py-3.5 font-semibold text-indigo-950 shadow-lg shadow-amber-400/20 transition-colors hover:bg-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">
                    Apply Now
                </a>
                <a href="{{ route('admissions.offerings') }}"
                    class="rounded-md border border-white/45 bg-indigo-950/35 px-6 py-3.5 font-semibold text-white backdrop-blur-xs transition-colors hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    View Programs
                </a>
            </div>
        </div>

        <img
            src="{{ asset('images/loa-logo.png') }}"
            alt="Lyceum of Alabang seal"
            width="1024"
            height="1024"
            class="hidden size-52 rounded-full shadow-2xl ring-4 ring-white/25 lg:block xl:size-64"
        >
    </div>

    {{-- Bottom bar: scroll exploration cue & accessible video pause/play control --}}
    <div class="hero-controls-bar pointer-events-none absolute inset-x-0 bottom-14 z-10 mx-auto flex max-w-6xl items-center justify-between px-4 sm:bottom-16 sm:px-6">
        <div class="hero-scroll-cue inline-flex items-center gap-2 text-xs font-medium tracking-widest text-indigo-100/80 uppercase" aria-hidden="true">
            <svg class="size-4 text-amber-300" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 4v12m0 0-4-4m4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span>Scroll to explore</span>
        </div>

        @if ($hasVideo)
            <button
                type="button"
                data-hero-media-toggle
                class="pointer-events-auto inline-flex min-h-10 cursor-pointer items-center gap-2 rounded-full border border-white/25 bg-indigo-950/70 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-xs transition-colors hover:bg-indigo-900/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
            >
                <svg data-hero-icon-pause class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M5.75 3a.75.75 0 0 0-.75.75v12.5c0 .414.336.75.75.75h1.5a.75.75 0 0 0 .75-.75V3.75A.75.75 0 0 0 7.25 3h-1.5Zm7 0a.75.75 0 0 0-.75.75v12.5c0 .414.336.75.75.75h1.5a.75.75 0 0 0 .75-.75V3.75a.75.75 0 0 0-.75-.75h-1.5Z" />
                </svg>
                <svg data-hero-icon-play class="hidden size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M6.3 2.84A1.5 1.5 0 0 0 4 4.11v11.78a1.5 1.5 0 0 0 2.3 1.27l9.344-5.891a1.5 1.5 0 0 0 0-2.538L6.3 2.841Z" />
                </svg>
                <span data-hero-toggle-label>Pause video</span>
            </button>
        @endif
    </div>
</section>
