{{-- Reusable calendar-inspired upcoming event card. --}}
@props([
    'href',
    'month',
    'day',
    'title',
    'place',
    'time' => null,
])

<li>
    <a
        href="{{ $href }}"
        class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition-[border-color,box-shadow,transform] duration-200 hover:border-indigo-200 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700 motion-safe:hover:-translate-y-0.5 sm:gap-5 sm:p-5"
    >
        <span class="flex size-16 shrink-0 flex-col items-center justify-center rounded-xl bg-indigo-950 text-white shadow-xs sm:size-18">
            <span class="text-[0.6875rem] font-bold uppercase tracking-[0.14em] text-amber-300">
                {{ $month }}
            </span>
            <span class="mt-0.5 text-2xl font-bold leading-none tracking-tight sm:text-3xl">
                {{ $day }}
            </span>
        </span>

        <span class="min-w-0 flex-1">
            <span class="block text-base font-bold text-slate-900 transition-colors group-hover:text-indigo-950">
                {{ $title }}
            </span>
            <span class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-sm text-slate-600">
                <span>{{ $place }}</span>
                @if ($time)
                    <span aria-hidden="true" class="text-slate-300">&middot;</span>
                    <span>{{ $time }}</span>
                @endif
            </span>
        </span>

        <span
            aria-hidden="true"
            class="shrink-0 text-slate-400 transition-transform duration-200 group-hover:text-indigo-900 motion-safe:group-hover:translate-x-1"
        >
            &rarr;
        </span>
    </a>
</li>
