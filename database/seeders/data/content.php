<?php

/*
|--------------------------------------------------------------------------
| Code Wave — initial site content (used by ContentSeeder)
|--------------------------------------------------------------------------
| This file is only read by `php artisan db:seed`. After seeding, the site
| reads everything from the database (projects, services, settings tables).
| Edit it, then run: php artisan db:seed --class=ContentSeeder
*/

return [

    'name'    => 'Code Wave',
    'tagline' => 'Global Software Solutions',

    'contact' => [
        'email'    => 'hello@codewave.com',      // TODO: real email
        'phone'    => '+963 900 000 000',        // TODO: real phone
        'whatsapp' => '963900000000',            // digits only, used for wa.me link
        'location' => 'Damascus, Syria',         // TODO: confirm
        'hours'    => 'Sun – Thu, 9:00 – 17:00',
    ],

    'social' => [
        'linkedin'  => '#',
        'github'    => '#',
        'instagram' => '#',
        'facebook'  => '#',
    ],

    'hero' => [
        'eyebrow'  => 'Software engineering studio',
        'title'    => 'We build software that moves your business forward.',
        'subtitle' => 'Code Wave designs and develops web platforms, mobile apps and custom business systems — clean code, thoughtful design and delivery you can count on.',
    ],

    // TODO: replace with your real numbers
    'stats' => [
        ['value' => 40,  'suffix' => '+', 'label' => 'Projects delivered'],
        ['value' => 25,  'suffix' => '+', 'label' => 'Happy clients'],
        ['value' => 6,   'suffix' => '',  'label' => 'Countries served'],
        ['value' => 99,  'suffix' => '%', 'label' => 'On-time delivery'],
    ],

    'services' => [
        [
            'icon'  => 'code',
            'title' => 'Web Development',
            'text'  => 'Fast, secure websites and web platforms built on Laravel — from company sites to complex dashboards.',
            'points'=> ['Laravel & PHP', 'Admin panels', 'REST APIs'],
        ],
        [
            'icon'  => 'phone',
            'title' => 'Mobile Apps',
            'text'  => 'Cross-platform iOS and Android apps with Flutter, sharing one codebase without compromising on feel.',
            'points'=> ['Flutter & Dart', 'iOS + Android', 'Store publishing'],
        ],
        [
            'icon'  => 'layers',
            'title' => 'Custom Business Systems',
            'text'  => 'HR, attendance, ERP and inventory systems shaped around how your team actually works.',
            'points'=> ['HR & payroll', 'Device integrations', 'Reporting'],
        ],
        [
            'icon'  => 'pen',
            'title' => 'UI / UX Design',
            'text'  => 'Interfaces that look sharp and feel obvious — wireframes, prototypes and full design systems.',
            'points'=> ['Wireframes', 'Prototypes', 'Design systems'],
        ],
        [
            'icon'  => 'cart',
            'title' => 'E-Commerce & Ordering',
            'text'  => 'Online stores and restaurant ordering platforms with payments, menus and order management.',
            'points'=> ['Online ordering', 'Payments', 'Order tracking'],
        ],
        [
            'icon'  => 'shield',
            'title' => 'Hosting & Support',
            'text'  => 'Deployment, monitoring and ongoing maintenance so your product keeps running smoothly.',
            'points'=> ['Deployment', 'Monitoring', 'Maintenance plans'],
        ],
    ],

    'process' => [
        ['title' => 'Discover', 'text' => 'We learn your goals, users and constraints, then agree on a clear scope and timeline.'],
        ['title' => 'Design',   'text' => 'Wireframes and visual designs you can click through and approve before we build.'],
        ['title' => 'Develop',  'text' => 'Agile sprints with regular demos, so you see real progress every week.'],
        ['title' => 'Deliver',  'text' => 'Testing, launch and handover — then support as your product grows.'],
    ],

    'why' => [
        ['title' => 'Clean, maintainable code', 'text' => 'Structured architecture that any developer can pick up and extend.'],
        ['title' => 'Transparent communication', 'text' => 'One point of contact, weekly updates and no surprises.'],
        ['title' => 'Built to scale', 'text' => 'Solutions designed to grow with your users and your data.'],
        ['title' => 'Long-term partnership', 'text' => 'We stay after launch with support, updates and new features.'],
    ],

    'tech' => ['Laravel', 'PHP', 'Flutter', 'Dart', 'MySQL', 'JavaScript', 'Blade', 'Livewire', 'Firebase', 'REST APIs', 'GetX', 'Git', 'Docker', 'Linux'],

    'categories' => [
        'web'    => 'Web',
        'mobile' => 'Mobile',
        'system' => 'Systems',
    ],

    /*
    | Projects — sample entries. Edit, remove or add your own.
    | 'image' is optional: put a screenshot in public/images/projects/ and set
    | 'image' => 'images/projects/file.jpg'. Without it a styled mockup is shown.
    | 'device' => 'browser' | 'phone' controls the mockup frame.
    */
    'projects' => [
        [
            'slug'     => 'restaurant-ordering-platform',
            'title'    => 'Restaurant Ordering Platform',
            'category' => 'web',
            'device'   => 'browser',
            'client'   => 'Restaurant chain',
            'year'     => '2026',
            'image'    => null,
            'colors'   => ['#ff7a18', '#ffb347'],
            'summary'  => 'Online ordering website with a full admin panel for menus, orders and opening hours.',
            'description' => 'A responsive ordering site where customers browse the menu, customise items and place pickup orders, paired with an admin dashboard for managing categories, products, orders and store settings in real time.',
            'tech'     => ['Laravel', 'Blade', 'MySQL', 'JavaScript'],
            'features' => ['Live menu management', 'Cart & checkout flow', 'Order status dashboard', 'Mobile-first design'],
        ],
        [
            'slug'     => 'hr-attendance-system',
            'title'    => 'HR & Attendance System',
            'category' => 'system',
            'device'   => 'browser',
            'client'   => 'Engineering firm',
            'year'     => '2026',
            'image'    => null,
            'colors'   => ['#1e5bff', '#00d4ff'],
            'summary'  => 'Employee management with biometric attendance, leave requests, tasks and evaluations.',
            'description' => 'An internal HR platform that syncs attendance from biometric devices, calculates lateness and deductions, and handles leave requests, task assignment and performance evaluations — with role-based access for managers and staff.',
            'tech'     => ['Laravel', 'MySQL', 'ZKTeco ADMS', 'Blade'],
            'features' => ['Biometric device sync', 'Salary deduction rules', 'Leave workflow', 'Role-based permissions'],
        ],
        [
            'slug'     => 'menu-filter-app',
            'title'    => 'Smart Menu Mobile App',
            'category' => 'mobile',
            'device'   => 'phone',
            'client'   => 'Food & beverage',
            'year'     => '2026',
            'image'    => null,
            'colors'   => ['#00c9a7', '#00d4ff'],
            'summary'  => 'Flutter app for browsing, filtering and searching a restaurant menu from a Laravel API.',
            'description' => 'A Flutter app with a clean layered architecture (core, network, feature modules) that consumes a Laravel REST API, letting users filter dishes by category, price and ingredients with instant search.',
            'tech'     => ['Flutter', 'Dart', 'GetX', 'Laravel API'],
            'features' => ['Instant search & filters', 'Offline-friendly caching', 'Clean architecture', 'Android & iOS'],
        ],
        [
            'slug'     => 'creative-agency-portfolio',
            'title'    => 'Creative Agency Portfolio',
            'category' => 'web',
            'device'   => 'browser',
            'client'   => 'Design studio',
            'year'     => '2025',
            'image'    => null,
            'colors'   => ['#8e2de2', '#4a00e0'],
            'summary'  => 'Portfolio website with a CMS for projects, categories, partners and site settings.',
            'description' => 'A visually led portfolio site for a design group, with an admin area to publish projects, organise them into categories, showcase partners and edit site-wide content without a developer.',
            'tech'     => ['Laravel', 'Blade', 'MySQL', 'CSS'],
            'features' => ['Project CMS', 'Category filtering', 'Partners showcase', 'Editable settings'],
        ],
        [
            'slug'     => 'ecommerce-store',
            'title'    => 'E-Commerce Store',
            'category' => 'web',
            'device'   => 'browser',
            'client'   => 'Retail brand',
            'year'     => '2025',
            'image'    => null,
            'colors'   => ['#f7971e', '#ffd200'],
            'summary'  => 'Online shop with product catalogue, cart, coupons and order management.',
            'description' => 'A complete online store with product variants, stock tracking, discount coupons and an order pipeline from payment to delivery, plus sales reports for the owner.',
            'tech'     => ['Laravel', 'MySQL', 'JavaScript', 'Payment gateway'],
            'features' => ['Product variants', 'Coupons & discounts', 'Order pipeline', 'Sales reports'],
        ],
        [
            'slug'     => 'clinic-booking-app',
            'title'    => 'Clinic Booking App',
            'category' => 'mobile',
            'device'   => 'phone',
            'client'   => 'Healthcare',
            'year'     => '2025',
            'image'    => null,
            'colors'   => ['#11998e', '#38ef7d'],
            'summary'  => 'Appointment booking app for patients with a doctor schedule dashboard.',
            'description' => 'Patients find doctors, pick available slots and get reminders, while clinics manage schedules and appointments from a web dashboard connected to the same API.',
            'tech'     => ['Flutter', 'Firebase', 'Laravel API', 'FCM'],
            'features' => ['Slot booking', 'Push reminders', 'Doctor schedules', 'Patient history'],
        ],
    ],
];
