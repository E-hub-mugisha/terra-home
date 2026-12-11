<?php

/*
|--------------------------------------------------------------------------
| Terra site content
|--------------------------------------------------------------------------
| Links to the Terra sub-platforms and the content shown on the public
| pages. The external URLs can be overridden from .env.
*/

return [

    'links' => [
        'marketplace' => env('TERRA_MARKETPLACE_URL', 'https://marketplace.terra.rw/'),
        'rent' => env('TERRA_RENT_URL', 'https://rent.terra.rw/'),
        'brokerage' => env('TERRA_BROKERAGE_URL', 'https://brokerage.terra.rw/'),
        'privacy' => env('TERRA_PRIVACY_URL', 'https://www.terra.rw/legal/privacy-policy'),
        'terms' => env('TERRA_TERMS_URL', 'https://www.terra.rw/legal/terms-of-service'),
    ],

    'socials' => [
        ['icon' => 'bi-linkedin', 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/terra-ltd-1842403b7'],
        ['icon' => 'bi-instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/terraltd.rd'],
        ['icon' => 'bi-twitter-x', 'label' => 'X', 'url' => 'https://x.com/terraltdrd'],
        ['icon' => 'bi-youtube', 'label' => 'YouTube', 'url' => 'https://www.youtube.com/channel/UC79ofkeQwIYyfynBYUr19GA'],
    ],

    /*
    | Live listings pulled from the marketplace app's JSON API
    | (contract documented in docs/marketplace-api.md). Leave the URL empty
    | to hide the "Featured properties" section.
    */
    'marketplace_api' => [
        'url' => env('TERRA_MARKETPLACE_API_URL'),          // e.g. https://marketplace.terra.rw/api
        'token' => env('TERRA_MARKETPLACE_API_TOKEN'),      // optional bearer token
        'limit' => (int) env('TERRA_FEATURED_LIMIT', 6),
        'cache_minutes' => (int) env('TERRA_FEATURED_CACHE_MINUTES', 10),
        'timeout' => 3,                                     // seconds; keeps the home page fast if the API is slow
    ],

    'logo' => env('TERRA_LOGO_URL', 'https://www.terra.rw/front/assets/img/logo/logo-wc.png'),
    // Browser-tab icon. Set TERRA_FAV_LOGO_URL empty to use public/favicon.ico instead.
    'fav-logo' => env('TERRA_FAV_LOGO_URL', 'https://www.terra.rw/front/assets/img/logo/logo.png'),

    'contact' => [
        'address' => 'Kigali, Rwanda',
        'phone' => '+250 796 511 725',
        'phone_raw' => '+250796511725',
        'whatsapp' => 'https://wa.me/250796511725',
        'email' => 'terraltd.rd@gmail.com',
        'hours' => 'Mon – Fri: 9:00 AM – 6:00 PM',
        'office_hours' => [
            'Monday – Friday' => '9:00 AM – 6:00 PM',
            'Saturday' => '10:00 AM – 2:00 PM',
            'Sunday' => 'Closed',
        ],
        'map_embed' => 'https://www.google.com/maps?q=-1.9348,30.0633&z=15&output=embed',
        'map_link' => 'https://maps.app.goo.gl/Ro2rLRPTCoy9Uejy9',
        // Where contact-form messages are emailed
        'inbox' => env('TERRA_CONTACT_INBOX', 'terraltd.rd@gmail.com'),
    ],

    'contact_subjects' => [
        'buying' => 'Buying a property',
        'selling' => 'Selling a property',
        'renting' => 'Renting a property',
        'rental-management' => 'Rental management',
        'valuation' => 'Property valuation',
        'other' => 'Other enquiry',
    ],

    'images' => [
        'hero' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=2000',
        'why' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1100',
        'about_hero' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=2000',
        'about_story' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200',
        'faq_hero' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?w=2000',
        'contact_hero' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=2000',
        'news_hero' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=2000',
        'videos_hero' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=2000',
        'cta' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=2000',
    ],

    'services' => [
        [
            'number' => '01',
            'title' => 'Property Marketplace',
            'text' => 'Search houses, apartments, land and architectural designs across Rwanda and contact sellers directly.',
            'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1400',
            'link' => 'marketplace',
            'cta' => 'Browse the marketplace',
        ],
        [
            'number' => '02',
            'title' => 'Smart Rental Management',
            'text' => 'Run buildings, units and tenants from one dashboard, from lease to rent collection and maintenance.',
            'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1400',
            'bullets' => ['Buildings, units and tenants', 'Leases and rent collection', 'Payments and maintenance'],
            'link' => 'rent',
            'cta' => 'Open rental management',
        ],
        [
            'number' => '03',
            'title' => 'Terra Brokerage',
            'text' => 'Work with experienced agents who guide you through buying, selling or renting, from first viewing to signed contract.',
            'image' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?w=1800',
            'link' => 'brokerage',
            'cta' => 'Meet our agents',
        ],
    ],

    /*
    | "Explore by district" tiles on the home page. Each links to the
    | marketplace search with the district name as the query.
    */
    // Real photos of each district, from Wikimedia Commons (resized, stored in
    // public/images/districts). Their licences require the credit shown under
    // the grid: keep 'credit' with the photo if you change it.
    'districts' => [
        ['name' => 'Gasabo', 'region' => 'Kigali City', 'image' => 'images/districts/gasabo.jpg',
            'alt' => 'Aerial view of the Kigali Convention Centre',
            'credit' => ['author' => 'Emmanuel Kwizera', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:An_aerial_of_Kigali_Convention_Center_on_June_19,_2019._Photo_by_Emmanuel_Kwizera.jpg']],
        ['name' => 'Kicukiro', 'region' => 'Kigali City', 'image' => 'images/districts/kicukiro.jpg',
            'alt' => 'Road interchange at Kicukiro Centre',
            'credit' => ['author' => 'Fikiri-jenly', 'license' => 'CC BY 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Kicukiro_centre.jpg']],
        ['name' => 'Nyarugenge', 'region' => 'Kigali City', 'image' => 'images/districts/nyarugenge.jpg',
            'alt' => 'Central Kigali with Kigali City Tower',
            'credit' => ['author' => 'Ferdinand IF99', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Kigali-Rwanda.jpg']],
        ['name' => 'Bugesera', 'region' => 'Eastern Province', 'image' => 'images/districts/bugesera.jpg',
            'alt' => 'Road to the Nyabarongo river in Bugesera',
            'credit' => ['author' => 'Ericnkurunziza', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Bugesera_road_to_River_Nyabarongo_in_Rwanda.jpg']],
        ['name' => 'Musanze', 'region' => 'Northern Province', 'image' => 'images/districts/musanze.jpg',
            'alt' => 'Volcano above rooftops in Kinigi, Musanze',
            'credit' => ['author' => 'Maxime Ishmax', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:View_from_afar_the_Volcanoes_Park_in_Kinigi_sector,_Musanze_district,_Rwanda.jpg']],
        ['name' => 'Rubavu', 'region' => 'Western Province', 'image' => 'images/districts/rubavu.jpg',
            'alt' => 'Lake Kivu shore at Gisenyi, Rubavu',
            'credit' => ['author' => 'Davyimage', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Gisenyi_view_at_kivu_lac_mountain.jpg']],
        ['name' => 'Huye', 'region' => 'Southern Province', 'image' => 'images/districts/huye.jpg',
            'alt' => 'University of Rwanda campus in Huye',
            'credit' => ['author' => 'Chrisrwagasana', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:University_of_Rwanda,Huye_campus_.jpg']],
        ['name' => 'Rwamagana', 'region' => 'Eastern Province', 'image' => 'images/districts/rwamagana.jpg',
            'alt' => 'Lake Muhazi in Rwamagana',
            'credit' => ['author' => 'UWIMPUHWE Va', 'license' => 'CC BY 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Lake_Muhazi_part_of_Rwamagana.jpg']],
    ],

    'why' => [
        ['icon' => 'bi-patch-check', 'title' => 'Verified by our team', 'text' => 'Listings and professional profiles are reviewed before they go live.'],
        ['icon' => 'bi-geo-alt', 'title' => 'Nationwide reach', 'text' => "Opportunities across Rwanda's 30 districts."],
        ['icon' => 'bi-laptop', 'title' => 'Digital tools', 'text' => 'Search, manage rentals and contact professionals from any device.'],
        ['icon' => 'bi-people', 'title' => 'Real people to help', 'text' => 'Agents and consultants ready to advise at every stage.'],
    ],

    'stats' => [
        ['value' => 500, 'suffix' => '+', 'label' => 'Properties listed'],
        ['value' => 120, 'suffix' => '+', 'label' => 'Verified agents'],
        ['value' => 30, 'suffix' => '', 'label' => 'Districts covered'],
        ['value' => 98, 'suffix' => '%', 'label' => 'Client satisfaction'],
    ],

    'steps' => [
        ['title' => 'Discover', 'text' => 'Explore properties, land, designs and investment opportunities.'],
        ['title' => 'Connect', 'text' => 'Talk to owners, verified agents and professional consultants.'],
        ['title' => 'Transact', 'text' => 'Get support while you buy, sell or rent.'],
        ['title' => 'Manage', 'text' => 'Run your rentals and keep track of your property investments.'],
    ],

    /*
    | About page
    */
    'about' => [
        'founded' => 'Est. 2020 · Kigali, Rwanda',
        'mission' => [
            'title' => 'Simplify real estate for every Rwandan',
            'text' => 'We build innovative, transparent and accessible solutions that connect buyers, sellers, agents and consultants in one trusted place.',
        ],
        'vision' => [
            'title' => "Rwanda's most trusted property platform",
            'text' => "To become East Africa's leading real estate ecosystem: one digital platform for discovery, verification, consultation and transactions.",
        ],
        'pillars' => [
            ['icon' => 'bi-eye', 'title' => 'Transparency', 'text' => 'Every listing, agent and transaction is verified, with no hidden fees.'],
            ['icon' => 'bi-map', 'title' => 'Local expertise', 'text' => 'Deep knowledge of land laws, zoning and district markets.'],
            ['icon' => 'bi-heart', 'title' => 'People first', 'text' => 'Real people guide you at every step of your property journey.'],
        ],
        'stats' => [
            ['value' => 500, 'suffix' => '+', 'label' => 'Properties listed'],
            ['value' => 120, 'suffix' => '+', 'label' => 'Verified agents'],
            ['value' => 9, 'suffix' => 'K+', 'label' => 'Happy clients'],
            ['value' => 30, 'suffix' => '+', 'label' => 'Districts covered'],
        ],
        'differentiators' => [
            ['icon' => 'bi-patch-check', 'title' => 'Verified listings', 'text' => 'Our team reviews every property before it goes live.'],
            ['icon' => 'bi-geo-alt', 'title' => 'Nationwide coverage', 'text' => "Opportunities across all of Rwanda's 30 districts."],
            ['icon' => 'bi-award', 'title' => 'Certified professionals', 'text' => 'Agents and consultants are screened before joining.'],
            ['icon' => 'bi-rulers', 'title' => 'Design marketplace', 'text' => 'Architectural designs available alongside property listings.'],
            ['icon' => 'bi-chat-square-heart', 'title' => 'Free consultation', 'text' => 'Your first consultation with our team is free.'],
            ['icon' => 'bi-shield-lock', 'title' => 'Secure & transparent', 'text' => 'UPI verification for land, identity checks for agents and clear pricing.'],
        ],
        'team' => [
            ['name' => 'Florien Misago', 'role' => 'Managing Director', 'department' => 'Administration'],
            ['name' => 'Joseph Manishimwe', 'role' => 'Operations Manager', 'department' => 'Operations'],
            ['name' => 'Jacky Nyiraneza', 'role' => 'Accountant', 'department' => 'Administration'],
            ['name' => 'Beatrice Uwihirwe', 'role' => 'Sales and Marketing', 'department' => 'Marketing & IT'],
            ['name' => 'Charles Mutesa', 'role' => 'IT', 'department' => 'Marketing & IT'],
        ],
    ],

    /*
    | FAQ categories. The questions themselves are managed in the admin
    | dashboard (faqs table); each one belongs to one of these keys.
    */
    'faq_categories' => [
        'general' => ['title' => 'General', 'icon' => 'bi-info-circle'],
        'buying' => ['title' => 'Buying & renting', 'icon' => 'bi-house-door'],
        'rentals' => ['title' => 'Rental management', 'icon' => 'bi-building'],
        'support' => ['title' => 'Support', 'icon' => 'bi-headset'],
    ],

];
