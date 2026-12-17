{{-- Tabs at the top of the portal pages. Pass $portal = 'student' or 'employee'. --}}
@php
    $tabs = [
        'portal.' . $portal => 'Dashboard',
        'portal.profile' => 'My Profile',
    ];
@endphp

<div class="border-b border-slate-200 bg-white">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4" aria-label="Portal">
        <ul class="flex gap-1">
            @foreach ($tabs as $name => $text)
                <li>
                    <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif
                        class="block border-b-2 px-4 py-3 text-sm font-semibold {{ request()->routeIs($name) ? 'border-amber-400 text-indigo-950' : 'border-transparent text-slate-600 hover:text-indigo-900' }}">
                        {{ $text }}
                    </a>
                </li>
            @endforeach
        </ul>
        {{-- TODO backend: make this a POST form to the logout route. --}}
        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-900">Log out</a>
    </nav>
</div>
