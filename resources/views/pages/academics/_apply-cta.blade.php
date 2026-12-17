{{-- Shared "ready to apply?" box at the bottom of the Academics pages. --}}
<div class="mt-16 flex flex-col items-start justify-between gap-6 rounded-2xl bg-indigo-950 p-8 text-white sm:flex-row sm:items-center">
    <div>
        <p class="text-xl font-bold">Ready to join Lyceum of Alabang?</p>
        <p class="mt-1 text-indigo-200">See the requirements and steps to enroll.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admissions.requirements') }}" class="rounded-md bg-amber-400 px-5 py-3 font-semibold text-indigo-950 hover:bg-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">Requirements</a>
        <a href="{{ route('admissions.procedures') }}" class="rounded-md border border-white/40 px-5 py-3 font-semibold hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">How to Enroll</a>
    </div>
</div>
