{{--
    One college program with its PEOs and PILOs.
    program - ['slug' (links to the program's own page), 'name', 'peoIntro', 'peos' => [...], 'piloIntro', 'pilos' => [...], 'numbered' => true|false]
              or, when a program has several lists (e.g. one PILO list per major):
              ['name', 'parts' => [['heading' => ..., 'intro' => ..., 'items' => [...]], ...], 'numbered' => ...]
    numbered - true prints "1)", "2)"... before each item (when the department's text is numbered);
               false shows a plain marker, so no numbering is added to text that has none.
--}}
@props(['program'])

@php
    $numbered = $program['numbered'] ?? true;
    $parts = isset($program['parts'])
        ? array_map(fn ($part) => [$part['heading'], $part['intro'], $part['items']], $program['parts'])
        : [
            ['Program Educational Objectives (PEOs)', $program['peoIntro'], $program['peos']],
            ['Program Intended Learning Outcomes (PILOs)', $program['piloIntro'], $program['pilos']],
        ];
    $listTag = $numbered ? 'ol' : 'ul';
@endphp

<article class="border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-2 border-t-[3px] border-amber-400 px-5 pt-5 pb-4 sm:px-8 sm:pt-6">
        <h3 class="font-display text-2xl font-semibold text-indigo-950">{{ $program['name'] }}</h3>
        @if (! empty($program['slug']))
            <a href="{{ route('academics.program', $program['slug']) }}" aria-label="View program page, {{ $program['name'] }}"
                class="inline-flex items-center gap-2 py-1 text-sm font-semibold text-indigo-800 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                View program page
                <x-academics.icon name="arrow" class="size-4 shrink-0" />
            </a>
        @endif
    </div>

    {{-- Optional majors under the program name, shown only when the department lists them. --}}
    @if (! empty($program['majors']))
        <ul class="flex flex-wrap gap-2 px-5 pb-5 sm:px-8">
            @foreach ($program['majors'] as $major)
                <li class="border border-amber-400 bg-amber-50 px-3 py-1 text-sm font-medium text-indigo-950">{{ $major }}</li>
            @endforeach
        </ul>
    @endif

    @foreach ($parts as [$heading, $intro, $items])
        <div class="border-t border-slate-200 px-5 py-6 sm:px-8">
            <h4 class="text-base font-semibold text-indigo-950">{{ $heading }}</h4>
            <p class="mt-2 text-slate-600">{{ $intro }}</p>
            <{{ $listTag }} class="mt-5 space-y-4">
                @foreach ($items as $item)
                    <li class="flex gap-4 text-slate-800">
                        @if ($numbered)
                            <span class="w-7 shrink-0 font-display text-xl leading-6 font-semibold text-amber-700">{{ $loop->iteration }})</span>
                        @else
                            <span class="mt-[0.7em] h-[3px] w-4 shrink-0 bg-amber-400" aria-hidden="true"></span>
                        @endif
                        <span class="leading-relaxed">{{ $item }}</span>
                    </li>
                @endforeach
            </{{ $listTag }}>
        </div>
    @endforeach
</article>
