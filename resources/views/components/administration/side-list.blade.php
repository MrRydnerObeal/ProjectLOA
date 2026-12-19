{{-- Side list for switching between offices: <x-administration.side-list group="Offices" /> (or group="Administration"). --}}
@props(['group'])

@php $links = (require resource_path('data/admin-offices.php'))[$group]; @endphp

<nav aria-labelledby="office-list-title" class="self-start border border-t-[3px] border-slate-200 border-t-amber-400 bg-white">
    <h2 id="office-list-title" class="px-5 pt-5 pb-4 font-display text-2xl leading-none font-semibold text-indigo-950">{{ $group }}</h2>
    <ul class="divide-y divide-slate-200 border-t border-slate-200">
        @foreach ($links as $office => $route)
            @php $isCurrent = request()->routeIs($route); @endphp
            <li>
                <a href="{{ route($route) }}" @if ($isCurrent) aria-current="page" @endif
                    class="block px-5 py-3 text-sm leading-snug transition-colors duration-150 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700 {{ $isCurrent ? 'bg-indigo-950 font-semibold text-white' : 'text-slate-700 hover:bg-stone-100 hover:text-indigo-950' }}">{{ $office }}</a>
            </li>
        @endforeach
    </ul>
</nav>
