<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/** The 14 Juktora services (EN + BN). Idempotent by slug; admin edits are preserved. */
class ServiceSeeder extends Seeder
{
    public static function services(): array
    {
        return [
            ['web-application-development', 'Globe', true,
                ['Web Application Development', 'ওয়েব অ্যাপ্লিকেশন ডেভেলপমেন্ট'],
                ['Fast, secure web applications and portals built around your workflows.', 'আপনার কাজের ধরন অনুযায়ী দ্রুত ও নিরাপদ ওয়েব অ্যাপ্লিকেশন ও পোর্টাল।'],
                ['We design and build web applications, customer portals and internal tools that are fast, secure and easy to maintain — from the first prototype to a stable production release.', 'প্রথম প্রোটোটাইপ থেকে শুরু করে স্থিতিশীল লাইভ রিলিজ পর্যন্ত — আমরা দ্রুত, নিরাপদ ও সহজে রক্ষণাবেক্ষণযোগ্য ওয়েব অ্যাপ্লিকেশন, কাস্টমার পোর্টাল ও ইন্টারনাল টুল ডিজাইন ও তৈরি করি।'],
                [['Responsive, accessible interfaces', 'Secure authentication and roles', 'API integrations', 'Scalable cloud deployment'], ['রেসপন্সিভ ও সহজে ব্যবহারযোগ্য ইন্টারফেস', 'নিরাপদ লগইন ও রোল ব্যবস্থাপনা', 'এপিআই ইন্টিগ্রেশন', 'স্কেলযোগ্য ক্লাউড ডিপ্লয়মেন্ট']]],
            ['mobile-app-development', 'Smartphone', true,
                ['Mobile App Development (iOS & Android)', 'মোবাইল অ্যাপ ডেভেলপমেন্ট (iOS ও Android)'],
                ['Native-quality mobile apps for iOS and Android from one codebase.', 'একটি কোডবেস থেকে iOS ও Android-এর জন্য মানসম্পন্ন মোবাইল অ্যাপ।'],
                ['We build cross-platform mobile apps that feel native, work well on everyday Android phones and connect cleanly to your backend systems.', 'আমরা এমন ক্রস-প্ল্যাটফর্ম মোবাইল অ্যাপ তৈরি করি যা নেটিভ অ্যাপের মতো অনুভূত হয়, সাধারণ অ্যান্ড্রয়েড ফোনেও ভালো চলে এবং আপনার ব্যাকএন্ড সিস্টেমের সাথে সহজে যুক্ত হয়।'],
                [['iOS and Android apps', 'Push notifications', 'Offline-friendly data sync', 'App Store and Play Store release'], ['iOS ও Android অ্যাপ', 'পুশ নোটিফিকেশন', 'অফলাইনেও কাজ করার মতো ডেটা সিঙ্ক', 'অ্যাপ স্টোর ও প্লে স্টোরে প্রকাশ']]],
            ['custom-business-software', 'Briefcase', true,
                ['Custom Business Software', 'কাস্টম বিজনেস সফটওয়্যার'],
                ['Software shaped around how your business actually works.', 'আপনার ব্যবসা যেভাবে চলে, ঠিক সেভাবে তৈরি সফটওয়্যার।'],
                ['When off-the-shelf tools do not fit, we build software around your real processes — replacing spreadsheets and manual steps with reliable, auditable systems.', 'রেডিমেড টুল যখন মানানসই হয় না, তখন আমরা আপনার বাস্তব প্রক্রিয়া অনুযায়ী সফটওয়্যার তৈরি করি — স্প্রেডশিট ও হাতে-কলমে কাজের বদলে নির্ভরযোগ্য ও যাচাইযোগ্য সিস্টেম।'],
                [['Workflow and approval flows', 'Role-based access', 'Reports and exports', 'Integration with existing tools'], ['ওয়ার্কফ্লো ও অনুমোদন প্রক্রিয়া', 'রোল-ভিত্তিক অ্যাক্সেস', 'রিপোর্ট ও এক্সপোর্ট', 'বিদ্যমান টুলের সাথে ইন্টিগ্রেশন']]],
            ['erp-systems', 'Boxes', true,
                ['ERP Systems', 'ইআরপি সিস্টেম'],
                ['Connected finance, inventory, HR and operations in one system.', 'ফাইন্যান্স, ইনভেন্টরি, এইচআর ও অপারেশনস — এক সিস্টেমে।'],
                ['We implement and customise ERP systems that bring accounts, purchasing, inventory, sales and HR together, so every team works from the same reliable data.', 'আমরা এমন ইআরপি সিস্টেম তৈরি ও কাস্টমাইজ করি যা হিসাব, ক্রয়, ইনভেন্টরি, বিক্রয় ও এইচআর একসাথে যুক্ত করে, যাতে প্রতিটি টিম একই নির্ভরযোগ্য ডেটা নিয়ে কাজ করে।'],
                [['Accounts and finance', 'Purchase and sales', 'Inventory and warehouses', 'HR and payroll'], ['হিসাব ও ফাইন্যান্স', 'ক্রয় ও বিক্রয়', 'ইনভেন্টরি ও গুদাম', 'এইচআর ও বেতন']]],
            ['saas-platform-development', 'Cloud', true,
                ['SaaS Platform Development', 'স্যাস প্ল্যাটফর্ম ডেভেলপমেন্ট'],
                ['Multi-tenant SaaS products with subscriptions and admin tools.', 'সাবস্ক্রিপশন ও অ্যাডমিন টুলসহ মাল্টি-টেন্যান্ট স্যাস প্রোডাক্ট।'],
                ['We help founders and companies turn an idea into a subscription product: multi-tenant architecture, billing, onboarding and the admin tooling needed to run it.', 'আমরা উদ্যোক্তা ও প্রতিষ্ঠানকে একটি আইডিয়াকে সাবস্ক্রিপশন প্রোডাক্টে রূপ দিতে সাহায্য করি: মাল্টি-টেন্যান্ট আর্কিটেকচার, বিলিং, অনবোর্ডিং এবং পরিচালনার জন্য প্রয়োজনীয় অ্যাডমিন টুল।'],
                [['Multi-tenant architecture', 'Subscriptions and billing', 'Usage analytics', 'Admin and support tools'], ['মাল্টি-টেন্যান্ট আর্কিটেকচার', 'সাবস্ক্রিপশন ও বিলিং', 'ব্যবহার বিশ্লেষণ', 'অ্যাডমিন ও সাপোর্ট টুল']]],
            ['ai-solutions-automation', 'Sparkles', true,
                ['AI-Powered Solutions & Automation', 'এআই-চালিত সমাধান ও অটোমেশন'],
                ['Practical AI assistants, document processing and smart automation.', 'বাস্তবসম্মত এআই অ্যাসিস্ট্যান্ট, ডকুমেন্ট প্রসেসিং ও স্মার্ট অটোমেশন।'],
                ['We apply AI where it creates measurable value: chat assistants trained on your content, document and data extraction, smart search and automated routine tasks.', 'যেখানে এআই সত্যিকারের মূল্য তৈরি করে সেখানেই আমরা তা প্রয়োগ করি: আপনার কনটেন্ট থেকে শেখা চ্যাট অ্যাসিস্ট্যান্ট, ডকুমেন্ট ও ডেটা এক্সট্র্যাকশন, স্মার্ট সার্চ এবং নিয়মিত কাজের অটোমেশন।'],
                [['AI chat assistants', 'Document and data extraction', 'Smart search', 'Automated workflows'], ['এআই চ্যাট অ্যাসিস্ট্যান্ট', 'ডকুমেন্ট ও ডেটা এক্সট্র্যাকশন', 'স্মার্ট সার্চ', 'স্বয়ংক্রিয় ওয়ার্কফ্লো']]],
            ['inventory-stock-management', 'Package', false,
                ['Inventory & Stock Management', 'ইনভেন্টরি ও স্টক ম্যানেজমেন্ট'],
                ['Real-time stock, purchase and distribution tracking.', 'রিয়েল-টাইমে স্টক, ক্রয় ও ডিস্ট্রিবিউশন ট্র্যাকিং।'],
                ['Track stock across shops and warehouses, manage purchases and suppliers, and get alerts before you run out — on the web and on mobile.', 'দোকান ও গুদাম জুড়ে স্টক ট্র্যাক করুন, ক্রয় ও সাপ্লায়ার পরিচালনা করুন এবং স্টক শেষ হওয়ার আগেই অ্যালার্ট পান — ওয়েব ও মোবাইলে।'],
                [['Multi-location stock', 'Barcode support', 'Low-stock alerts', 'Purchase and supplier records'], ['একাধিক লোকেশনের স্টক', 'বারকোড সাপোর্ট', 'স্টক কমে গেলে অ্যালার্ট', 'ক্রয় ও সাপ্লায়ার রেকর্ড']]],
            ['e-commerce-websites', 'ShoppingCart', false,
                ['E-commerce Websites', 'ই-কমার্স ওয়েবসাইট'],
                ['Online stores with local payments, delivery and order management.', 'লোকাল পেমেন্ট, ডেলিভারি ও অর্ডার ম্যানেজমেন্টসহ অনলাইন স্টোর।'],
                ['We build online stores that load quickly on mobile, accept local payment methods and give you a clear dashboard for products, orders and deliveries.', 'আমরা এমন অনলাইন স্টোর তৈরি করি যা মোবাইলে দ্রুত লোড হয়, লোকাল পেমেন্ট মাধ্যম গ্রহণ করে এবং পণ্য, অর্ডার ও ডেলিভারির জন্য স্পষ্ট ড্যাশবোর্ড দেয়।'],
                [['Product catalogue and search', 'Local payment gateways', 'Order and delivery tracking', 'Discounts and coupons'], ['পণ্য ক্যাটালগ ও সার্চ', 'লোকাল পেমেন্ট গেটওয়ে', 'অর্ডার ও ডেলিভারি ট্র্যাকিং', 'ডিসকাউন্ট ও কুপন']]],
            ['food-restaurant-websites', 'UtensilsCrossed', false,
                ['Food & Restaurant Websites / Ordering', 'ফুড ও রেস্টুরেন্ট ওয়েবসাইট / অর্ডারিং'],
                ['Menus, online ordering and table reservations for restaurants.', 'রেস্টুরেন্টের জন্য মেনু, অনলাইন অর্ডার ও টেবিল রিজার্ভেশন।'],
                ['Give customers a simple way to browse your menu, order online or reserve a table, while your team manages orders from one screen.', 'গ্রাহকদের মেনু দেখা, অনলাইনে অর্ডার বা টেবিল বুক করার সহজ উপায় দিন, আর আপনার টিম এক স্ক্রিন থেকে সব অর্ডার পরিচালনা করুক।'],
                [['Digital menu', 'Online ordering', 'Table reservations', 'Kitchen order view'], ['ডিজিটাল মেনু', 'অনলাইন অর্ডার', 'টেবিল রিজার্ভেশন', 'কিচেন অর্ডার ভিউ']]],
            ['garments-buying-house-systems', 'Shirt', false,
                ['Garments & Buying-House Websites and Systems', 'গার্মেন্টস ও বায়িং হাউস ওয়েবসাইট ও সিস্টেম'],
                ['Company websites, sampling and order-tracking systems for apparel.', 'অ্যাপারেল খাতের জন্য কোম্পানি ওয়েবসাইট, স্যাম্পলিং ও অর্ডার ট্র্যাকিং সিস্টেম।'],
                ['Professional websites for garments and buying houses, plus systems to track samples, orders, production stages and shipments for international buyers.', 'গার্মেন্টস ও বায়িং হাউসের জন্য প্রফেশনাল ওয়েবসাইট, এবং আন্তর্জাতিক বায়ারদের জন্য স্যাম্পল, অর্ডার, প্রোডাকশন ধাপ ও শিপমেন্ট ট্র্যাক করার সিস্টেম।'],
                [['Buyer-ready company website', 'Sample and order tracking', 'Production status updates', 'Shipment documents'], ['বায়ারদের জন্য উপযোগী কোম্পানি ওয়েবসাইট', 'স্যাম্পল ও অর্ডার ট্র্যাকিং', 'প্রোডাকশন স্ট্যাটাস আপডেট', 'শিপমেন্ট ডকুমেন্ট']]],
            ['school-education-management', 'GraduationCap', false,
                ['School & Education Management Systems', 'স্কুল ও শিক্ষা ব্যবস্থাপনা সিস্টেম'],
                ['Admissions, attendance, results and fees in one platform.', 'ভর্তি, উপস্থিতি, ফলাফল ও ফি — এক প্ল্যাটফর্মে।'],
                ['Manage admissions, classes, attendance, exams, results and fee collection, with portals for teachers, students and guardians.', 'ভর্তি, ক্লাস, উপস্থিতি, পরীক্ষা, ফলাফল ও ফি সংগ্রহ পরিচালনা করুন — শিক্ষক, শিক্ষার্থী ও অভিভাবকদের জন্য আলাদা পোর্টালসহ।'],
                [['Admissions and student records', 'Attendance and exams', 'Results and report cards', 'Fee collection'], ['ভর্তি ও শিক্ষার্থী রেকর্ড', 'উপস্থিতি ও পরীক্ষা', 'ফলাফল ও রিপোর্ট কার্ড', 'ফি সংগ্রহ']]],
            ['real-estate-listing-portals', 'Building2', false,
                ['Real-Estate Websites & Listing Portals', 'রিয়েল এস্টেট ওয়েবসাইট ও লিস্টিং পোর্টাল'],
                ['Property listings with search, maps and lead capture.', 'সার্চ, ম্যাপ ও লিড সংগ্রহসহ প্রপার্টি লিস্টিং।'],
                ['Showcase projects and properties with rich listings, filters and maps, and route every enquiry to the right agent.', 'বিস্তারিত লিস্টিং, ফিল্টার ও ম্যাপসহ প্রজেক্ট ও প্রপার্টি তুলে ধরুন এবং প্রতিটি অনুসন্ধান সঠিক এজেন্টের কাছে পৌঁছে দিন।'],
                [['Property listings and filters', 'Map view', 'Lead capture and routing', 'Agent dashboard'], ['প্রপার্টি লিস্টিং ও ফিল্টার', 'ম্যাপ ভিউ', 'লিড সংগ্রহ ও বণ্টন', 'এজেন্ট ড্যাশবোর্ড']]],
            ['business-websites-portfolios', 'LayoutTemplate', false,
                ['Business Websites & Portfolios', 'বিজনেস ওয়েবসাইট ও পোর্টফোলিও'],
                ['Clean, fast company websites that are easy to update.', 'পরিষ্কার, দ্রুত এবং সহজে আপডেটযোগ্য কোম্পানি ওয়েবসাইট।'],
                ['A professional website that explains what you do, loads quickly, ranks well and lets your team update content without a developer.', 'একটি প্রফেশনাল ওয়েবসাইট যা আপনার কাজ স্পষ্টভাবে তুলে ধরে, দ্রুত লোড হয়, সার্চে ভালো অবস্থান পায় এবং ডেভেলপার ছাড়াই আপনার টিম কনটেন্ট আপডেট করতে পারে।'],
                [['Modern responsive design', 'Easy content management', 'SEO foundations', 'Contact and WhatsApp leads'], ['আধুনিক রেসপন্সিভ ডিজাইন', 'সহজ কনটেন্ট ম্যানেজমেন্ট', 'এসইও-র মূল ভিত্তি', 'যোগাযোগ ও হোয়াটসঅ্যাপ লিড']]],
            ['business-process-automation-dashboards', 'Workflow', false,
                ['Business Process Automation & Dashboards', 'বিজনেস প্রসেস অটোমেশন ও ড্যাশবোর্ড'],
                ['Automate repetitive work and see your numbers at a glance.', 'পুনরাবৃত্তিমূলক কাজ স্বয়ংক্রিয় করুন এবং এক নজরে আপনার তথ্য দেখুন।'],
                ['We connect your tools, automate repetitive steps and build dashboards that show the numbers that matter, updated automatically.', 'আমরা আপনার টুলগুলো যুক্ত করি, পুনরাবৃত্তিমূলক ধাপ স্বয়ংক্রিয় করি এবং গুরুত্বপূর্ণ তথ্য দেখানো স্বয়ংক্রিয়ভাবে আপডেট হওয়া ড্যাশবোর্ড তৈরি করি।'],
                [['Workflow automation', 'Live dashboards', 'Scheduled reports', 'Tool and data integrations'], ['ওয়ার্কফ্লো অটোমেশন', 'লাইভ ড্যাশবোর্ড', 'নির্ধারিত রিপোর্ট', 'টুল ও ডেটা ইন্টিগ্রেশন']]],
        ];
    }

    public function run(): void
    {
        foreach (self::services() as $index => [$slug, $icon, $featured, $title, $short, $description, $features]) {
            if (Service::where('slug', $slug)->exists()) {
                continue;
            }
            Service::create([
                'slug' => $slug,
                'icon' => $icon,
                'is_featured' => $featured,
                'is_active' => true,
                'sort_order' => $index + 1,
                'title' => ['en' => $title[0], 'bn' => $title[1]],
                'short_description' => ['en' => $short[0], 'bn' => $short[1]],
                'description' => ['en' => '<p>'.e($description[0]).'</p>', 'bn' => '<p>'.e($description[1]).'</p>'],
                'features' => ['en' => $features[0], 'bn' => $features[1]],
            ]);
        }
    }
}
