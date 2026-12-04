<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/** Sector platforms (own or rent). Runs once per slug: rows already marked as a sector are left alone. */
class SectorSeeder extends Seeder
{
    public static function sectors(): array
    {
        $own = ['We build it around your process. You pay once and own the system, with optional support.', 'আপনার কাজের ধরন অনুযায়ী তৈরি করি। একবার মূল্য দিন, সিস্টেম আপনার; সাপোর্ট ঐচ্ছিক।'];
        $size = fn (string $en, string $bn) => ["A monthly fee based on $en, with hosting, updates and support included.", "{$bn} অনুযায়ী মাসিক ফি; হোস্টিং, আপডেট ও সাপোর্টসহ।"];

        return [
            ['food-restaurant-websites', 'Hotel', 'yourhotel', ['Hotels & Restaurants', 'হোটেল ও রেস্টুরেন্ট'], ['Do you run a hotel or restaurant?', 'আপনার কি হোটেল বা রেস্টুরেন্ট আছে?'],
                ['Rooms, tables, kitchen orders, payments and customers in one place.', 'রুম, টেবিল, কিচেন অর্ডার, পেমেন্ট ও কাস্টমার এক জায়গায়।'],
                [['Online orders and table booking', 'Room reservations', 'Kitchen order board', 'bKash, Nagad, card and cash records', 'Customer list and repeat visits', 'Daily sales reports'], ['অনলাইন অর্ডার ও টেবিল বুকিং', 'রুম রিজার্ভেশন', 'কিচেন অর্ডার বোর্ড', 'বিকাশ, নগদ, কার্ড ও ক্যাশের হিসাব', 'কাস্টমার তালিকা', 'দৈনিক বিক্রির রিপোর্ট']],
                $own, ['Use our platform with your own brand. Pay a monthly fee, or 10–30% commission on online orders and bookings only. Walk-in sales stay commission-free.', 'নিজের ব্র্যান্ডে আমাদের প্ল্যাটফর্ম ব্যবহার করুন। মাসিক ফি, অথবা শুধু অনলাইন অর্ডার ও বুকিংয়ে ১০–৩০% কমিশন। সরাসরি বিক্রিতে কমিশন নেই।']],
            ['school-education-management', 'GraduationCap', 'yourschool', ['Schools & Education', 'স্কুল ও শিক্ষা'], ['Starting or running a school?', 'স্কুল শুরু করছেন বা চালাচ্ছেন?'],
                ['From admission to results, with guardians kept informed.', 'ভর্তি থেকে ফলাফল, অভিভাবকদের জানিয়ে।'],
                [['Admissions and student records', 'Attendance', 'Exams and report cards', 'Fee collection and dues', 'Notices for guardians', 'Teacher and class routines'], ['ভর্তি ও শিক্ষার্থী রেকর্ড', 'উপস্থিতি', 'পরীক্ষা ও রিপোর্ট কার্ড', 'ফি সংগ্রহ ও বকেয়া', 'অভিভাবকদের নোটিশ', 'শিক্ষক ও ক্লাস রুটিন']],
                $own, $size('the number of students', 'শিক্ষার্থীর সংখ্যা')],
            ['garments-buying-house-systems', 'Shirt', 'yourhouse', ['Garments & Buying Houses', 'গার্মেন্টস ও বায়িং হাউজ'], ['Still tracking orders in Excel?', 'এখনও এক্সেলে অর্ডার ট্র্যাক করছেন?'],
                ['Follow every order from sample to shipment.', 'স্যাম্পল থেকে শিপমেন্ট পর্যন্ত প্রতিটি অর্ডার অনুসরণ করুন।'],
                [['Buyers, styles and samples', 'Costing and quotations', 'Time and action calendar', 'Production progress', 'Quality inspection reports', 'Shipment documents'], ['বায়ার, স্টাইল ও স্যাম্পল', 'কস্টিং ও কোটেশন', 'টাইম অ্যান্ড অ্যাকশন ক্যালেন্ডার', 'প্রোডাকশন অগ্রগতি', 'কোয়ালিটি রিপোর্ট', 'শিপমেন্ট ডকুমেন্ট']],
                $own, $size('users and order volume', 'ব্যবহারকারী ও অর্ডারের পরিমাণ')],
            ['factory-management', 'Factory', 'yourfactory', ['Factories', 'কারখানা'], ['Do you run a factory?', 'আপনার কি কারখানা আছে?'],
                ['Know your stock, production and costs every day.', 'প্রতিদিন স্টক, উৎপাদন ও খরচ জানুন।'],
                [['Raw material and finished stock', 'Production batches', 'Purchases and suppliers', 'Attendance and payroll', 'Dealer orders and dues', 'Cost and profit reports'], ['কাঁচামাল ও তৈরি পণ্যের স্টক', 'প্রোডাকশন ব্যাচ', 'ক্রয় ও সরবরাহকারী', 'উপস্থিতি ও বেতন', 'ডিলার অর্ডার ও বকেয়া', 'খরচ ও লাভের রিপোর্ট']],
                $own, $size('users and modules', 'ব্যবহারকারী ও মডিউল')],
            ['gym-management', 'Dumbbell', 'yourgym', ['Gyms & Fitness', 'জিম ও ফিটনেস'], ['Do you own a gym?', 'আপনার কি জিম আছে?'],
                ['Members, renewals and payments without the notebook.', 'খাতা ছাড়াই সদস্য, নবায়ন ও পেমেন্ট।'],
                [['Member profiles', 'Packages and renewals', 'Due reminders', 'Check-ins', 'Trainer schedules', 'Income and expense reports'], ['সদস্য প্রোফাইল', 'প্যাকেজ ও নবায়ন', 'বকেয়া রিমাইন্ডার', 'চেক-ইন', 'ট্রেইনার শিডিউল', 'আয়-ব্যয়ের রিপোর্ট']],
                $own, $size('active members', 'সক্রিয় সদস্য')],
        ];
    }

    public function run(): void
    {
        foreach (self::sectors() as $i => [$slug, $icon, $subdomain, $title, $audience, $short, $features, $own, $rent]) {
            $service = Service::firstOrNew(['slug' => $slug]);
            if ($service->type === 'sector') {
                continue;
            }
            $both = fn (array $v) => ['en' => $v[0], 'bn' => $v[1]];
            $service->fill([
                'type' => 'sector', 'icon' => $icon, 'subdomain' => $subdomain, 'is_featured' => false, 'is_active' => true, 'sort_order' => 100 + $i,
                'title' => $both($title), 'audience' => $both($audience), 'short_description' => $both($short),
                'features' => $both($features), 'own_offer' => $both($own), 'rent_offer' => $both($rent),
            ]);
            if (! $service->exists) {
                $service->description = ['en' => '<p>'.e($short[0]).'</p>', 'bn' => '<p>'.e($short[1]).'</p>'];
            }
            $service->save();
        }
    }
}
