<?php

// Read by this college's page and by Academics > Colleges & Departments.
// Page content. Keep the wording exactly as the department supplied it (including its spelling).
$vision = [
    'Academically excellent and ethically grounded in psychological science and practice',
    'Spiritually centered and inclusive, honoring diverse beliefs while upholding Christina values.',
    'Champions of mental health and human dignity, committed to transformative education and service.',
    'Catalysts of institutional excellence, producing graduates who uplift the reputation of Lyceum of Alabang and contribute meaningfully to society.',
];

$mission = [
    'Nurturing holistic faculty development through continuous personal, professional, and spiritual formation.',
    'Integrating psychological knowledge with moral integrity and cultural sensitivity in values-based instruction.',
    'Leading research and community outreach that promote mental wellness, faith-driven advocacy, and social responsibility.',
    'Providing transformative learning experiences that empower students to become competent professionals and strengthen the institution’s mission of nation-building.',
];

$contacts = [
    ['name' => 'DR. LOIS EUNICE JEMIMA LOPEZ', 'role' => 'Dean, Arts and Sciences', 'email' => 'lej.lopez.college@lyceumalabang.edu.ph'],
];

$social = [
    'name' => 'Pneuma Psychology Society -Lyceum of Alabang',
    'url' => 'https://web.facebook.com/PneumaPsychologySocietyLoa',
];

$programs = [
    [
        'slug' => 'bs-psychology',
        'name' => 'BACHELOR OF SCIENCE IN PSYCHOLOGY',
        'images' => [
            'emblem' => 'images/Academics/COLLEGE OF ARTS AND SCIENCES PICTURES/banner of College of Arts and Science.png',
            'students' => 'images/Academics/COLLEGE OF ARTS AND SCIENCES PICTURES/Official Faily Uniform Guide for PSychology.png',
            'watermark' => 'images/Academics/COLLEGE OF ARTS AND SCIENCES PICTURES/TRIDENT.png',
        ],
        'peoIntro' => 'Three to five years after graduation, the BS in Psychology alumni shall:',
        'peos' => [
            'have career progression in their field of specialization;',
            'demonstrate globally competitive skills and Lycean values; and',
            'engage in community and/or national development.',
        ],
        'piloIntro' => 'At the completion of the BS in Psychology program, the students are expected to:',
        'pilos' => [
            'Demonstrate the capability to discuss and analyze the major theories and concepts in psychology (knowledge in psychology).',
            'Demonstrate and apply the methods of psychological inquiry in building knowledge on local culture and context {psychological research).',
            'Demonstrate and apply psychological theories and methods in personal and professional setting (application for psychology).',
            'Demonstrate capability for self-reflection and independent learning in graduate education or in professional context. (independent learning).',
            'Demonstrate professional and ethical behaviors in research and practice in Psychology (ethics).',
            'Demonstrate harmonious interpersonal relationships with colleagues, clients and others in diverse cultural settings (interpersonal skills).',
            'Demonstrate the ability to conduct psychological assessments and evaluation (psychological assessments).',
        ],
    ],
];

return compact('vision', 'mission', 'contacts', 'social', 'programs');
