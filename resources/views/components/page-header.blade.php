{{-- Banner at the top of every inner page: <x-page-header module="About Us" title="Philosophy" intro="..." /> --}}
@props(['module' => null, 'title', 'intro' => null])

<section class="relative isolate overflow-hidden bg-indigo-950 text-white">
    <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 -z-10 size-full object-cover opacity-25">

    <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-indigo-200">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="hover:text-white hover:underline">Home</a></li>
                @if ($module)
                    <li aria-hidden="true">/</li>
                    <li>{{ $module }}</li>
                @endif
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-white">{{ $title }}</li>
            </ol>
        </nav>

        <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">{{ $title }}</h1>
        @if ($intro)
            <p class="mt-3 max-w-2xl text-indigo-100">{{ $intro }}</p>
        @endif
        <div class="mt-6 h-1 w-16 rounded-full bg-amber-400"></div>
    </div>
</section>
