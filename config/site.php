<?php

use App\Support\SiteDomain;

/*
|--------------------------------------------------------------------------
| Juktora site registry — single source of truth
|--------------------------------------------------------------------------
| The public settings API, admin settings schema, validation rules, image
| upload allow-list and the setting seeder all derive from this file.
| Entry shape: key, group, type, label, help, default, public, translatable
| (+ optional max / options). Translatable defaults are ['en' => .., 'bn' => ..].
*/

$description = [
    'en' => 'Juktora Technologies is a software development and technology solutions company helping businesses digitize, automate, and grow through intelligent, AI-powered solutions. We specialize in web and mobile applications, custom business software, ERP systems, SaaS platforms and complex business challenges.',
    'bn' => 'যুক্তরা টেকনোলজিস একটি সফটওয়্যার ডেভেলপমেন্ট ও প্রযুক্তি সমাধানদাতা প্রতিষ্ঠান, যা বুদ্ধিদীপ্ত ও এআই-চালিত সমাধানের মাধ্যমে ব্যবসাকে ডিজিটাল, স্বয়ংক্রিয় ও আরও সমৃদ্ধ হতে সাহায্য করে। আমরা ওয়েব ও মোবাইল অ্যাপ্লিকেশন, কাস্টম বিজনেস সফটওয়্যার, ইআরপি সিস্টেম, স্যাস প্ল্যাটফর্ম এবং জটিল ব্যবসায়িক সমস্যার সমাধানে বিশেষজ্ঞ।',
];

$lead = [
    'en' => 'Juktora Technologies is a software development and technology solutions company helping businesses digitize, automate, and grow through intelligent, AI-powered solutions.',
    'bn' => 'যুক্তরা টেকনোলজিস একটি সফটওয়্যার ডেভেলপমেন্ট ও প্রযুক্তি সমাধানদাতা প্রতিষ্ঠান, যা বুদ্ধিদীপ্ত ও এআই-চালিত সমাধানের মাধ্যমে ব্যবসাকে ডিজিটাল, স্বয়ংক্রিয় ও আরও সমৃদ্ধ হতে সাহায্য করে।',
];

$s = fn (string $key, string $group, string $type, string $label, mixed $default = null, array $extra = []) => array_merge([
    'key' => $key, 'group' => $group, 'type' => $type, 'label' => $label, 'help' => '',
    'default' => $default, 'public' => true, 'translatable' => false,
], $extra);

