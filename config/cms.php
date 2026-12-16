<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Secret Admin Panel URL Prefix
    |--------------------------------------------------------------------------
    | Change ADMIN_PREFIX in .env for every client project (never keep /admin).
    */
    'admin_prefix' => env('ADMIN_PREFIX', 'amaira-portal'),

    /*
    |--------------------------------------------------------------------------
    | Client Branding & UI Theme (Change per client project)
    |--------------------------------------------------------------------------
    */
    'brand_name' => env('CMS_BRAND_NAME', env('APP_NAME', 'Amaira Pet Admin')),
    'primary_color' => env('CMS_PRIMARY_COLOR', '#4f46e5'),   // Indigo-600 default
    'accent_color' => env('CMS_ACCENT_COLOR', '#f59e0b'),     // Amber-500 default

    /*
    |--------------------------------------------------------------------------
    | Dynamic Module Labels (Makes Admin Panel 100% Reusable)
    |--------------------------------------------------------------------------
    | Pet Shop: 'Breeds' | E-commerce: 'Products' | Agency: 'Services'
    */
    'labels' => [
        'catalog_singular' => env('CMS_CATALOG_SINGULAR', 'Breed'),
        'catalog_plural' => env('CMS_CATALOG_PLURAL', 'Breeds'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Module Feature Flags (Turn true/false per client requirement)
    |--------------------------------------------------------------------------
    */
    'modules' => [
        'logos' => true,
        'banners' => true,
        'about' => true,
        'gallery' => true,
        'blogs' => true,
        'categories' => true,
        'products' => true,
        'testimonials' => true,
        'faqs' => true,
        'inquiries' => true,
        'seo' => true,
        'settings' => true,
        'admins' => true,
        'audit_logs' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Dynamic Catalog Attributes (Stored in products.attributes JSON)
    |--------------------------------------------------------------------------
    | Change only this array for a new industry (e.g. Grade, MOQ, Packaging).
    */
    'catalog_attributes' => [
        'gender' => [
            'label' => 'Gender',
            'type' => 'select',
            'options' => ['Male', 'Female', 'Male / Female'],
        ],
        'age' => [
            'label' => 'Age',
            'type' => 'text',
            'placeholder' => 'e.g. 8 Weeks',
        ],
        'size' => [
            'label' => 'Adult Size',
            'type' => 'text',
            'placeholder' => 'e.g. Medium to Large',
        ],
        'temper' => [
            'label' => 'Temperament',
            'type' => 'text',
            'placeholder' => 'e.g. Friendly, playful, loyal',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Controls
    |--------------------------------------------------------------------------
    */
    'security' => [
        'max_login_attempts' => (int) env('ADMIN_MAX_LOGIN_ATTEMPTS', 5),
        'lockout_minutes' => (int) env('ADMIN_LOCKOUT_MINUTES', 15),
        'allowed_image_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'max_image_kb' => 3072, // 3 MB
    ],
];
