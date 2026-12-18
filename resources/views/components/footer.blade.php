@php
    // Footer link columns. 'route' is a route name from routes/web.php; 'url' is a direct link; neither means "#" for now.
    $externalLinks = [
        ['text' => 'Commission on Higher Education (CHED)', 'url' => 'https://ched.gov.ph'],
        ['text' => 'Technical Education and Skills Development Authority (TESDA)', 'url' => 'https://www.tesda.gov.ph'],
        ['text' => 'Private Education Assistance Committee (PEAC)', 'url' => 'https://peac.org.ph'],
    ];

    // TODO: Gallery and Calendar of Activities have no pages yet, so they link to "#".
    $otherLinks = [
        ['text' => 'Publications', 'route' => 'student-life.publications'],
        ['text' => 'Gallery'],
        ['text' => 'News and Events', 'route' => 'news.index'],
        ['text' => 'Calendar of Activities'],
    ];

    $heading = 'text-sm font-bold uppercase tracking-[0.12em] text-[#4672b0]';
    $link = 'underline-offset-2 transition-colors hover:text-[#4672b0] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#4672b0]';
@endphp

<footer>
    {{-- Gold band: soft radial highlights stand in for the paper texture in the reference. --}}
    <div class="bg-[#ffc700] bg-[radial-gradient(ellipse_at_20%_0%,rgba(255,224,102,0.7),transparent_60%),radial-gradient(ellipse_at_90%_100%,rgba(240,170,0,0.45),transparent_55%)] text-[#1a1a1a]">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 md:gap-12 md:py-16">
            <div>
                <h2 class="{{ $heading }}">Contact Us</h2>
                <ul class="mt-3 space-y-1 leading-relaxed">
                    <li>Telephone Number/s : (02) 8856-9323 | 8856-9324</li>
                    <li>Fax Number: 861-5100</li>
                    <li>Address: Lyceum Alabang – Main Bldg. Km. 30 National Road, Tunasan, Muntinlupa City</li>
                    <li>Follow us on Facebook:
                        <a href="https://www.facebook.com/LyceumOfAlabang" target="_blank" rel="noopener noreferrer" class="{{ $link }}">Lyceum of Alabang, Inc</a>
                    </li>
                </ul>
            </div>

            <nav aria-label="External links">
                <h2 class="{{ $heading }}">External Links</h2>
                <ul class="mt-3 space-y-1 leading-relaxed">
                    @foreach ($externalLinks as $item)
                        <li><a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="{{ $link }}">{{ $item['text'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="Other links">
                <h2 class="{{ $heading }}">Other Links</h2>
                <ul class="mt-3 space-y-1 leading-relaxed">
                    @foreach ($otherLinks as $item)
                        <li><a href="{{ isset($item['route']) ? route($item['route']) : '#' }}" class="{{ $link }}">{{ $item['text'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </div>

    <div class="bg-[#22262b] text-slate-300">
        <p class="mx-auto max-w-6xl px-4 py-5 text-center text-sm">
            &copy; {{ date('Y') }} Lyceum of Alabang. All rights reserved.
        </p>
    </div>
</footer>
