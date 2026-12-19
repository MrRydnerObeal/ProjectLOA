{{--
    Academics page banner: <x-academics.hero title="SENIOR HIGH SCHOOL DEPARTMENT" logo />
    title  - page title, shown exactly as given
    intro  - optional line under the title
    logo   - show the university seal beside the title
--}}
@props(['title', 'intro' => null, 'logo' => false, 'module' => 'Academics', 'uppercase' => false])

@once
    @push('head')
        <link href="https://fonts.bunny.net/css?family=crimson-pro:500,600,700" rel="stylesheet">
    @endpush
@endonce

<section class="relative isolate overflow-hidden bg-indigo-950 text-white">
    <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[center_70%]">
    <div class="absolute inset-0 -z-10 bg-indigo-950/80"></div>

    <div class="mx-auto max-w-6xl px-4 pt-10 pb-12 sm:pt-14 sm:pb-16">
        <nav aria-label="Breadcrumb" class="text-xs font-medium tracking-[0.14em] text-indigo-200 uppercase">
            <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">Home</a></li>
                <li aria-hidden="true" class="text-indigo-300/70">/</li>
                <li>{{ $module }}</li>
            </ol>
        </nav>

        <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:gap-8 motion-safe:animate-academics-rise">
            @if ($logo)
                <img src="{{ asset('images/loa-logo.png') }}" alt="Lyceum of Alabang seal"
                    class="size-20 shrink-0 rounded-full bg-white p-0.5 ring-1 ring-white/40 sm:size-28">
            @endif
            <div class="min-w-0">
                <h1 class="font-display text-[2rem] leading-[1.05] font-semibold tracking-tight text-balance sm:text-5xl lg:text-[3.5rem] {{ $uppercase ? 'uppercase' : '' }}">{{ $title }}</h1>
                @if ($intro)
                    <p class="mt-4 max-w-2xl text-base text-indigo-100 sm:text-lg">{{ $intro }}</p>
                @endif
            </div>
        </div>
        <div class="mt-8 h-[3px] w-16 bg-amber-400"></div>
    </div>
</section>
