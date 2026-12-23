{{--
    Site search, opened from the navbar search button, Ctrl+K / Cmd+K, or "/".
    Entries: resources/data/search-index.php. Behaviour: resources/js/components/site-search.js.
--}}
@php
    $searchIndex = require resource_path('data/search-index.php');
    // Shown before anything is typed (addresses must exist in the index).
    $suggested = [
        route('admissions.requirements'),
        route('admissions.offerings'),
        route('admissions.scholarships'),
        route('academics.departments'),
        route('administration.registrar'),
    ];
@endphp

<dialog id="site-search" data-site-search aria-label="Search the site"
    class="fixed inset-x-0 top-0 m-0 mx-auto mt-3 max-h-[calc(100dvh-1.5rem)] w-[calc(100%-1.5rem)] max-w-2xl flex-col overflow-hidden rounded-sm border border-slate-200 border-t-[3px] border-t-amber-400 bg-white p-0 text-slate-900 shadow-[0_24px_60px_-20px_rgba(30,27,75,0.55)] open:flex backdrop:bg-indigo-950/55 backdrop:backdrop-blur-[2px] sm:mt-[12vh] sm:max-h-[min(36rem,76vh)] motion-safe:open:animate-[academics-rise_0.16s_ease-out_both]">
    <div class="flex items-center gap-3 border-b border-slate-200 px-4 sm:px-5">
        <svg class="size-5 shrink-0 text-amber-700" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <circle cx="8.5" cy="8.5" r="5.75" />
            <path d="m13 13 4.25 4.25" stroke-linecap="round" />
        </svg>
        <label for="site-search-input" class="sr-only">Search</label>
        <input id="site-search-input" data-search-input type="search" autocomplete="off" spellcheck="false" enterkeyhint="go"
            role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="site-search-results"
            placeholder="What are you looking for?"
            class="min-w-0 flex-1 bg-transparent py-4 text-base text-indigo-950 placeholder:text-slate-400 focus:outline-none sm:py-5 sm:text-lg [&::-webkit-search-cancel-button]:hidden">
        <button type="button" data-search-close
            class="shrink-0 cursor-pointer rounded-sm border border-slate-200 px-2 py-1 text-xs font-medium text-slate-500 transition-colors hover:border-slate-300 hover:text-indigo-950 focus-visible:outline-2 focus-visible:outline-indigo-700">
            <span class="hidden sm:inline">Esc</span><span class="sm:hidden">Close</span>
        </button>
    </div>

    <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain" data-search-body>
        <p data-search-heading class="px-5 pt-4 pb-1 text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase sm:px-6">Suggested</p>
        <ul id="site-search-results" role="listbox" aria-label="Search results" data-search-results class="px-2 pb-2 sm:px-3"></ul>
        <div data-search-empty hidden class="px-5 pt-2 pb-8 sm:px-6">
            <p class="font-medium text-indigo-950">No page matches “<span data-search-term></span>”.</p>
            <p class="mt-1 text-sm text-slate-600">Try a college, program, office or person's name, or a shorter word.</p>
        </div>
    </div>

    <div class="hidden items-center gap-5 border-t border-slate-200 bg-stone-50 px-6 py-2.5 text-xs text-slate-500 sm:flex">
        <span><kbd class="font-sans font-semibold text-slate-700">↑</kbd> <kbd class="font-sans font-semibold text-slate-700">↓</kbd> to move</span>
        <span><kbd class="font-sans font-semibold text-slate-700">Enter</kbd> to open</span>
        <span><kbd class="font-sans font-semibold text-slate-700">Esc</kbd> to close</span>
    </div>

    {{-- Read out to screen readers when the results change. --}}
    <p data-search-status class="sr-only" aria-live="polite"></p>

    <script type="application/json" data-search-index>@json(['entries' => $searchIndex, 'suggested' => $suggested])</script>
</dialog>
