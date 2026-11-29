<?php

use App\Mail\InquiryAutoReply;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Mail::fake();
    $this->service = Service::factory()->create(['slug' => 'erp-systems', 'title' => t('ERP Systems', 'ইআরপি সিস্টেম')]);
    $this->plan = PricingPlan::factory()->create(['slug' => 'e-commerce-store']);
});

function brief(array $overrides = []): array
{
    return ['name' => 'Karim', 'email' => 'karim@example.com', 'phone' => '+880 1933-190565', 'company' => 'Karim Traders', 'service' => 'erp-systems', 'plan' => 'e-commerce-store', 'budget' => '50k_150k', 'timeline' => '1_3_months', 'message' => 'We need an ERP for our distribution business.', 'source_page' => '/contact', ...$overrides];
}

it('stores a project brief, returns a reference and records request metadata', function () {
    $response = $this->postJson('/api/v1/inquiries', brief(), ['User-Agent' => 'PestBrowser/1.0'])->assertCreated()
        ->assertJsonPath('message', "Thank you — we've received your message and will get back to you as soon as possible.");
    $inquiry = Inquiry::first();
    expect($response->json('data.reference'))->toBe('JT-000001')->toBe($inquiry->reference)
        ->and($inquiry->type)->toBe('project_brief')->and($inquiry->locale)->toBe('en')
        ->and($inquiry->ip_address)->toBe('127.0.0.1')->and($inquiry->user_agent)->toBe('PestBrowser/1.0')
        ->and($inquiry->status)->toBe('new')->and($inquiry->auto_reply_status)->toBe('sent')->and($inquiry->admin_notified_at)->not->toBeNull();
});

it('stores a plain message as a contact inquiry', function () {
    $this->postJson('/api/v1/inquiries', ['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hello there, just a question.'])->assertCreated();
    expect(Inquiry::first()->type)->toBe('contact');
});

it('validates every field', function (array $payload, string $field) {
    $this->postJson('/api/v1/inquiries', brief($payload))->assertStatus(422)->assertJsonValidationErrors($field);
})->with([
    [['name' => ''], 'name'], [['name' => str_repeat('a', 101)], 'name'], [['email' => 'nope'], 'email'],
    [['phone' => 'abc'], 'phone'], [['phone' => '123'], 'phone'], [['service' => 'unknown-service'], 'service'],
    [['plan' => 'gold'], 'plan'], [['budget' => 'millions'], 'budget'], [['timeline' => 'someday'], 'timeline'],
    [['message' => 'short'], 'message'], [['message' => str_repeat('a', 5001)], 'message'],
]);

it('accepts "other" as the service', function () {
    $this->postJson('/api/v1/inquiries', brief(['service' => 'other']))->assertCreated();
});

it('returns localized validation messages and success text in Bengali', function () {
    $errors = $this->postJson('/api/v1/inquiries?lang=bn', brief(['name' => '']))->assertStatus(422)->json('errors.name.0');
    expect($errors)->toContain('নাম')->toContain('আবশ্যক');
    $this->postJson('/api/v1/inquiries', brief(), ['X-Locale' => 'bn'])->assertCreated()->assertJsonPath('message', 'ধন্যবাদ — আপনার বার্তাটি আমরা পেয়েছি এবং যত দ্রুত সম্ভব আপনার সাথে যোগাযোগ করব।');
    expect(Inquiry::first()->locale)->toBe('bn');
});

it('silently drops honeypot submissions', function () {
    $this->postJson('/api/v1/inquiries', brief(['website' => 'http://spam.example']))->assertCreated();
    expect(Inquiry::count())->toBe(0);
    Mail::assertNothingQueued();
    Mail::assertNothingSent();
});

it('throttles to 5 per minute', function () {
    foreach (range(1, 5) as $i) {
        $this->postJson('/api/v1/inquiries', brief())->assertCreated();
    }
    $this->postJson('/api/v1/inquiries', brief())->assertStatus(429)->assertJsonStructure(['message']);
});

it('caps inquiries at 30 per day per IP', function () {
    foreach (range(1, 30) as $i) {
        if ($i % 5 === 1 && $i > 1) {
            $this->travel(2)->minutes();
        }
        $this->postJson('/api/v1/inquiries', brief())->assertCreated();
    }
    $this->travel(2)->minutes();
    $this->postJson('/api/v1/inquiries', brief())->assertStatus(429);
});

it('sends the auto-reply with placeholders replaced and Reply-To set', function () {
    SiteSettings::put('notification_email', 'owner@juktora.test');
    $this->postJson('/api/v1/inquiries', brief())->assertCreated();

    Mail::assertQueued(InquiryAutoReply::class, function (InquiryAutoReply $mail) {
        $envelope = $mail->envelope();
        $html = $mail->render();

        return $mail->hasTo('karim@example.com')
            && $envelope->subject === 'Thank you for contacting Juktora Technologies'
            && $envelope->replyTo[0]->address === 'owner@juktora.test'
            && str_contains($html, 'Hi Karim, thank you for contacting us')
            && str_contains($html, 'JT-000001')
            && str_contains($html, 'ERP Systems')
            && str_contains($html, '৳50,000 – ৳1,50,000');
    });
});

it('sends the auto-reply in Bengali for Bengali submissions', function () {
    $this->postJson('/api/v1/inquiries?lang=bn', brief())->assertCreated();
    Mail::assertQueued(InquiryAutoReply::class, function (InquiryAutoReply $mail) {
        $html = $mail->render();

        return $mail->envelope()->subject === 'যুক্তরা টেকনোলজিস-এর সাথে যোগাযোগ করার জন্য ধন্যবাদ'
            && str_contains($html, 'প্রিয় Karim')
            && str_contains($html, 'ইআরপি সিস্টেম')
            && str_contains($html, 'lang="bn"');
    });
});

