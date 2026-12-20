<?php

// Read by this college's page and by Academics > Colleges & Departments.
// Page content. Keep the wording exactly as the department supplied it.
// Vision and Mission were supplied as "." only, and the social media page was left empty: shown as supplied until the department sends them.
$vision = '.';

$mission = '.';

$contacts = [
    ['name' => 'DR. CAMILLE FRANCISCO ', 'role' => 'Dean, Criminal Justice', 'email' => 'camillef_crim@lyceumalabang.edu.ph'],
];

$socials = [];

$programs = [
    [
        'slug' => 'bs-criminology',
        'name' => 'BACHELOR OF SCIENCE IN CRIMINOLOGY',
        'numbered' => false, // the supplied lists carry no numbers
        'peoIntro' => 'Three to five years after graduation, the BS in Criminology alumni shall:',
        'peos' => [
            'have career progression in their field of specialization;',
            'demonstrate globally competitive skills and Lycean values; and',
            'engage in community and/or national development.',
        ],
        'piloIntro' => 'At the completion of the BS in Criminology program, the students are expected to:',
        'pilos' => [
            'Conduct criminological research on crimes, crime causation, deviant behavior, victims, and offenders utilizing appropriate methodologies and theoretical frameworks.',
            'Internalize and uphold human rights and promote victim welfare in all facets of criminal justice practice.',
            'Demonstrate broad knowledge and professional competence in law enforcement administration, public safety, and criminal justice practice.',
            'Utilize the principles and techniques of criminalistics and forensic science in the detection, investigation, and resolution of crimes.',
            'Apply the principles of criminal law, rules on evidence, and criminal procedure in the performance of duties within the justice system.',
            'Ensure the welfare, rehabilitation, and reintegration of offenders into the community by implementing restorative justice and correctional programs.',
        ],
    ],
];

return compact('vision', 'mission', 'contacts', 'socials', 'programs');
