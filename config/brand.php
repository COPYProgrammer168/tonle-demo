<?php

/*
|--------------------------------------------------------------------------
| Brand Configuration
|--------------------------------------------------------------------------
| Single source of truth for the fictional Tonle Verde Group brand.
| Rename or re-theme the whole demo by editing this file only.
|
*/

return [

    'name' => 'Tonle Verde Group',

    'legal_name' => 'Tonle Verde Group Co., Ltd.',

    'short_name' => 'Tonle Verde',

    'tagline' => 'Building communities, growing together.',

    'founded' => 2006,

    'years_operating' => 20,

    'hectares_developed' => 1000,

    'headquarters' => 'Phnom Penh',

    'country' => 'Cambodia',

    /*
    |----------------------------------------------------------------------
    | Subsidiaries
    |----------------------------------------------------------------------
    | `key` maps to a translation group in lang/{locale}/site.php.
    */
    'subsidiaries' => [
        [
            'key' => 'homes',
            'name' => 'Verde Homes',
            'sector' => 'Residential',
        ],
        [
            'key' => 'construction',
            'name' => 'Verde Construction',
            'sector' => 'Construction',
        ],
        [
            'key' => 'investment',
            'name' => 'Verde Investment',
            'sector' => 'Commercial & Retail',
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | Location (single source of truth, EN + KM)
    |----------------------------------------------------------------------
    */
    'location' => [
        'address_en' => 'Verde Riverside Tower, Street 60, Chroy Changvar, Phnom Penh, Cambodia',
        'address_km' => 'អគារ Verde Riverside Tower ផ្លូវលេខ ៦០ ជ្រោយចង្វារ ភ្នំពេញ កម្ពុជា',
        'hours_en' => 'Mon–Fri 08:00–17:00',
        'hours_km' => 'ច័ន្ទ–សុក្រ ម៉ោង ៨:០០–១៧:០០',
        'maps_url' => 'https://maps.example.com/tonle-verde-riverside-tower',
    ],

    /*
    |----------------------------------------------------------------------
    | Contact (fictional)
    |----------------------------------------------------------------------
    */
    'contact' => [
        'address' => 'Verde Riverside Tower, Street 60, Chroy Changvar, Phnom Penh, Cambodia',
        'phone' => '+855 23 000 000',
        'email' => 'hello@tonleverde.example',
        'telegram' => 'https://t.me/tonleverde',
        'hours' => 'Mon–Fri 08:00–17:00',
    ],

    /*
    |----------------------------------------------------------------------
    | Social links (placeholders, non-resolving)
    |----------------------------------------------------------------------
    */
    'social' => [
        ['key' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com'],
        ['key' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com'],
        ['key' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com'],
        ['key' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com'],
    ],

    /*
    |----------------------------------------------------------------------
    | Legal / demo notice shown in every footer
    |----------------------------------------------------------------------
    */
    'demo_notice' => 'Demo project for portfolio purposes. Fictional company, not affiliated with any real organization.',

];