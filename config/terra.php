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
    | Partner logos shown in the "Our partners" strip.
    | Put logo files in public/images/partners/ (SVG or transparent PNG work best),
    | and set 'url' to link the logo, or null for no link.
    | The entries below are PLACEHOLDERS — replace them with real partners.
    */
    'partners' => [
        ['name' => 'Partner 01', 'logo' => 'images/partners/partner-1.svg', 'url' => null],
        ['name' => 'Partner 02', 'logo' => 'images/partners/partner-2.svg', 'url' => null],
        ['name' => 'Partner 03', 'logo' => 'images/partners/partner-3.svg', 'url' => null],
        ['name' => 'Partner 04', 'logo' => 'images/partners/partner-4.svg', 'url' => null],
        ['name' => 'Partner 05', 'logo' => 'images/partners/partner-5.svg', 'url' => null],
        ['name' => 'Partner 06', 'logo' => 'images/partners/partner-6.svg', 'url' => null],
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
    | FAQ — grouped by category. The home page shows the items marked 'home'.
    */
    'faq_categories' => [
        'general' => ['title' => 'General', 'icon' => 'bi-info-circle'],
        'buying' => ['title' => 'Buying & renting', 'icon' => 'bi-house-door'],
        'rentals' => ['title' => 'Rental management', 'icon' => 'bi-building'],
        'support' => ['title' => 'Support', 'icon' => 'bi-headset'],
    ],

    'faqs' => [
        ['category' => 'general', 'home' => true, 'q' => 'How do I list my property on Terra?', 'a' => 'Create an account, add your property details and photos, and our team reviews the listing before it appears on the marketplace.'],
        ['category' => 'general', 'home' => true, 'q' => 'Which areas does Terra cover?', 'a' => 'All 30 districts of Rwanda, with the widest selection in Kigali.'],
        ['category' => 'general', 'q' => 'Can I buy architectural designs on Terra?', 'a' => 'Yes. Our marketplace includes architectural designs alongside houses, apartments and land.'],
        ['category' => 'buying', 'home' => true, 'q' => 'Do I need an agent to buy or rent?', 'a' => 'No. You can contact sellers directly. If you would like guidance, Terra Brokerage pairs you with an experienced agent.'],
        ['category' => 'buying', 'q' => 'How are agents and listings verified?', 'a' => 'Our team reviews every listing before it goes live and screens agents, including identity checks. Land listings are checked against their UPI.'],
        ['category' => 'buying', 'q' => 'Is the first consultation free?', 'a' => 'Yes. Your first consultation with a Terra consultant is free.'],
        ['category' => 'rentals', 'home' => true, 'q' => 'Can I manage several buildings and tenants?', 'a' => 'Yes. Smart Rental Management covers buildings, units, tenants, leases, rent collection, payments and maintenance in one dashboard.'],
        ['category' => 'rentals', 'q' => 'Where do I log in to rental management?', 'a' => 'Rental management runs at rent.terra.rw. Use the "Manage Rentals" link in the menu to open it.'],
        ['category' => 'support', 'q' => 'How quickly will you reply?', 'a' => 'On WhatsApp we typically reply within minutes during working hours. Emails and contact-form messages are answered within 24 hours.'],
        ['category' => 'support', 'q' => 'What are your working hours?', 'a' => 'Monday to Friday 9:00 AM – 6:00 PM and Saturday 10:00 AM – 2:00 PM. We are closed on Sundays.'],
    ],

];
