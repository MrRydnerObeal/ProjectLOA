{{--
    A real degree program: needs $program, $college and $collegeSlug (set in program-show.blade.php).
    The wording comes from resources/data/colleges/. Optional parts (images, achievements, activities, gallery) are
    described in resources/data/colleges.php and stay hidden until a program has them.
--}}
@php
    // Some programs have several lists (one PILO list per major), the rest have one PEO and one PILO list.
    $parts = $program['parts'] ?? [
        ['heading' => 'Program Educational Objectives (PEOs)', 'intro' => $program['peoIntro'], 'items' => $program['peos']],
        ['heading' => 'Program Intended Learning Outcomes (PILOs)', 'intro' => $program['piloIntro'], 'items' => $program['pilos']],
    ];
    $numbered = $program['numbered'] ?? true;
    $images = $program['images'] ?? [];
    // The Accountancy logo is darker and its emblem file has a wide empty margin, so both are framed differently below.
    $isAccountancy = $collegeSlug === 'accountancy';

    // File names may contain spaces.
    $image = fn (string $path) => asset(implode('/', array_map('rawurlencode', explode('/', $path))));

    $label = 'text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase';
    $heading = 'font-display text-[1.6rem] leading-tight font-semibold text-indigo-950 sm:text-[1.9rem]';
    $link = 'text-sm font-semibold text-indigo-800 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
@endphp

<x-academics.department :title="$program['name']" :intro="$college['name']">
    <div>
        <a href="{{ route('academics.departments') }}#{{ Str::slug($college['name']) }}" class="inline-flex items-center gap-2 {{ $link }}">
            <x-academics.icon name="arrow" class="size-4 rotate-180" />
            Colleges &amp; Departments
        </a>

        <div class="mt-8 grid gap-12 lg:grid-cols-[minmax(0,1fr)_19rem] lg:gap-16">
            <div class="min-w-0 space-y-12 sm:space-y-14">
                @if (! empty($program['majors']))
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($program['majors'] as $major)
                            <li class="border border-amber-400 bg-amber-50 px-3 py-1 text-sm font-medium text-indigo-950">{{ $major }}</li>
                        @endforeach
                    </ul>
                @endif

                @foreach ($parts as $part)
                    <section aria-labelledby="part-{{ $loop->iteration }}" class="border-t border-slate-300 pt-8">
                        <h2 id="part-{{ $loop->iteration }}" class="{{ $heading }}">{{ $part['heading'] }}</h2>
                        <p class="mt-3 max-w-3xl text-slate-600">{{ $part['intro'] }}</p>
                        <{{ $numbered ? 'ol' : 'ul' }} class="mt-6 max-w-3xl space-y-4">
                            @foreach ($part['items'] as $item)
                                <li class="flex gap-4 text-slate-800">
                                    @if ($numbered)
                                        <span class="w-7 shrink-0 font-display text-xl leading-[1.625rem] font-semibold text-amber-700">{{ $loop->iteration }})</span>
                                    @else
                                        <span class="mt-[0.75em] h-0.5 w-4 shrink-0 bg-amber-400" aria-hidden="true"></span>
                                    @endif
                                    <span class="leading-relaxed">{{ $item }}</span>
                                </li>
                            @endforeach
                        </{{ $numbered ? 'ol' : 'ul' }}>
                    </section>
                @endforeach

                @foreach (['achievements' => 'Achievements', 'activities' => 'Activities'] as $key => $title)
                    @if (! empty($program[$key]))
                        <section aria-labelledby="{{ $key }}" class="border-t border-slate-300 pt-8">
                            <h2 id="{{ $key }}" class="{{ $heading }}">{{ $title }}</h2>
                            <ul class="mt-6 divide-y divide-slate-200">
                                @foreach ($program[$key] as $entry)
                                    <li class="grid gap-5 py-6 first:pt-0 {{ empty($entry['image']) ? '' : 'sm:grid-cols-[14rem_minmax(0,1fr)]' }}">
                                        @if (! empty($entry['image']))
                                            <img src="{{ $image($entry['image']) }}" alt="{{ $entry['alt'] ?? '' }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                        @endif
                                        <div>
                                            @if (! empty($entry['date']))
                                                <p class="text-sm text-slate-600">{{ $entry['date'] }}</p>
                                            @endif
                                            <h3 class="text-lg leading-snug font-semibold text-indigo-950">{{ $entry['title'] }}</h3>
                                            @if (! empty($entry['text']))
                                                <p class="mt-2 leading-relaxed text-slate-800">{{ $entry['text'] }}</p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach

                @if (! empty($program['gallery']))
                    <section aria-labelledby="gallery" class="border-t border-slate-300 pt-8">
                        <h2 id="gallery" class="{{ $heading }}">Photo Gallery</h2>
                        <ul class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
                            @foreach ($program['gallery'] as $photo)
                                <li>
                                    <figure>
                                        <img src="{{ $image($photo['image']) }}" alt="{{ $photo['caption'] ?? '' }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                        @if (! empty($photo['caption']))
                                            <figcaption class="mt-2 text-sm text-slate-600" aria-hidden="true">{{ $photo['caption'] }}</figcaption>
                                        @endif
                                    </figure>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <aside class="lg:sticky lg:top-28 lg:self-start">
                @if (! empty($images['students']))
                    <div class="relative isolate overflow-hidden border border-b-0 border-slate-200 bg-[#fbfaf5] px-6 pt-8">
                        @if (! empty($images['watermark']))
                            <img src="{{ $image($images['watermark']) }}" alt="" class="pointer-events-none absolute top-1/2 left-1/2 -z-10 max-w-[22rem] -translate-x-1/2 -translate-y-1/2 {{ $isAccountancy ? 'w-[94%] opacity-[0.12]' : 'w-[115%] opacity-30' }}">
                        @endif
                        <img src="{{ $image($images['students']) }}" alt="{{ $images['studentsAlt'] ?? 'Two students in the official school uniform' }}" class="mx-auto h-80 w-full object-contain object-bottom">
                    </div>
                @endif

                <div class="border border-t-[3px] border-slate-200 border-t-amber-400 bg-white p-6">
                    <div class="flex items-start gap-4">
                        @if (! empty($images['emblem']) && $isAccountancy)
                            <div class="relative aspect-[522/908] h-24 shrink-0 overflow-hidden [clip-path:polygon(0_0,100%_0,100%_71.6%,50%_100%,0_71.6%)]">
                                <img src="{{ $image($images['emblem']) }}" alt="" class="absolute top-[-12.9%] left-[-58.2%] h-auto w-[177.4%] max-w-none">
                            </div>
                        @elseif (! empty($images['emblem']))
                            <img src="{{ $image($images['emblem']) }}" alt="" class="h-24 w-auto shrink-0">
                        @endif
                        <div>
                            <p class="font-display text-xl leading-tight font-semibold text-indigo-950">{{ $college['name'] }}</p>
                            <a href="{{ route($college['route']) }}" class="mt-2 inline-block {{ $link }}">View college page</a>
                        </div>
                    </div>

                    @if ($college['contacts'])
                        <h2 class="mt-6 border-t border-slate-200 pt-5 {{ $label }}">Personnel</h2>
                        <ul class="mt-4 space-y-4">
                            @foreach ($college['contacts'] as $person)
                                <li>
                                    <p class="text-sm leading-snug font-semibold tracking-wide text-indigo-950">{{ $person['name'] }}</p>
                                    <p class="mt-0.5 text-sm text-slate-600">{{ $person['role'] }}</p>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route($college['route']) }}#contact" class="mt-5 inline-block {{ $link }}">Contact details</a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-academics.department>
