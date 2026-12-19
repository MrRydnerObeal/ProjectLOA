{{-- Reusable editorial news card. Set :featured="true" for the primary featured story. --}}
@props([
    'post',
    'featured' => false,
])

<article class="h-full">
    <a
        href="{{ route('news.show', $post['slug']) }}"
        class="{{ $featured
            ? 'group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-[border-color,box-shadow] duration-200 hover:border-indigo-200 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700'
            : 'group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-[border-color,box-shadow] duration-200 hover:border-indigo-200 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700 lg:flex-row' }}"
    >
        <div
            class="{{ $featured
                ? 'relative aspect-[16/10] w-full overflow-hidden bg-slate-100 lg:min-h-[16rem] lg:flex-1 lg:aspect-auto'
                : 'relative aspect-video w-full overflow-hidden bg-slate-100 lg:aspect-auto lg:w-44 lg:shrink-0' }}"
        >
            <x-photo
                :src="$post['image'] ?? null"
                :alt="$post['title']"
                label="News photo"
                loading="lazy"
                decoding="async"
                class="size-full transition-transform duration-500 ease-out motion-safe:group-hover:scale-105"
            />
        </div>

        <div class="{{ $featured ? 'p-6 sm:p-7' : 'flex flex-1 flex-col justify-center p-5 sm:p-6' }}">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">
                {{ $post['date'] }}
            </p>
            <h3 class="{{ $featured
                ? 'mt-2 text-xl font-bold tracking-tight text-slate-900 transition-colors group-hover:text-indigo-950 sm:text-2xl'
                : 'mt-1.5 text-lg font-bold tracking-tight text-slate-900 transition-colors group-hover:text-indigo-950' }}">
                {{ $post['title'] }}
            </h3>
            <p class="{{ $featured
                ? 'mt-3 text-sm leading-relaxed text-slate-600 sm:text-base'
                : 'mt-2 text-sm leading-relaxed text-slate-600' }}">
                {{ $post['excerpt'] }}
            </p>
            @if ($featured)
                <p class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-900">
                    <span>Read story</span>
                    <span aria-hidden="true" class="transition-transform duration-200 motion-safe:group-hover:translate-x-1">&rarr;</span>
                </p>
            @endif
        </div>
    </a>
</article>
