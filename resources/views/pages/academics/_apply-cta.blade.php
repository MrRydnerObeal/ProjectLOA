{{-- Shared "ready to apply?" box at the bottom of the Academics pages. --}}
<div class="mt-16 grid gap-6 border-t-[3px] border-amber-400 bg-indigo-950 p-8 text-white sm:mt-20 sm:grid-cols-[1fr_auto] sm:items-center sm:p-10">
    <div>
        <p class="font-display text-2xl font-semibold sm:text-3xl">Ready to join Lyceum of Alabang?</p>
        <p class="mt-2 text-indigo-200">See the requirements and steps to enroll.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admissions.requirements') }}" class="rounded-sm bg-amber-400 px-5 py-3 font-semibold text-indigo-950 transition-colors hover:bg-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">Requirements</a>
        <a href="{{ route('admissions.procedures') }}" class="rounded-sm border border-white/40 px-5 py-3 font-semibold transition-colors hover:border-white hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">How to Enroll</a>
    </div>
</div>
