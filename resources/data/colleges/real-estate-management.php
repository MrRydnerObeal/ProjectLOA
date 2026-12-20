<?php

// Read by this college's page and by Academics > Colleges & Departments.
// Page content. Keep the wording exactly as the department supplied it.
$vision = 'To be the leading real estate management education in the Philippines through quality education and development.';

$mission = 'Enhancement and development of professional quality education in Real Estate Management through effective teaching methodologies and professional development.';

$contacts = [
    ['name' => 'DR. EDUARDO G. ONG', 'role' => 'Dean, Real Estate Management', 'email' => 'bsrem@lyceumalabang.edu.ph'],
    ['name' => 'MS. ANN V. VILLAREAL', 'role' => 'Program Chair, BSREM', 'email' => 'bsrem@lyceumalabang.edu.ph'],
];

$socials = [
    'Lyceum of Alabang BS Real Estate Management',
];

$programs = [
    [
        'slug' => 'bs-real-estate-management',
        'name' => 'BACHELOR OF SCIENCE IN REAL ESTATE MANAGEMENT',
        'numbered' => false, // the supplied lists carry no numbers
        'peoIntro' => 'Three to five years after graduation, the BS in Real Estate Management alumni shall:',
        'peos' => [
            'have career progression in their field of specialization;',
            'demonstrate globally competitive skills and Lycean values; and',
            'engage in community and/or national development.',
        ],
        'piloIntro' => 'At the completion of the BS in Real Estate Management program, the students are expected to:',
        'pilos' => [
            'Offer or render professional advice and judgment on: (i) the acquisition, enhancement, preservation, utilization or disposition of land or improvements thereon; and (ii) the conception, planning, management and development of real estate projects. “',
            'Perform or render or offer to perform services in estimating and arriving at an opinion of or act as an expert on real estate values, such services of which shall be finally rendered by the preparation of the report in acceptable written form.',
            'Act as an agent of a party in a real estate transaction to offer, advertise, solicit, list, promote, mediate, negotiate or effect the meeting of the minds on the sale, purchase, exchange, mortgage, lease or joint venture, or other similar transactions on real estate or any interest therein.',
            'Perform service for, and on behalf of a real estate broker who is registered and licensed for or in expectation of a share in the commission, professional fee, compensation or other valuable considerations.',
            'Conduct feasibility studies and other business research/plans related to real estate.',
            'Explain the concepts, approaches, and techniques of environmental conservation as applied to the real estate industry.',
            'Know and understand the country’s national development thrusts, concerns, socio-economic and real estate indicators.',
            'Preserve and promote “Filipino historical and cultural heritage” (based on RA 7722)',
        ],
    ],
];

return compact('vision', 'mission', 'contacts', 'socials', 'programs');
