<?php

// Read by this college's page and by Academics > Colleges & Departments.
// Page content. Keep the wording exactly as the department supplied it (including its spelling).
$vision = 'To be a leading center of excellence in accountancy education in the Philippines, fostering innovation, integrity and global competitiveness in the accounting profession.';

$mission = 'Our mission is to provide high-quality, practical, and ethically grounded education in accountancy. We aim to equip students with the technical skills, critical thinking, and professional values necessary to excel in the global accounting landscape and contribute to the sustainable development of businesses and societies.';

$contacts = [
    ['name' => 'ATTY. JOHN TITAN', 'role' => 'Dean, Accountancy', 'email' => 'att.johntitan@titanlaw.ph/ jtitan888@yahoo.com'],
    ['name' => 'MR. CESAR V. RAMIREZ, CPA', 'role' => 'Program Chair, BSA', 'email' => 'cesar_bme@lyceumalabang.edu.ph'],
];

// No link was supplied for this page, so it is shown as text only.
$social = [
    'name' => 'JPIA – Lyceum of Alabang (Official)',
];

$programs = [
    [
        'slug' => 'bs-accountancy',
        'name' => 'BACHELOR OF SCIENCE IN ACCOUNTANCY',
        'numbered' => false, // the supplied lists carry no numbers
        'images' => [
            'emblem' => 'images/Academics/COLLEGE OF ACCOUNTANCY PICTURES/BANNER of College of Accountancy.png',
            'students' => 'images/Academics/COLLEGE OF ACCOUNTANCY PICTURES/PICTURE COLLEGE OF ACCOUNTANCY.png',
            'studentsAlt' => 'Two Accountancy students in business attire',
            'watermark' => 'images/Academics/COLLEGE OF ACCOUNTANCY PICTURES/COLLEGE OF ACCOUNTANCY LOGO.png',
        ],
        'peoIntro' => 'Three to five years after graduation, the BS in Accountancy alumni shall:',
        'peos' => [
            'have career progression in their field of specialization;',
            'demonstrate globally competitive skills and Lycean values; and',
            'engage in community and/or national development.',
        ],
        'piloIntro' => 'At the completion of the BS in Accountancy program, the students are expected to:',
        'pilos' => [
            'Comprehensive knowledge and technical proficiency in financial accounting, cost accounting, taxation, accounting information systems, and management control to analyze and resolve complex business problems from both global and strategic perspectives.',
            'Conduct independent accounting research by critically reviewing relevant literature and applying appropriate accounting theories and methodologies to contribute to the body of knowledge.',
            'Leverage technology to capture financial and non-financial data, generate insightful reports, and make informed business decisions.',
            'Apply accounting knowledge and skills to successfully meet the requirements of professional licensure examinations and certifications.',
            'Exhibit a strong commitment to ethical practice, corporate citizenship, and social responsibility in all aspects of professional accounting.',
            'Consider the general requirements for disclosure and sustainability of related financial information and impact of climate changes in all aspects of the accounting profession.',
        ],
    ],
];

return compact('vision', 'mission', 'contacts', 'social', 'programs');
