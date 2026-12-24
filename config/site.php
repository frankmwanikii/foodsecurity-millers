<?php

return [
    'name' => 'Food Security Millers',
    'legal_name' => 'Food Security Millers Ltd',
    'tagline' => 'Leading the Way in Premium Flour and Animal Feed Manufacturing',
    'phone_display' => '0104 506 955',
    'phone_tel' => '+254104506955',
    'director_phone_display' => '254 736 880 309',
    'director_phone_tel' => '+254736880309',
    'email' => 'info@foodsecuritymillers.com',
    'address' => '10400 Kimathi Rd, Nanyuki, Kenya',
    'address_short' => 'Nanyuki, Kenya',
    'location_note' => 'Nanyuki Town along Kimathi Rd, opp hotel 62',
    'whatsapp' => 'https://wa.me/254742451220',
    'staff_login' => 'https://foodsecuritymillers.com:2096/',
    'powered_by' => 'https://fraittech.co.ke',
    'hours_short' => 'Mon to Sat, from 9:00am',
    'hours' => [
        'Monday to Friday, 9:00am to 6:00pm',
        'Saturday, 9:00am to 4:00pm',
        'Sunday, closed',
    ],
    'social' => [
        [
            'name' => 'Facebook',
            'href' => 'https://www.facebook.com/p/MANNA-GOLD-61564466360131/',
            'icon' => 'facebook',
        ],
        [
            'name' => 'Instagram',
            'href' => 'https://www.instagram.com/foodsecuritymillers/',
            'icon' => 'instagram',
        ],
        [
            'name' => 'TikTok',
            'href' => '',
            'icon' => 'tiktok',
        ],
        [
            'name' => 'YouTube',
            'href' => '',
            'icon' => 'youtube',
        ],
    ],
    'nav' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About Us', 'route' => 'about'],
        [
            'label' => 'Products',
            'route' => null,
            'children' => [
                ['label' => 'Maize Flour', 'route' => 'maize', 'tone' => 'gold'],
                ['label' => 'Animal Feeds', 'route' => 'feeds', 'tone' => 'plain'],
            ],
        ],
        ['label' => 'Partnership', 'route' => 'partnership'],
        ['label' => 'Media Centre', 'route' => 'media'],
        ['label' => 'Contact Us', 'route' => 'contact'],
    ],
];
