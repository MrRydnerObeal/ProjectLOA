@php
    $quickServices = [
        ['route' => 'admissions.procedures', 'title' => 'How to Enroll', 'text' => 'Step-by-step admission process.'],
        ['route' => 'admissions.test-results', 'title' => 'Test Results', 'text' => 'Check your entrance exam result.'],
        ['route' => 'admissions.scholarships', 'title' => 'Scholarships', 'text' => 'Grants and financial aid.'],
        ['route' => 'login', 'title' => 'Student Portal', 'text' => 'Grades, schedule and records.'],
        ['route' => 'login', 'title' => 'Employee Portal', 'text' => 'Faculty and staff access.'],
        ['route' => 'services.consultation', 'title' => 'Consultation', 'text' => 'Send us a question.'],
    ];
@endphp

<section class="relative z-10 mx-auto -mt-10 max-w-6xl px-4" aria-labelledby="quick-services-title">
    <h2 id="quick-services-title" class="sr-only">Quick services</h2>
    <ul class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-lg sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        @foreach ($quickServices as $service)
            <li>
                <a href="{{ route($service['route']) }}"
                    class="block h-full rounded-xl p-4 transition-colors hover:bg-indigo-50 focus-visible:outline-2 focus-visible:outline-indigo-700">
                    <span class="block font-semibold text-indigo-950">{{ $service['title'] }}</span>
                    <span class="mt-1 block text-sm text-slate-600">{{ $service['text'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
