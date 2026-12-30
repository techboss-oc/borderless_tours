<?php

/*
|--------------------------------------------------------------------------
| Borderless Priority Tours – application configuration
|--------------------------------------------------------------------------
| `settings` defines every editable website setting. The admin panel renders its
| settings screens from this array and the `setting()` helper reads defaults from it,
| so adding a setting here is all that is needed to make it editable.
|
| Field types: text, textarea, email, url, number, image, toggle, select
*/

return [

    'whatsapp_default_country_code' => env('WHATSAPP_DEFAULT_COUNTRY_CODE', '234'),

    'media_url' => env('MEDIA_URL'),

    'enquiry_statuses' => [
        'new' => 'New',
        'contacted' => 'Contacted',
        'pending' => 'Pending',
        'quoted' => 'Quoted',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],

    'currencies' => [
        'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'NGN' => '₦', 'AED' => 'AED ',
        'CAD' => 'CA$', 'AUD' => 'A$', 'ZAR' => 'R', 'GHS' => 'GH₵',
    ],

    // Public legal pages: slug => title. Content lives in the `pages` table (editable in admin).
    'legal_pages' => [
        'privacy-policy' => 'Privacy Policy',
        'terms-and-conditions' => 'Terms and Conditions',
        'cookie-policy' => 'Cookie Policy',
        'visa-disclaimer' => 'Visa Disclaimer',
        'booking-and-cancellation-policy' => 'Booking and Cancellation Policy',
    ],

    'settings' => [

        'company' => [
            'label' => 'Company Information',
            'description' => 'These details appear across the website automatically (header, footer, contact page, structured data).',
            'fields' => [
                'company_name' => ['label' => 'Company name', 'type' => 'text', 'default' => 'Borderless Priority Tours'],
                'company_tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Experience the world, One voyage at a time.'],
                'company_logo' => ['label' => 'Logo (PNG/SVG/WebP, transparent background recommended)', 'type' => 'image', 'default' => null],
                'company_favicon' => ['label' => 'Favicon (square PNG)', 'type' => 'image', 'default' => null],
                'registration_rc' => ['label' => 'Registration number (RC)', 'type' => 'text', 'default' => ''],
                'registration_licence' => ['label' => 'Licence / registration number', 'type' => 'text', 'default' => ''],
                'phone_primary' => ['label' => 'Phone (primary)', 'type' => 'text', 'default' => '+234 701 444 1488'],
                'phone_secondary' => ['label' => 'Phone (secondary)', 'type' => 'text', 'default' => '+234 816 296 6433'],
                'email_ops' => ['label' => 'Email – Operations', 'type' => 'email', 'default' => 'Ops@borderlessptours.com'],
                'email_care' => ['label' => 'Email – Customer care', 'type' => 'email', 'default' => 'Ccare@borderlessptours.com'],
                'email_enquiry' => ['label' => 'Email – Enquiries', 'type' => 'email', 'default' => 'Enquiry@borderlessptours.com'],
                'email_other' => ['label' => 'Email – Other', 'type' => 'email', 'default' => 'Borderlessp@outlook.com'],
                'address' => ['label' => 'Physical address', 'type' => 'textarea', 'default' => '2nd Floor, 41 Osolo Way, By 7&8 Bus Stop, Along Murtala Mohammed International Airport Road, Ajao Estate, Lagos, Nigeria.'],
                'opening_hours' => ['label' => 'Opening hours', 'type' => 'text', 'default' => 'Monday to Friday: 9:00 AM to 6:00 PM'],
                'maps_embed_url' => ['label' => 'Google Maps embed URL (the src="" of the embed iframe)', 'type' => 'textarea', 'default' => ''],
                'footer_description' => ['label' => 'Footer description', 'type' => 'textarea', 'default' => 'A Destination Management Company offering affordable, reliable and premium holiday packages, visa assistance, medical tourism and private travel services worldwide.'],
                'footer_copyright' => ['label' => 'Copyright line (leave blank for default)', 'type' => 'text', 'default' => ''],
                'social_facebook' => ['label' => 'Facebook URL', 'type' => 'url', 'default' => ''],
                'social_instagram' => ['label' => 'Instagram URL', 'type' => 'url', 'default' => ''],
                'social_x' => ['label' => 'X (Twitter) URL', 'type' => 'url', 'default' => ''],
                'social_youtube' => ['label' => 'YouTube URL', 'type' => 'url', 'default' => ''],
                'social_tiktok' => ['label' => 'TikTok URL', 'type' => 'url', 'default' => ''],
                'social_linkedin' => ['label' => 'LinkedIn URL', 'type' => 'url', 'default' => ''],
            ],
        ],

        'website' => [
            'label' => 'Website Settings',
            'description' => 'WhatsApp, notification emails and general behaviour.',
            'fields' => [
                'whatsapp_number' => ['label' => 'WhatsApp number (international format, e.g. +234 701 444 1488)', 'type' => 'text', 'default' => '+234 701 444 1488'],
                'notification_email' => ['label' => 'Notification email (receives all form submissions)', 'type' => 'email', 'default' => 'Enquiry@borderlessptours.com'],
                'default_currency' => ['label' => 'Default currency code', 'type' => 'text', 'default' => 'USD'],
                'wa_default_greeting' => ['label' => 'WhatsApp – default greeting (floating button / general)', 'type' => 'textarea', 'default' => "Hello Borderless Priority Tours,\nI would like to make a travel enquiry. Please assist me."],
                'wa_tour_template' => ['label' => 'WhatsApp – tour booking template. Placeholders: {tour} {destination} {price} {duration} {url}', 'type' => 'textarea', 'default' => "Hello Borderless Priority Tours,\nI am interested in booking the following tour:\nTour: {tour}\nDestination: {destination}\nPrice: {price}\nDuration: {duration}\nPlease provide more information about availability, booking requirements and payment."],
                'wa_visa_template' => ['label' => 'WhatsApp – visa enquiry template. Placeholders: {service} {country}', 'type' => 'textarea', 'default' => "Hello Borderless Priority Tours,\nI would like to enquire about visa assistance: {service}\nCountry: {country}\nPlease tell me about the requirements and next steps."],
                'wa_medical_template' => ['label' => 'WhatsApp – medical tourism template', 'type' => 'textarea', 'default' => "Hello Borderless Priority Care,\nI would like to make a medical travel enquiry. Please advise how your team can assist."],
                'wa_transfer_template' => ['label' => 'WhatsApp – private transfer template. Placeholders: {service} {vehicle}', 'type' => 'textarea', 'default' => "Hello Borderless Priority Tours,\nI would like to enquire about a private transfer: {service} ({vehicle}).\nPlease share availability and pricing."],
                'wa_flight_template' => ['label' => 'WhatsApp – flight enquiry template', 'type' => 'textarea', 'default' => "Hello Borderless Priority Tours,\nI would like a flight quotation. Please assist me."],
                'wa_contact_template' => ['label' => 'WhatsApp – contact / customer support template', 'type' => 'textarea', 'default' => "Hello Borderless Priority Tours,\nI need customer support. Please assist me."],
                'newsletter_enabled' => ['label' => 'Show newsletter subscription form', 'type' => 'toggle', 'default' => '1'],
                'cookie_banner_enabled' => ['label' => 'Show cookie notice', 'type' => 'toggle', 'default' => '1'],
            ],
        ],

        'homepage' => [
            'label' => 'Homepage Content',
            'description' => 'Hero content and homepage section visibility. Featured tours and destinations are chosen with the "Featured" switch on each tour/destination.',
            'fields' => [
                'hero_heading' => ['label' => 'Hero heading', 'type' => 'text', 'default' => 'The World Is Yours to Explore.'],
                'hero_description' => ['label' => 'Hero description', 'type' => 'textarea', 'default' => 'Experience extraordinary destinations, unforgettable journeys and seamless travel experiences with Borderless Priority Tours.'],
                'hero_image' => ['label' => 'Hero background image (leave empty to use the default cinematic slideshow)', 'type' => 'image', 'default' => null],
                'hero_cta_primary' => ['label' => 'Primary button label', 'type' => 'text', 'default' => 'Explore Destinations'],
                'hero_cta_secondary' => ['label' => 'Secondary button label', 'type' => 'text', 'default' => 'Plan Your Journey'],
                'show_experiences' => ['label' => 'Show section: Find Your Kind of Extraordinary', 'type' => 'toggle', 'default' => '1'],
                'show_tours' => ['label' => 'Show section: Featured tour packages', 'type' => 'toggle', 'default' => '1'],
                'show_regions' => ['label' => 'Show section: Explore the world', 'type' => 'toggle', 'default' => '1'],
                'show_why_us' => ['label' => 'Show section: Why choose us', 'type' => 'toggle', 'default' => '1'],
                'show_private' => ['label' => 'Show section: Private touring', 'type' => 'toggle', 'default' => '1'],
                'show_cruise' => ['label' => 'Show section: Cruise and tour', 'type' => 'toggle', 'default' => '1'],
                'show_visa' => ['label' => 'Show section: Visa services', 'type' => 'toggle', 'default' => '1'],
                'show_uae' => ['label' => 'Show section: UAE visa deals', 'type' => 'toggle', 'default' => '1'],
                'show_medical' => ['label' => 'Show section: Medical tourism', 'type' => 'toggle', 'default' => '1'],
                'show_banners' => ['label' => 'Show promotional banners', 'type' => 'toggle', 'default' => '1'],
                'show_stats' => ['label' => 'Show statistics section', 'type' => 'toggle', 'default' => '1'],
                'show_testimonials' => ['label' => 'Show testimonials', 'type' => 'toggle', 'default' => '1'],
                'show_blog' => ['label' => 'Show latest travel guides', 'type' => 'toggle', 'default' => '1'],
                'show_final_cta' => ['label' => 'Show final call-to-action', 'type' => 'toggle', 'default' => '1'],
                'stats_note' => ['label' => 'Statistics footnote (shown under the figures)', 'type' => 'text', 'default' => 'Figures are company-reported marketing statistics and are not independently verified.'],
            ],
        ],

        'seo' => [
            'label' => 'SEO Settings',
            'description' => 'Defaults used when a page does not define its own SEO title or description.',
            'fields' => [
                'seo_title' => ['label' => 'Default meta title', 'type' => 'text', 'default' => 'Borderless Priority Tours | Premium International Travel, Visas & Medical Tourism'],
                'seo_title_suffix' => ['label' => 'Title suffix', 'type' => 'text', 'default' => 'Borderless Priority Tours'],
                'seo_description' => ['label' => 'Default meta description', 'type' => 'textarea', 'default' => 'Borderless Priority Tours is a Lagos-based destination management company offering holiday packages, visa assistance, private transfers, flight quotations and medical tourism worldwide.'],
                'seo_og_image' => ['label' => 'Default social sharing image (1200×630)', 'type' => 'image', 'default' => null],
                'seo_allow_indexing' => ['label' => 'Allow search engines to index the website', 'type' => 'toggle', 'default' => '1'],
                'seo_google_verification' => ['label' => 'Google Search Console verification code', 'type' => 'text', 'default' => ''],
                'seo_analytics_id' => ['label' => 'Google Analytics measurement ID (e.g. G-XXXXXXX)', 'type' => 'text', 'default' => ''],
            ],
        ],
    ],
];

