{{-- Reusable native <dialog> lightbox for the Campus Life Gallery. --}}
<dialog
    data-gallery-lightbox
    closedby="any"
    aria-labelledby="lightbox-caption"
    class="gallery-lightbox m-auto w-[min(94vw,60rem)] max-h-[92dvh] overflow-visible bg-transparent p-0 text-white shadow-none outline-none"
>
    <div data-lightbox-shell class="relative flex flex-col gap-4 rounded-2xl bg-indigo-950/95 p-3 shadow-2xl ring-1 ring-white/15 sm:p-5">
        <div class="flex items-center justify-between gap-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-amber-300">
                <span data-lightbox-category></span>
                <span aria-hidden="true" class="mx-2 text-white/30">&middot;</span>
                <span data-lightbox-counter class="font-medium text-indigo-100/80 normal-case tracking-normal"></span>
            </p>

            <button
                type="button"
                data-lightbox-close
                aria-label="Close image preview"
                class="inline-flex size-10 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
            >
                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 5l10 10M15 5 5 15" stroke-linecap="round" />
                </svg>
            </button>
        </div>

        <div class="relative flex items-center justify-center overflow-hidden rounded-xl bg-slate-950">
            <img
                data-lightbox-img
                src=""
                alt=""
                class="hidden max-h-[68dvh] w-full object-contain"
            >

            <div
                data-lightbox-placeholder
                role="img"
                aria-label=""
                class="flex aspect-[4/3] max-h-[68dvh] w-full items-center justify-center bg-white"
            >
                <span data-lightbox-placeholder-label class="text-lg font-semibold tracking-[0.22em] text-slate-400 uppercase sm:text-2xl"></span>
            </div>

            <button
                type="button"
                data-lightbox-prev
                aria-label="Previous photograph"
                class="absolute left-3 top-1/2 inline-flex size-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/25 bg-indigo-950/80 text-white shadow-md backdrop-blur-xs transition-colors hover:bg-indigo-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
            >
                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12.5 15 7.5 10l5-5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <button
                type="button"
                data-lightbox-next
                aria-label="Next photograph"
                class="absolute right-3 top-1/2 inline-flex size-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/25 bg-indigo-950/80 text-white shadow-md backdrop-blur-xs transition-colors hover:bg-indigo-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
            >
                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m7.5 5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <p id="lightbox-caption" data-lightbox-caption class="text-sm leading-relaxed text-indigo-100 sm:text-base"></p>
    </div>
</dialog>
