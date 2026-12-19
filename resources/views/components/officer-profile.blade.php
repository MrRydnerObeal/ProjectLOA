{{-- Admin and Offices officer page body: photo + name, message (the slot), then the side list of the other officers. --}}
@props(['position', 'name' => null, 'photo' => null])

<div class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:py-16 lg:grid-cols-[1fr_20rem] lg:gap-14">
    <section class="grid content-start gap-10 md:grid-cols-[14rem_1fr] lg:grid-cols-[12rem_1fr] lg:gap-8 xl:grid-cols-[14rem_1fr] xl:gap-10">
        <figure class="max-w-72 border-t-[3px] border-amber-400">
            <x-photo :src="$photo" :alt="$name ?? $position" label="Official photo" class="aspect-[4/5] w-full" />
            <figcaption class="mt-5">
                <p class="font-display text-2xl leading-tight font-semibold text-indigo-950">{{ $name ?? 'Name of the ' . $position }}</p>
                <p class="mt-1 text-sm font-medium text-indigo-800">{{ $position }}</p>
            </figcaption>
        </figure>

        <article class="border-t border-slate-300 pt-8">
            <h2 class="font-display text-[1.75rem] leading-tight font-semibold text-balance text-indigo-950 sm:text-[2rem]">Message from the {{ $position }}</h2>
            <div class="mt-6 max-w-[68ch] space-y-4 leading-relaxed text-slate-700">
                {{ $slot }}
            </div>
        </article>
    </section>

    <x-administration.side-list group="Administration" />
</div>
