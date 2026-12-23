<?php

// Site search (navbar). Every entry points at a page or section the site already links to; nothing here adds a page.
// Each entry: 't' title (shown), 'g' where it is (shown under the title), 'u' address, 'k' extra search words (not shown),
// 'r' rank group: 0 page, 1 college, 2 program, 3 college section, 4 person. Lower ranks first when two results tie.
// Titles and names come from the same lists the navbar and the college pages use, so they always match the site's wording.
// Behaviour: resources/js/components/site-search.js.

$entries = [];
$add = function (string $title, string $group, string $url, string $keywords = '', int $rank = 0) use (&$entries) {
    $entries[] = ['t' => trim($title), 'g' => trim($group), 'u' => $url, 'k' => $keywords, 'r' => $rank];
};

$add('Home', 'Lyceum of Alabang', route('home'), 'homepage main start');

// About Us (navbar order).
foreach ([
    'about.philosophy' => ['Educational Philosophy', 'vision mission core values goals objectives'],
    'about.background' => ['Institutional Background', 'history about school'],
    'about.seal' => ['LOA Seal', 'logo emblem symbol'],
    'about.hymn' => ['Lyceum Hymn', 'song anthem lyrics'],
    'about.data-privacy' => ['Data Privacy Statement', 'privacy policy personal information'],
    'about.board-of-trustees' => ['Board of Trustees', 'bot trustees board'],
] as $route => [$title, $keywords]) {
    $add($title, 'About Us', route($route), $keywords);
}

// Admissions. Test Results is display-only in the navbar, so it is left out here too.
$add('Program Offerings', 'Admissions', route('admissions.offerings'), 'programs courses degrees offered');
$add('Requirements and Procedure', 'Admissions', route('admissions.requirements'), 'enroll enrollment enrol apply application admission how to enroll documents');
$add('Admission Requirements', 'Admissions · Requirements and Procedure', route('admissions.requirements') . '#admission-requirements', 'enroll enrollment documents needed', 3);
$add('Admission Procedure', 'Admissions · Requirements and Procedure', route('admissions.requirements') . '#admission-procedure', 'enroll enrollment steps how to enroll apply', 3);
$add('Scholarships and Grants', 'Admissions', route('admissions.scholarships'), 'scholarship grant discount financial aid');

// Academics.
$add('Senior High School', 'Academics', route('academics.shs'), 'shs grade 11 12 strand');
$add('Tech-Voc Education', 'Academics', route('academics.tech-voc'), 'techvoc tech voc technical vocational tesda');
$add('Colleges & Departments', 'Academics', route('academics.departments'), 'colleges departments list all');
$add('College', 'Academics', route('academics.college'), 'college programs all programs tertiary');
$add('Colleges Directory', 'Academics', route('academics.directory'), 'faculty staff people deans');

// Colleges, their sections, programs and people. Search words for program abbreviations students use.
$programWords = [
    'bs-psychology' => 'bspsych psych',
    'bs-accountancy' => 'bsa accounting',
    'bs-business-administration' => 'bsba marketing management financial management human resources development hr hrdm hrm',
    'bs-computer-science' => 'bscs cs',
    'bs-information-technology' => 'bsit it',
    'bs-criminology' => 'bscrim crim',
    'bs-customs-administration' => 'bsca customs',
    'elementary-education' => 'beed',
    'secondary-education' => 'bsed english mathematics math filipino',
    'bs-industrial-engineering' => 'bsie',
    'bs-computer-engineering' => 'bscpe cpe',
    'bs-real-estate-management' => 'bsrem',
    'bs-hospitality-management' => 'bshm hotel restaurant',
    'bs-tourism-management' => 'bstm',
];
$collegeWords = [
    'arts-and-sciences' => 'cas psychology',
    'accountancy' => 'coa accounting',
    'business-administration' => 'cba business bsba',
    'computer-studies' => 'ccs computer it',
    'customs-administration' => 'customs',
    'criminal-justice' => 'ccj criminology',
    'education' => 'coed teacher teaching',
    'engineering' => 'coe',
    'real-estate-management' => 'real estate',
    'tourism-and-hospitality-management' => 'cthm tourism hospitality',
];
$sections = require __DIR__ . '/cas-sections.php';

foreach (require __DIR__ . '/colleges.php' as $slug => $college) {
    $page = route($college['route']);
    $add($college['name'], 'Academics · Colleges', $page, $collegeWords[$slug] ?? '', 1);

    foreach ($sections as $id => $label) {
        $add($label, $college['name'], $page . '#' . $id, '', 3);
    }
    $add('DIRECTORY', $college['name'], route('academics.directory', ['college' => $slug]), 'faculty staff people', 3);

    foreach ($college['programs'] ?? [] as $program) {
        if (empty($program['slug'])) {
            continue;
        }
        $add($program['name'], $college['name'], route('academics.program', $program['slug']), ($programWords[$program['slug']] ?? '') . ' ' . implode(' ', $program['majors'] ?? []), 2);
    }

    foreach ($college['contacts'] ?? [] as $contact) {
        if (! empty($contact['name'])) {
            $add($contact['name'], trim(($contact['role'] ?? '') . ' · ' . $college['name'], ' ·'), $page . '#contact', $contact['role'] ?? '', 4);
        }
    }
}

// Admin and Offices, in the school's order.
$officeWords = [
    'administration.vice-president' => 'vp',
    'administration.vp-finance' => 'vp',
    'administration.vp-administration' => 'vp',
    'administration.vp-planning-development' => 'vp',
    'administration.vp-basic-education' => 'vp',
    'administration.vpaa' => 'vp vpaa academic affairs',
    'administration.registrar' => 'registrar records',
    'administration.student-affairs' => 'osa',
    'administration.finance' => 'cashier tuition payment fees',
    'administration.library' => 'library books',
    'administration.guidance-counseling' => 'guidance counselling counselor',
    'administration.career-placement' => 'career jobs placement',
    'administration.medical-dental' => 'clinic doctor dentist nurse health',
    'administration.sports-cultural' => 'sports athletics culture arts',
    'administration.it-management' => 'it ict mis technology',
    'administration.physical-facilities' => 'facilities maintenance',
];
$add('Admin and Offices', 'Admin and Offices', route('administration.offices'), 'offices administration departments');
foreach (require __DIR__ . '/admin-offices.php' as $column) {
    foreach ($column as $office => $route) {
        $add($office, 'Admin and Offices', route($route), $officeWords[$route] ?? '');
    }
}

// Student Life and News & Events (navbar order).
$add('Publications', 'Student Life', route('student-life.publications'), 'newspaper school paper');
$add('Organizations', 'Student Life', route('student-life.organizations'), 'orgs clubs student organizations');
$add('Activities', 'Student Life', route('student-life.activities'), 'student activities');
$add('Achievements', 'Student Life', route('student-life.achievements'), 'awards');
$add('News', 'News & Events', route('news.index'), 'announcements updates');
$add('Events', 'News & Events', route('events.index'), 'calendar schedule');

$add('Login', 'Student and Employee Portal', route('login'), 'log in sign in portal student portal employee portal account');

// One entry per title and address: the first one listed wins, so nothing is offered twice. (People share
// their college's #contact address with its CONTACT DETAILS section, so the title is part of the check.)
return collect($entries)->unique(fn ($entry) => $entry['u'] . '|' . $entry['t'])->values()->all();
