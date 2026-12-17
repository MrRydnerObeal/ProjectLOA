{{-- Administration officer page body: photo + name on the left, message on the right (the slot). --}}
@props(['position', 'name' => null, 'photo' => null])

<section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
    <div class="grid gap-10 md:grid-cols-[18rem_1fr]">
        <figure>
            <x-photo :src="$photo" :alt="$name ?? $position" label="Official photo" class="aspect-[4/5] w-full rounded-2xl" />
            <figcaption class="mt-4">
                <p class="text-lg font-semibold text-slate-900">{{ $name ?? 'Name of the ' . $position }}</p>
                <p class="text-sm font-medium text-indigo-800">{{ $position }}</p>
            </figcaption>
        </figure>

        <article>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Message from the {{ $position }}</h2>
            <div class="mt-3 h-1 w-12 rounded-full bg-amber-400"></div>
            <div class="mt-6 space-y-4 leading-relaxed text-slate-700">
                {{ $slot }}
            </div>
        </article>
    </div>
</section>
