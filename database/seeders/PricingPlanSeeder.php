<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

/** All plans are "Custom quote" — no invented prices or discounts. */
class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $quote = ['en' => 'Custom quote', 'bn' => 'কাস্টম কোটেশন'];
        $cta = ['en' => 'Get a quote', 'bn' => 'কোটেশন নিন'];
        $plans = [
            ['business-website', 'websites', false,
                ['Business Website', 'বিজনেস ওয়েবসাইট'], ['Websites', 'ওয়েবসাইট'], ['Starter', 'শুরু করার জন্য'],
                ['Companies, consultants and service brands that need a professional online presence.', 'যেসব প্রতিষ্ঠান, কনসালট্যান্ট ও সার্ভিস ব্র্যান্ডের একটি প্রফেশনাল অনলাইন উপস্থিতি দরকার।'],
                ['Typically 2–4 weeks', 'সাধারণত 2–4 সপ্তাহ'],
                [['Responsive multi-page website', 'Easy content management', 'SEO foundations and analytics', 'Contact form and WhatsApp button'], ['রেসপন্সিভ মাল্টি-পেজ ওয়েবসাইট', 'সহজ কনটেন্ট ম্যানেজমেন্ট', 'এসইও-র মূল ভিত্তি ও অ্যানালিটিক্স', 'যোগাযোগ ফর্ম ও হোয়াটসঅ্যাপ বাটন']]],
            ['e-commerce-store', 'websites', true,
                ['E-commerce Store', 'ই-কমার্স স্টোর'], ['Websites', 'ওয়েবসাইট'], ['Most popular', 'সবচেয়ে জনপ্রিয়'],
                ['Shops and brands selling online with local payments and delivery.', 'লোকাল পেমেন্ট ও ডেলিভারিসহ অনলাইনে বিক্রি করা দোকান ও ব্র্যান্ড।'],
                ['Typically 4–8 weeks', 'সাধারণত 4–8 সপ্তাহ'],
                [['Product catalogue, cart and checkout', 'Local payment gateway integration', 'Order and delivery management', 'Email and WhatsApp order alerts'], ['পণ্য ক্যাটালগ, কার্ট ও চেকআউট', 'লোকাল পেমেন্ট গেটওয়ে ইন্টিগ্রেশন', 'অর্ডার ও ডেলিভারি ম্যানেজমেন্ট', 'ইমেইল ও হোয়াটসঅ্যাপে অর্ডার অ্যালার্ট']]],
            ['custom-software-erp', 'software', false,
                ['Custom Software & ERP', 'কাস্টম সফটওয়্যার ও ইআরপি'], ['Software', 'সফটওয়্যার'], ['Tailored', 'আপনার মাপে'],
                ['Businesses replacing spreadsheets and manual work with one connected system.', 'যেসব ব্যবসা স্প্রেডশিট ও হাতে-কলমে কাজের বদলে একটি সংযুক্ত সিস্টেম চায়।'],
                ['Scoped per project', 'প্রজেক্ট অনুযায়ী নির্ধারিত'],
                [['Discovery workshop and process mapping', 'Role-based modules and approvals', 'Reports, exports and dashboards', 'Training and handover'], ['ডিসকভারি ওয়ার্কশপ ও প্রসেস ম্যাপিং', 'রোল-ভিত্তিক মডিউল ও অনুমোদন', 'রিপোর্ট, এক্সপোর্ট ও ড্যাশবোর্ড', 'ট্রেনিং ও হস্তান্তর']]],
            ['mobile-app', 'software', false,
                ['Mobile App', 'মোবাইল অ্যাপ'], ['Software', 'সফটওয়্যার'], ['iOS & Android', 'iOS ও Android'],
                ['Products and services that need an app on iOS and Android.', 'যেসব প্রোডাক্ট ও সার্ভিসের iOS ও Android অ্যাপ প্রয়োজন।'],
                ['Typically 6–12 weeks', 'সাধারণত 6–12 সপ্তাহ'],
                [['Cross-platform iOS and Android app', 'Backend API and admin panel', 'Push notifications', 'Store submission support'], ['ক্রস-প্ল্যাটফর্ম iOS ও Android অ্যাপ', 'ব্যাকএন্ড এপিআই ও অ্যাডমিন প্যানেল', 'পুশ নোটিফিকেশন', 'স্টোরে প্রকাশে সহায়তা']]],
            ['saas-ai-solution', 'software', false,
                ['SaaS / AI Solution', 'স্যাস / এআই সমাধান'], ['Software', 'সফটওয়্যার'], ['Product', 'প্রোডাক্ট'],
                ['Founders and teams building a subscription product or adding AI to their workflow.', 'যেসব উদ্যোক্তা ও টিম সাবস্ক্রিপশন প্রোডাক্ট তৈরি করছেন বা কাজে এআই যুক্ত করতে চান।'],
                ['Scoped per project', 'প্রজেক্ট অনুযায়ী নির্ধারিত'],
                [['Product and architecture planning', 'Multi-tenant SaaS foundation', 'AI assistants and automation', 'Usage analytics'], ['প্রোডাক্ট ও আর্কিটেকচার পরিকল্পনা', 'মাল্টি-টেন্যান্ট স্যাস ভিত্তি', 'এআই অ্যাসিস্ট্যান্ট ও অটোমেশন', 'ব্যবহার বিশ্লেষণ']]],
            ['support-maintenance', 'support', false,
                ['Support & Maintenance', 'সাপোর্ট ও রক্ষণাবেক্ষণ'], ['Support', 'সাপোর্ট'], ['Ongoing', 'চলমান'],
                ['Teams that want their website or software kept secure, updated and improving.', 'যেসব টিম চায় তাদের ওয়েবসাইট বা সফটওয়্যার নিরাপদ, হালনাগাদ ও উন্নত থাকুক।'],
                ['Monthly', 'মাসিক'],
                [['Updates and security patches', 'Monitoring and backups', 'Bug fixes', 'Small improvements each month'], ['আপডেট ও নিরাপত্তা প্যাচ', 'মনিটরিং ও ব্যাকআপ', 'বাগ সমাধান', 'প্রতি মাসে ছোট উন্নয়ন']]],
        ];

        foreach ($plans as $index => [$slug, $groupKey, $highlighted, $name, $group, $badge, $audience, $duration, $features]) {
            if (PricingPlan::where('slug', $slug)->exists()) {
                continue;
            }
            PricingPlan::create([
                'slug' => $slug,
                'group_key' => $groupKey,
                'is_highlighted' => $highlighted,
                'is_active' => true,
                'sort_order' => $index + 1,
                'name' => ['en' => $name[0], 'bn' => $name[1]],
                'group' => ['en' => $group[0], 'bn' => $group[1]],
                'badge' => ['en' => $badge[0], 'bn' => $badge[1]],
                'audience' => ['en' => $audience[0], 'bn' => $audience[1]],
                'price_label' => $quote,
                'price_note' => ['en' => 'Quoted after a short discovery call', 'bn' => 'সংক্ষিপ্ত আলোচনার পর কোটেশন দেওয়া হয়'],
                'duration_label' => ['en' => $duration[0], 'bn' => $duration[1]],
                'features' => ['en' => $features[0], 'bn' => $features[1]],
                'cta_label' => $cta,
            ]);
        }
    }
}
