{{--
    Section heading for the Arts and Sciences page: title and a thin rule, with a gold icon except on Vision and Mission.
    Needs $id (also the icon name) and $title.
--}}
<div class="flex items-center gap-3">
    @unless (in_array($id, ['vision', 'mission'], true))
        <x-academics.icon :name="$id" class="size-7 shrink-0 text-[#a67c2e]" />
    @endunless
    <h2 id="{{ $id }}-title" class="font-display text-[1.6rem] -translate-y-px leading-none font-semibold tracking-wide text-indigo-950 sm:text-[1.9rem]">{{ $title }}</h2>
    <span class="ml-2 h-px min-w-6 flex-1 bg-[#b8924a]/50" aria-hidden="true"></span>
</div>
