<?php

// The registered colleges, in the same order as the Academics menu (slug => name, page route and content).
// Used by Academics > Colleges & Departments. The content of each college lives in resources/data/colleges/{slug}.php.
//
// In this feature a college's departments are its degree programs. Each program's 'slug' is its address:
// /academics/programs/{slug}. A program may also carry the keys below; each section shows only once it has content.
//     'images' => ['emblem' => ..., 'students' => ..., 'watermark' => ...]
//     'achievements' => [['title' => ..., 'date' => ..., 'text' => ..., 'image' => ..., 'alt' => ...]]
//     'activities' => same keys as achievements (only 'title' is required)
//     'gallery' => [['image' => ..., 'caption' => ...]]
// Image paths start from public/, e.g. 'images/Academics/...'. Use only content and photos the college has supplied.
$content = fn (string $slug) => require __DIR__ . "/colleges/{$slug}.php";

return collect([
    'arts-and-sciences' => 'College of Arts and Sciences',
    'accountancy' => 'College of Accountancy',
    'business-administration' => 'College of Business Administration',
    'computer-studies' => 'College of Computer Studies',
    'customs-administration' => 'College of Customs Administration',
    'criminal-justice' => 'College of Criminal Justice',
    'education' => 'College of Education',
    'engineering' => 'College of Engineering',
    'real-estate-management' => 'College of Real Estate Management',
    'tourism-and-hospitality-management' => 'College of Tourism and Hospitality Management',
])->map(fn ($name, $slug) => ['name' => $name, 'route' => "academics.{$slug}"] + $content($slug))->all();
