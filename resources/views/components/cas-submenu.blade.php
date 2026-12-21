{{--
    Section links of a college page and its Directory entry, shown under its item in the Academics panel (navbar).
    All college pages have the same sections, listed in resources/data/cas-sections.php.
    From 1280px the panel widens and they fill a middle column; below that they expand underneath the item.
    align - top, middle or bottom: from 1280px, the edge of the item the list lines up with, so it stays inside the panel.
    Behaviour: resources/js/components/cas-submenu.js.
--}}
@props(['label', 'route', 'align' => 'top'])

@php
    $slug = Str::after($route, 'academics.');
    $listId = $slug . '-submenu';
    $links = collect(require resource_path('data/cas-sections.php'))
        ->map(fn ($text, $id) => ['text' => $text, 'href' => route($route) . '#' . $id])
        ->push(['text' => 'DIRECTORY', 'href' => route('academics.directory', ['college' => $slug])]);
@endphp

<button type="button" data-cas-toggle aria-expanded="false" aria-controls="{{ $listId }}" aria-label="{{ $label }}"
    class="group absolute top-0 right-0 grid h-9 w-11 cursor-pointer place-items-center rounded-md text-amber-700 transition-colors hover:text-indigo-950 focus-visible:outline-2 focus-visible:outline-indigo-700">
    <svg class="size-4 transition-transform group-aria-expanded:rotate-180 motion-reduce:transition-none xl:rotate-90 xl:group-aria-expanded:rotate-90" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" /></svg>
</button>
{{-- xl: the middle column is 16rem; the list is 14rem with 1rem either side, plus the 1rem padding of the Colleges column. --}}
<ul id="{{ $listId }}" data-cas-list
    class="mt-1 mb-2 ml-5 hidden divide-y divide-slate-200 border-l-2 border-amber-400 bg-stone-50 xl:absolute {{ ['top' => 'xl:top-0', 'middle' => 'xl:top-1/2 xl:-translate-y-1/2', 'bottom' => 'xl:bottom-0'][$align] }} xl:right-[calc(100%+2rem)] xl:m-0 xl:w-56 xl:transition-opacity xl:duration-150 xl:starting:opacity-0">
    @foreach ($links as $item)
        <li>
            <a href="{{ $item['href'] }}" class="flex items-center gap-2 px-4 py-3 text-sm leading-snug text-slate-700 transition-colors hover:bg-indigo-50 hover:text-indigo-950 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700">
                <svg class="size-4 shrink-0 text-amber-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m8 5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                <span>{{ $item['text'] }}</span>
            </a>
        </li>
    @endforeach
</ul>
