@php
    $footerLinks = [
        'Explore' => [
            'about.philosophy' => 'About Us',
            'academics.college' => 'Academics',
            'admissions.requirements' => 'Admissions',
            'student-life.organizations' => 'Student Life',
        ],
        'Services' => [
            'news.index' => 'News',
            'events.index' => 'Events',
            'services.index' => 'University Services',
            'about.data-privacy' => 'Data Privacy',
        ],
    ];
@endphp

<footer class="bg-indigo-950 text-indigo-100">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-bold text-white">
                <img src="{{ asset('images/loa-logo.png') }}" alt="" class="size-12 rounded-full">
                Lyceum of Alabang
            </a>
            <p class="mt-4 text-sm">Serving students since 2003.</p>
        </div>

        @foreach ($footerLinks as $heading => $links)
            <nav aria-label="{{ $heading }}">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-amber-300">{{ $heading }}</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($links as $name => $text)
                        <li><a href="{{ route($name) }}" class="hover:text-white hover:underline">{{ $text }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        {{-- TODO content: put the school's real address, phone and email here. --}}
        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-amber-300">Contact</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li>School address</li>
                <li>Phone number</li>
                <li>Email address</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <p class="mx-auto max-w-6xl px-4 py-5 text-center text-sm">
            &copy; {{ date('Y') }} Lyceum of Alabang. All rights reserved.
        </p>
    </div>
</footer>
