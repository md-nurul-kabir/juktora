<?php

namespace Database\Seeders;

use App\Models\SitePage;
use Illuminate\Database\Seeder;

/** CMS pages (EN + BN). Existing pages are never overwritten. */
class SitePageSeeder extends Seeder
{
    public function run(): void
    {
        $row = fn (string $title, string $text, ?string $icon = null, ?string $service = null) => array_filter(['title' => $title, 'text' => $text, 'icon' => $icon, 'service_slug' => $service], fn ($v) => $v !== null) + ['title' => $title, 'text' => $text];
        $description = config('site.brand.description');

        $pages = [
            'home' => [
                'title' => ['en' => 'Home', 'bn' => 'হোম'],
                'subtitle' => ['en' => 'Software, apps and AI-powered automation for growing businesses.', 'bn' => 'বর্ধনশীল ব্যবসার জন্য সফটওয়্যার, অ্যাপ ও এআই-চালিত অটোমেশন।'],
                'sections' => [
                    'en' => [
                        'process_steps' => [
                            $row('Discover', 'We learn how your business works, agree on goals and define a clear, realistic scope.', 'Search'),
                            $row('Design', 'We map the flows and design clean interfaces you can review before any code is written.', 'PenTool'),
                            $row('Build', 'We develop in short iterations, share progress regularly and test as we go.', 'Code2'),
                            $row('Launch & support', 'We deploy, train your team and keep improving the product after launch.', 'Rocket'),
                        ],
                        'industries' => [
                            $row('Garments & buying houses', 'Buyer-ready websites plus sample, order and shipment tracking.', 'Shirt', 'garments-buying-house-systems'),
                            $row('Schools & education', 'Admissions, attendance, results and fees in one system.', 'GraduationCap', 'school-education-management'),
                            $row('Real estate', 'Property listings, project showcases and lead management.', 'Building2', 'real-estate-listing-portals'),
                            $row('Food & restaurants', 'Digital menus, online ordering and reservations.', 'UtensilsCrossed', 'food-restaurant-websites'),
                            $row('E-commerce', 'Online stores with local payments and delivery tracking.', 'ShoppingCart', 'e-commerce-websites'),
                            $row('Inventory & distribution', 'Stock, purchase and distribution across locations.', 'Truck', 'inventory-stock-management'),
                        ],
                    ],
                    'bn' => [
                        'process_steps' => [
                            $row('ডিসকভার', 'আপনার ব্যবসা কীভাবে চলে তা আমরা বুঝি, লক্ষ্য ঠিক করি এবং স্পষ্ট ও বাস্তবসম্মত কাজের পরিধি নির্ধারণ করি।', 'Search'),
                            $row('ডিজাইন', 'কোড লেখার আগেই আমরা কাজের ধাপ সাজাই এবং পরিষ্কার ইন্টারফেস ডিজাইন করি, যা আপনি দেখে মতামত দিতে পারেন।', 'PenTool'),
                            $row('ডেভেলপ', 'আমরা ছোট ছোট ধাপে ডেভেলপ করি, নিয়মিত অগ্রগতি দেখাই এবং সাথে সাথে টেস্ট করি।', 'Code2'),
                            $row('লঞ্চ ও সাপোর্ট', 'আমরা লাইভ করি, আপনার টিমকে প্রশিক্ষণ দিই এবং লঞ্চের পরও প্রোডাক্টের উন্নয়ন চালিয়ে যাই।', 'Rocket'),
                        ],
                        'industries' => [
                            $row('গার্মেন্টস ও বায়িং হাউস', 'বায়ারদের উপযোগী ওয়েবসাইট এবং স্যাম্পল, অর্ডার ও শিপমেন্ট ট্র্যাকিং।', 'Shirt', 'garments-buying-house-systems'),
                            $row('স্কুল ও শিক্ষা প্রতিষ্ঠান', 'ভর্তি, উপস্থিতি, ফলাফল ও ফি — এক সিস্টেমে।', 'GraduationCap', 'school-education-management'),
                            $row('রিয়েল এস্টেট', 'প্রপার্টি লিস্টিং, প্রজেক্ট শোকেস ও লিড ম্যানেজমেন্ট।', 'Building2', 'real-estate-listing-portals'),
                            $row('ফুড ও রেস্টুরেন্ট', 'ডিজিটাল মেনু, অনলাইন অর্ডার ও রিজার্ভেশন।', 'UtensilsCrossed', 'food-restaurant-websites'),
                            $row('ই-কমার্স', 'লোকাল পেমেন্ট ও ডেলিভারি ট্র্যাকিংসহ অনলাইন স্টোর।', 'ShoppingCart', 'e-commerce-websites'),
                            $row('ইনভেন্টরি ও ডিস্ট্রিবিউশন', 'একাধিক লোকেশনে স্টক, ক্রয় ও ডিস্ট্রিবিউশন।', 'Truck', 'inventory-stock-management'),
                        ],
                    ],
                ],
            ],
            'about' => [
                'title' => ['en' => 'About Juktora', 'bn' => 'যুক্তরা সম্পর্কে'],
                'subtitle' => ['en' => 'A software company built on clear thinking and steady progress.', 'bn' => 'স্পষ্ট চিন্তা ও ধারাবাহিক অগ্রগতির ওপর গড়া একটি সফটওয়্যার প্রতিষ্ঠান।'],
                'body' => [
                    'en' => '<p>'.e($description['en']).'</p><p>The name <strong>Juktora</strong> comes from <em>jukti</em> — the Bengali word for logic and reasoning. It reflects how we work: understand the problem first, reason through the options, and build the simplest solution that will keep working as your business grows.</p>',
                    'bn' => '<p>'.e($description['bn']).'</p><p><strong>যুক্তরা</strong> নামটি এসেছে <em>যুক্তি</em> শব্দ থেকে। এটি আমাদের কাজের ধরনকে তুলে ধরে: আগে সমস্যাটি ভালোভাবে বোঝা, যুক্তি দিয়ে বিকল্পগুলো বিচার করা, এবং এমন সহজ সমাধান তৈরি করা যা আপনার ব্যবসার বৃদ্ধির সাথেও কাজ করে যায়।</p>',
                ],
                'sections' => [
                    'en' => [
                        'values' => [
                            $row('Mission', 'Help businesses digitize, automate and grow with reliable, well-reasoned software.', 'Target'),
                            $row('Vision', 'Be a trusted technology partner for businesses in Bangladesh and beyond.', 'Compass'),
                            $row('Values', 'Honesty, clarity, ownership and steady improvement in everything we deliver.', 'Handshake'),
                        ],
                        'principles' => [
                            $row('Understand before building', 'We start with your goals and processes, not with technology.', 'Lightbulb'),
                            $row('Keep it simple', 'The simplest solution that works is easier to use, maintain and grow.', 'Layers'),
                            $row('Build for the long term', 'Clean code, documentation and security are part of every project.', 'ShieldCheck'),
                            $row('Communicate clearly', 'Regular updates, honest estimates and no surprises.', 'MessageSquare'),
                        ],
                    ],
                    'bn' => [
                        'values' => [
                            $row('লক্ষ্য', 'নির্ভরযোগ্য ও সুচিন্তিত সফটওয়্যারের মাধ্যমে ব্যবসাকে ডিজিটাল, স্বয়ংক্রিয় ও সমৃদ্ধ হতে সাহায্য করা।', 'Target'),
                            $row('ভিশন', 'বাংলাদেশ ও এর বাইরের ব্যবসাগুলোর জন্য একটি বিশ্বস্ত প্রযুক্তি অংশীদার হওয়া।', 'Compass'),
                            $row('মূল্যবোধ', 'আমাদের প্রতিটি কাজে সততা, স্পষ্টতা, দায়িত্ববোধ ও ধারাবাহিক উন্নয়ন।', 'Handshake'),
                        ],
                        'principles' => [
                            $row('আগে বুঝি, তারপর তৈরি করি', 'আমরা শুরু করি আপনার লক্ষ্য ও প্রক্রিয়া দিয়ে, প্রযুক্তি দিয়ে নয়।', 'Lightbulb'),
                            $row('সহজ রাখি', 'যে সহজ সমাধান কাজ করে, তা ব্যবহার, রক্ষণাবেক্ষণ ও বিস্তারে সহজ।', 'Layers'),
                            $row('দীর্ঘমেয়াদের জন্য তৈরি', 'পরিষ্কার কোড, ডকুমেন্টেশন ও নিরাপত্তা প্রতিটি প্রজেক্টের অংশ।', 'ShieldCheck'),
                            $row('স্পষ্ট যোগাযোগ', 'নিয়মিত আপডেট, সৎ অনুমান এবং কোনো অপ্রত্যাশিত চমক নয়।', 'MessageSquare'),
                        ],
                    ],
                ],
            ],
            'services' => [
                'title' => ['en' => 'Services', 'bn' => 'সেবাসমূহ'],
                'subtitle' => ['en' => 'From business websites to ERP, SaaS and AI — software built around how you work.', 'bn' => 'বিজনেস ওয়েবসাইট থেকে ইআরপি, স্যাস ও এআই — আপনার কাজের ধরন অনুযায়ী তৈরি সফটওয়্যার।'],
            ],
            'work' => [
                'title' => ['en' => 'Our Work', 'bn' => 'আমাদের কাজ'],
                'subtitle' => ['en' => 'A selection of websites, apps and systems we have designed and built.', 'bn' => 'আমাদের ডিজাইন ও তৈরি করা কিছু ওয়েবসাইট, অ্যাপ ও সিস্টেম।'],
            ],
            'pricing' => [
                'title' => ['en' => 'Pricing that fits your scope', 'bn' => 'আপনার প্রয়োজন অনুযায়ী মূল্য'],
                'subtitle' => ['en' => 'Every project is different, so we quote per scope. Pick the option closest to your needs and we will prepare a clear estimate.', 'bn' => 'প্রতিটি প্রজেক্ট আলাদা, তাই আমরা কাজের পরিধি অনুযায়ী কোটেশন দিই। আপনার প্রয়োজনের সবচেয়ে কাছের অপশনটি বেছে নিন, আমরা একটি স্পষ্ট হিসাব তৈরি করে দেব।'],
            ],
            'team' => [
                'title' => ['en' => 'Our Team', 'bn' => 'আমাদের টিম'],
                'subtitle' => ['en' => 'The people who plan, design, build and support your product.', 'bn' => 'যারা আপনার প্রোডাক্টের পরিকল্পনা, ডিজাইন, ডেভেলপমেন্ট ও সাপোর্টে কাজ করেন।'],
            ],
            'contact' => [
                'title' => ['en' => 'Tell us what you want to build.', 'bn' => 'আপনি কী তৈরি করতে চান, আমাদের জানান।'],
                'subtitle' => ['en' => "Share a short brief and we'll reply with next steps.", 'bn' => 'একটি সংক্ষিপ্ত ব্রিফ পাঠান, আমরা পরবর্তী ধাপ জানিয়ে উত্তর দেব।'],
            ],
        ];

        foreach ($pages as $slug => $data) {
            if (SitePage::where('slug', $slug)->exists()) {
                continue;
            }
            SitePage::create(['slug' => $slug, ...$data]);
        }
    }
}
