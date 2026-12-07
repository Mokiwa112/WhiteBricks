<?php
/**
 * The eight approved services (Approved Decisions Log, item 6).
 *
 * Shape mirrors the future database: one record per service with translated
 * name and summary. 'slug' is the value passed in ?service=... to the quotation
 * form. 'icon' is a symbol id from public/assets/img/icons.svg.
 *
 * NOTE: the Kiswahili wording below is a working draft for the owner to review.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'building-construction',
        'icon' => 'building',
        'name' => ['sw' => 'Ujenzi wa Majengo', 'en' => 'Building Construction'],
        'summary' => [
            'sw' => 'Ujenzi wa majengo kuanzia msingi hadi umaliziaji, kwa kufuata michoro ya usanifu.',
            'en' => 'Construction of buildings from foundation to finishing, following the architectural drawings.',
        ],
    ],
    [
        'slug' => 'foundation-masonry',
        'icon' => 'masonry',
        'name' => ['sw' => 'Msingi na Uashi', 'en' => 'Foundation & Masonry'],
        'summary' => [
            'sw' => 'Misingi imara na kazi ya uashi wa kuta, kwa vipimo sahihi.',
            'en' => 'Solid foundations and wall masonry, built to accurate measurements.',
        ],
    ],
    [
        'slug' => 'roofing',
        'icon' => 'roof',
        'name' => ['sw' => 'Uezekaji wa Paa', 'en' => 'Roofing'],
        'summary' => [
            'sw' => 'Uwekaji wa kenchi na uezekaji wa paa kwa umaliziaji safi.',
            'en' => 'Roof framing and roof covering installed with a clean finish.',
        ],
    ],
    [
        'slug' => 'plastering',
        'icon' => 'trowel',
        'name' => ['sw' => 'Upigaji Lipu', 'en' => 'Plastering'],
        'summary' => [
            'sw' => 'Upigaji lipu wa kuta za ndani na nje kwa uso ulio sawa.',
            'en' => 'Interior and exterior wall plastering with an even surface.',
        ],
    ],
    [
        'slug' => 'doors-windows',
        'icon' => 'door',
        'name' => ['sw' => 'Ufungaji wa Milango na Madirisha', 'en' => 'Doors & Windows Installation'],
        'summary' => [
            'sw' => 'Ufungaji wa milango na madirisha kwa ustadi na kwa vipimo sahihi.',
            'en' => 'Skilled installation of doors and windows, fitted to exact measurements.',
        ],
    ],
    [
        'slug' => 'skimming-finishing',
        'icon' => 'roller',
        'name' => ['sw' => 'Skimming na Umaliziaji', 'en' => 'Skimming & Finishing'],
        'summary' => [
            'sw' => 'Skimming na umaliziaji wa kuta kwa uso laini, tayari kwa rangi.',
            'en' => 'Skimming and wall finishing for a smooth surface, ready for paint.',
        ],
    ],
    [
        'slug' => 'flooring',
        'icon' => 'floor',
        'name' => ['sw' => 'Uwekaji wa Sakafu', 'en' => 'Flooring'],
        'summary' => [
            'sw' => 'Uwekaji wa sakafu kwa umaliziaji nadhifu.',
            'en' => 'Floor installation with a neat, even finish.',
        ],
    ],
    [
        'slug' => 'site-supervision',
        'icon' => 'hardhat',
        'name' => ['sw' => 'Usimamizi wa Eneo la Ujenzi', 'en' => 'Site Supervision'],
        'summary' => [
            'sw' => 'Usimamizi wa kazi na mafundi eneo la ujenzi, ili michoro ifuatwe na ubora udumishwe.',
            'en' => 'On-site supervision of workers and workmanship, so the drawings are followed and quality is kept.',
        ],
    ],
];
