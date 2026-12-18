{{-- One titled section of an Academics page: <x-academics.section id="vision" title="VISION" icon="vision">...</x-academics.section> --}}
@props(['id', 'title', 'icon' => null])

<section id="{{ $id }}" aria-labelledby="{{ $id }}-title" {{ $attributes->merge(['class' => 'scroll-mt-28 border-t border-slate-300 pt-8 sm:pt-10']) }}>
    <div class="flex items-center gap-3">
        @if ($icon)
            <span class="grid size-9 shrink-0 place-items-center rounded-sm bg-indigo-950 text-amber-300">
                <x-academics.icon :name="$icon" class="size-[18px]" />
            </span>
        @endif
        <h2 id="{{ $id }}-title" class="font-display text-[1.75rem] leading-none font-semibold tracking-wide text-indigo-950 sm:text-[2rem]">{{ $title }}</h2>
    </div>
    <div class="mt-6 sm:mt-8">
        {{ $slot }}
    </div>
</section>
