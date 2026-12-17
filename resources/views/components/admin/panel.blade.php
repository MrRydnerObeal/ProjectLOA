{{-- White box for admin pages: <x-admin.panel title="Hero Banner"> ... </x-admin.panel>. Put buttons in <x-slot:actions>. --}}
@props(['title' => null, 'flush' => false])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm']) }}>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-900">{{ $title }}</h2>
            @isset($actions)
                <div class="flex flex-wrap gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div class="{{ $flush ? '' : 'p-6' }}">
        {{ $slot }}
    </div>
</section>
