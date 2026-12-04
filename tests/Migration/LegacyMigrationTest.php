<?php

use App\Models\Post;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

uses(TestCase::class);

it('upgrades a populated legacy database', function () {
    $legacy = collect(glob(database_path('migrations/*.php')))
        ->reject(fn ($f) => str_contains($f, '2026_11_29_') || str_contains($f, '2026_12_02_'))
        ->map(fn ($f) => 'database/migrations/'.basename($f))->values()->all();
    Artisan::call('migrate:fresh', ['--path' => $legacy, '--force' => true]);
    expect(Schema::hasTable('products'))->toBeTrue()->and(Schema::hasTable('services'))->toBeFalse();

    $userId = DB::table('users')->insertGetId(['name' => 'Old', 'email' => 'old@example.com', 'password' => 'x', 'created_at' => now(), 'updated_at' => now()]);
    DB::table('posts')->insert(['user_id' => $userId, 'title' => 'Legacy post', 'slug' => 'legacy-post', 'body' => '<p>Old body</p>', 'status' => 'published', 'created_at' => now(), 'updated_at' => now()]);
    DB::table('faqs')->insert(['question' => 'Old question?', 'answer' => 'Old answer.', 'is_published' => true, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()]);
    DB::table('site_pages')->insert(['slug' => 'about', 'title' => 'Old about', 'sections' => json_encode(['values' => [['title' => 'V', 'text' => 'T']]]), 'created_at' => now(), 'updated_at' => now()]);
    DB::table('stats')->insert(['label' => 'Buyers', 'value' => '10', 'created_at' => now(), 'updated_at' => now()]);
    DB::table('contact_messages')->insert(['name' => 'Visitor', 'email' => 'v@example.com', 'phone' => '0123', 'subject' => 'Hello', 'message' => 'Old message body', 'is_read' => true, 'created_at' => now(), 'updated_at' => now()]);
    DB::table('clients')->insert(['name' => 'Acme', 'slug' => 'acme', 'country' => 'BD', 'description' => 'x', 'created_at' => now(), 'updated_at' => now()]);
    DB::table('settings')->insert([
        ['key' => 'business_hours', 'value' => 'Sat–Thu', 'group' => 'contact', 'is_public' => true],
        ['key' => 'md_name', 'value' => 'Owner', 'group' => 'about_contact', 'is_public' => true],
        ['key' => 'site_name', 'value' => 'BD Knitwears', 'group' => 'general', 'is_public' => true],
    ]);

    Artisan::call('migrate', ['--force' => true]);

    foreach (['products', 'product_categories', 'carousel_slides', 'banners', 'home_sections', 'post_client', 'contact_messages', 'machines', 'post_categories'] as $table) {
        expect(Schema::hasTable($table))->toBeFalse("$table should be dropped");
    }
    expect(json_decode(DB::table('posts')->value('title'), true))->toBe(['en' => 'Legacy post'])
        ->and(json_decode(DB::table('posts')->value('body'), true))->toBe(['en' => '<p>Old body</p>'])
        ->and(json_decode(DB::table('faqs')->value('question'), true))->toBe(['en' => 'Old question?'])
        ->and((bool) DB::table('faqs')->value('is_active'))->toBeTrue()
        ->and(json_decode(DB::table('site_pages')->value('sections'), true))->toBe(['en' => ['values' => [['title' => 'V', 'text' => 'T']]]])
        ->and(json_decode(DB::table('stats')->value('label'), true))->toBe(['en' => 'Buyers']);

    $inquiry = DB::table('inquiries')->first();
    expect($inquiry->reference)->toBe('JT-'.str_pad((string) $inquiry->id, 6, '0', STR_PAD_LEFT))
        ->and($inquiry->message)->toBe("Hello\n\nOld message body")->and($inquiry->status)->toBe('contacted');

    expect(Schema::hasColumns('clients', ['slug', 'country', 'description']))->toBeFalse()->and(Schema::hasColumn('clients', 'is_active'))->toBeTrue();
    expect(json_decode(DB::table('settings')->where('key', 'business_hours')->value('value'), true))->toBe(['en' => 'Sat–Thu', 'bn' => ''])
        ->and(DB::table('settings')->where('key', 'md_name')->exists())->toBeFalse()
        ->and(DB::table('settings')->where('key', 'site_name')->exists())->toBeFalse();

    // The Eloquent layer reads the converted rows.
    expect(Post::first()->getTranslation('title', 'bn'))->toBe('Legacy post');
});
