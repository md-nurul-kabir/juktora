<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::exists()) {
            return;
        }
        $faqs = [
            ['How much does a project cost?', 'Every project is quoted for its scope. Share a short brief and we will reply with a clear estimate, timeline and the next steps.',
                'একটি প্রজেক্টের খরচ কত?', 'প্রতিটি প্রজেক্টের খরচ তার কাজের পরিধি অনুযায়ী নির্ধারণ করা হয়। একটি সংক্ষিপ্ত ব্রিফ পাঠান, আমরা স্পষ্ট খরচ, সময়সীমা ও পরবর্তী ধাপ জানিয়ে দেব।'],
            ['How long does it take to build a website or app?', 'It depends on the scope. A business website usually takes a few weeks; custom software and apps are planned in phases so you can start using the first version early.',
                'একটি ওয়েবসাইট বা অ্যাপ তৈরি করতে কত সময় লাগে?', 'এটি কাজের পরিধির ওপর নির্ভর করে। একটি বিজনেস ওয়েবসাইটে সাধারণত কয়েক সপ্তাহ লাগে; কাস্টম সফটওয়্যার ও অ্যাপ ধাপে ধাপে পরিকল্পনা করা হয়, যাতে আপনি প্রথম সংস্করণ দ্রুত ব্যবহার শুরু করতে পারেন।'],
            ['Do you work with clients outside Bangladesh?', 'Yes. We work remotely with clients in Bangladesh and abroad, and communicate by email, video calls and WhatsApp.',
                'আপনারা কি বাংলাদেশের বাইরের ক্লায়েন্টদের সাথে কাজ করেন?', 'হ্যাঁ। আমরা বাংলাদেশ ও বিদেশের ক্লায়েন্টদের সাথে রিমোটলি কাজ করি এবং ইমেইল, ভিডিও কল ও হোয়াটসঅ্যাপে যোগাযোগ রাখি।'],
            ['Will I be able to update the content myself?', 'Yes. Websites come with an admin panel so your team can update text, images and other content without a developer.',
                'আমি কি নিজেই কনটেন্ট আপডেট করতে পারব?', 'হ্যাঁ। ওয়েবসাইটের সাথে একটি অ্যাডমিন প্যানেল থাকে, যাতে আপনার টিম ডেভেলপার ছাড়াই লেখা, ছবি ও অন্যান্য কনটেন্ট আপডেট করতে পারে।'],
            ['Do you provide support after launch?', 'Yes. We offer support and maintenance plans covering updates, security patches, backups and ongoing improvements.',
                'লঞ্চের পর কি আপনারা সাপোর্ট দেন?', 'হ্যাঁ। আমাদের সাপোর্ট ও রক্ষণাবেক্ষণ প্ল্যানে আপডেট, নিরাপত্তা প্যাচ, ব্যাকআপ ও চলমান উন্নয়ন অন্তর্ভুক্ত থাকে।'],
            ['Who owns the code and the data?', 'You do. Once the project is paid for, the source code, content and data belong to you, and we hand over everything you need.',
                'কোড ও ডেটার মালিক কে?', 'আপনি। প্রজেক্টের পেমেন্ট সম্পন্ন হলে সোর্স কোড, কনটেন্ট ও ডেটা আপনার, এবং প্রয়োজনীয় সবকিছু আমরা আপনাকে হস্তান্তর করি।'],
        ];
        foreach ($faqs as $index => [$q, $a, $qbn, $abn]) {
            Faq::create(['question' => ['en' => $q, 'bn' => $qbn], 'answer' => ['en' => $a, 'bn' => $abn], 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