return [
    'locales' => ['en' => 'English', 'bn' => 'বাংলা'],
    'default_locale' => 'en',

    // Public domain for example addresses (yourhotel.juktora.tech). Follows APP_URL; SITE_DOMAIN overrides it.
    'domain' => SiteDomain::resolve(env('APP_URL'), env('SITE_DOMAIN')),

    'brand' => [
        'description' => $description,
    ],

    // Lucide icon allow-list for services, industries, steps (mirrored by tests/fixtures/icons.json).
    'icons' => [
        'BarChart3', 'Bot', 'Boxes', 'Briefcase', 'Building2', 'Cloud', 'Code2', 'Compass', 'Cpu', 'Database', 'Dumbbell', 'Factory', 'Hotel',
        'Gauge', 'Globe', 'GraduationCap', 'Handshake', 'Layers', 'LayoutDashboard', 'LayoutTemplate', 'LifeBuoy',
        'Lightbulb', 'MessageSquare', 'Monitor', 'MonitorSmartphone', 'Package', 'Palette', 'PenTool', 'Rocket',
        'Search', 'Server', 'ShieldCheck', 'Shirt', 'ShoppingCart', 'Smartphone', 'Sparkles', 'Store', 'Target',
        'Truck', 'Users', 'UtensilsCrossed', 'Workflow', 'Wrench', 'Zap',
    ],

    'theme' => [
        'default_preset' => 'teal',
        'presets' => [
            'teal' => ['name' => 'Teal', 'primary' => '#0D9488'],
            'emerald' => ['name' => 'Emerald', 'primary' => '#059669'],
            'blue' => ['name' => 'Blue', 'primary' => '#2563EB'],
            'indigo' => ['name' => 'Indigo', 'primary' => '#4F46E5'],
            'violet' => ['name' => 'Violet', 'primary' => '#7C3AED'],
            'rose' => ['name' => 'Rose', 'primary' => '#E11D48'],
            'orange' => ['name' => 'Orange', 'primary' => '#EA580C'],
            'slate' => ['name' => 'Slate', 'primary' => '#475569'],
        ],
    ],

    // Stable option keys for the brief form; labels live in lang/{en,bn}/inquiry.php.
    'inquiry' => [
        'budgets' => ['not_sure', 'under_50k', '50k_150k', '150k_500k', 'above_500k'],
        'timelines' => ['asap', 'within_1_month', '1_3_months', 'flexible'],
        'statuses' => ['new', 'contacted', 'closed'],
    ],

    'team_link_types' => ['website', 'linkedin', 'github', 'x', 'facebook', 'email', 'fiverr'],

    // CMS pages and the repeatable sections each page supports.
    'pages' => [
        'home' => ['process_steps' => 6, 'industries' => 8],
        'about' => ['values' => 3, 'principles' => 6],
        'services' => [],
        'work' => [],
        'pricing' => [],
        'team' => [],
        'contact' => [],
    ],

    // Upload limits (kilobytes) and processing settings.
    'media' => [
        'max_kb' => 5120,
        'branding_max_kb' => 2048,
        'svg_max_kb' => 200,
        'max_project_images' => 12,
        'max_dimension' => 8000,
        'max_edge' => 2000,
        'thumb_width' => 800,
    ],

    'settings' => [
        // general
        $s('site_name', 'general', 'text', 'Site name', 'Juktora Technologies'),
        $s('brand_short', 'general', 'text', 'Short brand', 'Juktora'),
        $s('site_tagline', 'general', 'text', 'Tagline', ['en' => 'Built on Logic. Driven by Progress', 'bn' => 'যুক্তিতে গড়া, অগ্রগতিতে চালিত।'], ['translatable' => true]),
        $s('header_cta_label', 'general', 'text', 'Header call-to-action label', ['en' => 'Start a project', 'bn' => 'প্রজেক্ট শুরু করুন'], ['translatable' => true]),
        $s('header_cta_link', 'general', 'url', 'Header call-to-action link', '/contact', ['help' => 'A local path such as /contact or an https:// URL.']),

        // branding
        $s('site_logo', 'branding', 'image', 'Logo', null, ['help' => 'SVG, PNG, JPG or WebP up to 2 MB. Leave empty to show the text wordmark.', 'svg' => true]),
        $s('site_logo_dark', 'branding', 'image', 'Logo for dark backgrounds', null, ['help' => 'Used in the dark footer. Falls back to the main logo.', 'svg' => true]),
        $s('favicon', 'branding', 'image', 'Favicon', null, ['help' => 'Square SVG, PNG or ICO.', 'svg' => true, 'ico' => true]),
        $s('og_image', 'branding', 'image', 'Social preview image', null, ['help' => '1200×630 JPG or PNG recommended.']),

        // appearance
        $s('theme_mode', 'appearance', 'select', 'Theme mode', 'preset', ['options' => ['preset', 'custom']]),
        $s('theme_preset', 'appearance', 'select', 'Theme preset', 'teal', ['options' => 'theme_presets']),
        $s('theme_custom_color', 'appearance', 'color', 'Custom primary colour', null),

        // hero
        $s('hero_eyebrow', 'hero', 'text', 'Hero eyebrow', ['en' => 'Software & AI solutions from Bangladesh', 'bn' => 'বাংলাদেশ থেকে সফটওয়্যার ও এআই সমাধান'], ['translatable' => true]),
        $s('hero_title', 'hero', 'text', 'Hero title', ['en' => 'Built on Logic. Driven by Progress.', 'bn' => 'যুক্তিতে গড়া, অগ্রগতিতে চালিত।'], ['translatable' => true]),
        $s('hero_highlight', 'hero', 'text', 'Highlighted word(s) in the title', ['en' => 'Progress', 'bn' => 'অগ্রগতিতে'], ['translatable' => true, 'help' => 'Must appear in the title exactly as typed.']),
        $s('hero_lead', 'hero', 'textarea', 'Hero lead paragraph', $lead, ['translatable' => true]),
        $s('hero_points', 'hero', 'textarea', 'Hero trust points', [
            'en' => "Web & mobile apps\nERP & business software\nAI-powered automation\nBangladesh-focused, globally minded",
            'bn' => "ওয়েব ও মোবাইল অ্যাপ\nইআরপি ও বিজনেস সফটওয়্যার\nএআই-চালিত অটোমেশন\nবাংলাদেশ-কেন্দ্রিক, বিশ্বমানের ভাবনা",
        ], ['translatable' => true, 'help' => 'One point per line, up to four.']),

        // contact
        $s('email', 'contact', 'email', 'Email', 'rana.nurul.kabir66@gmail.com'),
        $s('phone', 'contact', 'text', 'Phone', '+880 1408512395'),
        $s('whatsapp', 'contact', 'text', 'WhatsApp number', '01933190565', ['help' => 'Bangladeshi or international number; the wa.me link is generated automatically.']),
        $s('address', 'contact', 'textarea', 'Address', ['en' => 'Monoara Housing, Pallabi, Dhaka, Bangladesh', 'bn' => 'মনোয়ারা হাউজিং, পল্লবী, ঢাকা, বাংলাদেশ'], ['translatable' => true]),
        $s('business_hours', 'contact', 'text', 'Business hours', ['en' => '', 'bn' => ''], ['translatable' => true, 'help' => 'Optional, e.g. "Sat–Thu, 10:00–19:00".']),
        $s('notification_email', 'contact', 'email', 'Inquiry notification email', 'rana.nurul.kabir66@gmail.com', ['public' => false, 'help' => 'New inquiries are emailed here.']),

        // social
        $s('linkedin_url', 'social', 'url', 'LinkedIn'),
        $s('github_url', 'social', 'url', 'GitHub'),
        $s('facebook_url', 'social', 'url', 'Facebook'),
        $s('x_url', 'social', 'url', 'X (Twitter)'),
        $s('youtube_url', 'social', 'url', 'YouTube'),

        // email
        $s('mail_from_name', 'email', 'text', 'Sender name', 'Juktora Technologies', ['public' => false]),
        $s('autoreply_enabled', 'email', 'boolean', 'Send automatic thank-you email to visitors', true, ['public' => false]),
        $s('autoreply_subject', 'email', 'text', 'Thank-you email subject', ['en' => 'Thank you for contacting Juktora Technologies', 'bn' => 'যুক্তরা টেকনোলজিস-এর সাথে যোগাযোগ করার জন্য ধন্যবাদ'], ['translatable' => true, 'public' => false]),
        $s('autoreply_body', 'email', 'textarea', 'Thank-you email message', [
            'en' => "Hi {name}, thank you for contacting us. We've received your message (reference {reference}) and we'll get back to you as soon as possible.",
            'bn' => 'প্রিয় {name}, আমাদের সাথে যোগাযোগ করার জন্য ধন্যবাদ। আপনার বার্তাটি (রেফারেন্স {reference}) আমরা পেয়েছি এবং যত দ্রুত সম্ভব আপনার সাথে যোগাযোগ করব।',
        ], ['translatable' => true, 'public' => false, 'help' => 'Placeholders: {name}, {reference}.']),
        $s('admin_notify_enabled', 'email', 'boolean', 'Email new inquiries to the notification address', true, ['public' => false]),

        // footer
        $s('footer_about_text', 'footer', 'textarea', 'Footer introduction', [
            'en' => 'Software development and technology solutions that help businesses digitize, automate and grow.',
            'bn' => 'সফটওয়্যার ডেভেলপমেন্ট ও প্রযুক্তি সমাধান, যা ব্যবসাকে ডিজিটাল, স্বয়ংক্রিয় ও সমৃদ্ধ হতে সাহায্য করে।',
        ], ['translatable' => true]),
        $s('footer_copyright', 'footer', 'text', 'Copyright text', ['en' => 'Juktora Technologies. All rights reserved.', 'bn' => 'যুক্তরা টেকনোলজিস। সর্বস্বত্ব সংরক্ষিত।'], ['translatable' => true]),

        // seo
        $s('seo_default_title', 'seo', 'text', 'Default page title', ['en' => 'Juktora Technologies — Built on Logic. Driven by Progress', 'bn' => 'যুক্তরা টেকনোলজিস — যুক্তিতে গড়া, অগ্রগতিতে চালিত'], ['translatable' => true]),
        $s('seo_default_description', 'seo', 'textarea', 'Default description', $description, ['translatable' => true]),

        // features
        $s('show_insights', 'features', 'boolean', 'Show the Insights (blog) section', false),
        $s('show_whatsapp_button', 'features', 'boolean', 'Show the floating WhatsApp button', true),
    ],
];
