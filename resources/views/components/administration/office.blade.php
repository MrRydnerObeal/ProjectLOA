{{--
    Page of one office: <x-administration.office name="Library Facilities">official information</x-administration.office>
    While the slot is empty, a short notice shows instead.
--}}
@props(['name'])

<x-administration.hero :title="$name" />

<div class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[1fr_20rem] lg:gap-14">
    <div class="border-t border-slate-300 pt-8">
        <div class="max-w-[68ch] space-y-4 leading-relaxed text-slate-700">
            @if (trim($slot) !== '')
                {{ $slot }}
            @else
                <p class="text-lg">Information about this office will be posted here.</p>
            @endif
        </div>
    </div>

    <x-administration.side-list group="Offices" />
</div>
