{{-- Splash screen on the home page. Shows once per browser tab; click or press any key to skip. --}}
<div data-splash class="splash fixed inset-0 z-50 flex items-center justify-center bg-indigo-950" aria-hidden="true">
    <img src="{{ asset('images/splash-bg.jpg') }}" alt="" class="absolute inset-0 size-full object-cover opacity-40">

    <div class="relative flex flex-col items-center px-4 text-center text-white">
        <img src="{{ asset('images/loa-logo.png') }}" alt="" class="splash-logo size-36 rounded-full shadow-2xl ring-4 ring-white/20 sm:size-48">
        <p class="splash-title mt-6 text-2xl font-bold tracking-tight sm:text-4xl">Lyceum of Alabang</p>
        <div class="splash-title mt-4 h-1 w-16 rounded-full bg-amber-400"></div>
    </div>
</div>