it('uses the configured subject/body templates', function () {
    SiteSettings::put('autoreply_subject', t('Thanks {name}!', 'ধন্যবাদ {name}!'));
    SiteSettings::put('autoreply_body', t('Ref {reference} for {name}.', null));
    $this->postJson('/api/v1/inquiries', brief())->assertCreated();
    Mail::assertQueued(InquiryAutoReply::class, fn ($m) => $m->envelope()->subject === 'Thanks Karim!' && str_contains($m->render(), 'Ref JT-000001 for Karim.'));
});

it('notifies the admin in English with all fields and the visitor locale', function () {
    $this->postJson('/api/v1/inquiries?lang=bn', brief())->assertCreated();
    Mail::assertQueued(InquiryReceived::class, function (InquiryReceived $mail) {
        $html = $mail->render();

        return $mail->hasTo('rana.nurul.kabir66@gmail.com')
            && $mail->envelope()->replyTo[0]->address === 'karim@example.com'
            && str_contains($html, 'Karim Traders') && str_contains($html, 'ERP Systems') && str_contains($html, 'বাংলা')
            && str_contains($html, 'Reply by email') && str_contains($html, 'https://wa.me/8801933190565') && str_contains($html, '/admin/inquiries/');
    });
});

it('respects the email toggles', function () {
    SiteSettings::put('autoreply_enabled', false);
    SiteSettings::put('admin_notify_enabled', false);
    $this->postJson('/api/v1/inquiries', brief())->assertCreated();
    Mail::assertNothingQueued();
    expect(Inquiry::first()->auto_reply_status)->toBe('skipped')->and(Inquiry::first()->admin_notified_at)->toBeNull();
});

it('still returns 201 when the mailer fails', function () {
    // Real (non-fake) mailer pointing at a closed port.
    Mail::swap(new MailManager(app()));
    config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1, 'mail.mailers.smtp.timeout' => 1]);
    $this->postJson('/api/v1/inquiries', brief())->assertCreated()->assertJsonPath('data.reference', 'JT-000001');
    expect(Inquiry::first()->auto_reply_status)->toBe('failed')->and(Inquiry::first()->admin_notified_at)->toBeNull();
});

it('lets inquiry managers list, filter, update, export and delete inquiries', function () {
    Inquiry::factory()->create(['name' => 'Alpha', 'locale' => 'bn', 'status' => 'new', 'message' => '=HYPERLINK("x")']);
    Inquiry::factory()->create(['name' => 'Beta', 'status' => 'closed', 'type' => 'project_brief']);

    asEditor()->getJson('/api/v1/admin/inquiries?status=new')->assertOk()->assertJsonPath('data.meta.total', 1)->assertJsonPath('data.data.0.name', 'Alpha');
    asEditor()->getJson('/api/v1/admin/inquiries?locale=bn')->assertJsonPath('data.meta.total', 1);
    asEditor()->getJson('/api/v1/admin/inquiries?type=project_brief')->assertJsonPath('data.data.0.name', 'Beta');
    asEditor()->getJson('/api/v1/admin/inquiries?search=Beta')->assertJsonPath('data.meta.total', 1);
    asEditor()->getJson('/api/v1/admin/inquiries?from='.now()->toDateString().'&to='.now()->toDateString())->assertJsonPath('data.meta.total', 2);

    $id = Inquiry::where('name', 'Alpha')->value('id');
    asEditor()->getJson("/api/v1/admin/inquiries/$id")->assertOk()->assertJsonStructure(['data' => ['reference', 'budget_label', 'timeline_label', 'whatsapp_url', 'auto_reply_status']]);
    asEditor()->putJson("/api/v1/admin/inquiries/$id", ['status' => 'contacted', 'admin_notes' => 'Called back'])->assertOk()->assertJsonPath('data.status', 'contacted');
    asEditor()->putJson("/api/v1/admin/inquiries/$id", ['status' => 'archived'])->assertStatus(422);

    $csv = asEditor()->get('/api/v1/admin/inquiries/export')->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8')->streamedContent();
    expect($csv)->toContain('reference,created_at,type,status')->toContain('Alpha')->toContain("'=HYPERLINK")
        ->and(asEditor()->get('/api/v1/admin/inquiries/export')->headers->get('Content-Disposition'))->toContain('inquiries-');

    asEditor()->deleteJson("/api/v1/admin/inquiries/$id")->assertOk();
    expect(Inquiry::count())->toBe(1);
});

it('requires the inquiries permission', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->getJson('/api/v1/admin/inquiries')->assertForbidden();
    $this->actingAs($user)->get('/api/v1/admin/inquiries/export')->assertForbidden();
});

it('sends a test email to the admin in the selected locale and is admin-only', function () {
    $user = admin();
    $this->actingAs($user)->postJson('/api/v1/admin/settings/test-email', ['locale' => 'bn'])->assertOk();
    Mail::assertQueued(InquiryAutoReply::class, fn ($m) => $m->hasTo($user->email) && str_contains($m->envelope()->subject, 'যুক্তরা'));
    asEditor()->postJson('/api/v1/admin/settings/test-email')->assertForbidden();
});

it('throttles the test email', function () {
    $user = admin();
    foreach (range(1, 3) as $i) {
        $this->actingAs($user)->postJson('/api/v1/admin/settings/test-email')->assertOk();
    }
    $this->actingAs($user)->postJson('/api/v1/admin/settings/test-email')->assertStatus(429);
});
