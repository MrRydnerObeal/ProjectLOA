<?php

// Read by this college's page and by Academics > Colleges & Departments.
// Page content. Keep the wording exactly as the department supplied it (including its spelling and punctuation).
$vision = 'Bachelor of Science in Customs Administration-Lyceum of Alabang envisions to produce ethically and socially Filipino broker professionals whose skills and competence are in compliance with the International standards and best customs practice.';

$mission = 'To offer an essential course that is needed in the growth of the country’s economy with the help of the competent and experienced Filipino Licensed Customs Brokers Professors, high-end facilities, and a recognized industry-based program in the Lyceum Alabang.';

$contacts = [
    ['name' => 'DR. ANTHONY A. CRISTOBAL', 'role' => 'Dean, Customs Administration', 'email' => 'anthony_bme@lyceumalabang.edu.ph'],
    ['name' => 'MS. JONALYN BONCOLMO', 'role' => 'Program Chair, BSCA', 'email' => 'jonalyn@lyceumalabang.edu.ph'],
];

// No link was supplied for this page, so it is shown as text only.
$socials = [
    'Loa – BSBA',
];

$programs = [
    [
        'slug' => 'bs-customs-administration',
        'name' => 'BACHELOR OF SCIENCE IN CUSTOMS ADMINISTRATION',
        'numbered' => false, // the supplied lists carry no numbers
        'peoIntro' => 'Three to five years after graduation, the BS in Customs Administration alumni shall:',
        'peos' => [
            'have career progression in their field of specialization;',
            'demonstrate globally competitive skills and Lycean values; and',
            'engage in community and/or national development.',
        ],
        'piloIntro' => 'At the completion of the BS in Customs Administration program, the students are expected to:',
        'pilos' => [
            'Articulate the provisions of tariff and customs laws, rules and regulations, as well as international trade laws and agreements.',
            'Perform the different customs valuation and classification concepts and application systems, techniques and remedies.',
            'Detect and prevent fraud in the area occupation',
            'Apply disaster management and risk reduction approaches',
            'Demonstrate self-confidence in dealing with clients, fellow professionals and various government agencies.',
            'Innovate supply chain and risk management approaches and methodologies.',
            'Demonstrate technological proficiency in the workplace.',
            'Introduce new ideas for the improvement of the practice of the profession as customs broker and as a supply chain practitioner.',
            'Preserve and promote “Filipino historical and cultural heritage” (based on RA 7722)',
        ],
    ],
];

return compact('vision', 'mission', 'contacts', 'socials', 'programs');
