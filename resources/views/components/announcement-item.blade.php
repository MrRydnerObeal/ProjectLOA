{{-- Reusable announcement row inside a divided vertical list. --}}
@props([
    'date',
    'title',
    'text',
    'href' => null,
])

<li>
    <a
        href="{{ $href ?? route('news.index') }}"
        class="group flex items-start justify-between gap-4 p-5 transition-colors duration-200 hover:bg-slate-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700 sm:p-6"
    >
        <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">
                {{ $date }}
            </p>
            <h3 class="mt-1.5 text-base font-bold text-slate-900 transition-colors group-hover:text-indigo-950">
                {{ $title }}
            </h3>
            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                {{ $text }}
            </p>
        </div>

        <span
            aria-hidden="true"
            class="mt-1 shrink-0 text-slate-400 transition-transform duration-200 group-hover:text-indigo-900 motion-safe:group-hover:translate-x-0.5"
        >
            &rarr;
        </span>
    </a>
</li>
