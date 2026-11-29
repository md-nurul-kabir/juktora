<?php

namespace App\Mail;

use App\Models\Inquiry;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Support\ContactLinks;
use App\Support\SiteSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

/** Shared branding/summary data for inquiry emails (colour computed at send time). */
abstract class InquiryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    protected function brand(string $locale): array
    {
        $theme = SiteSettings::theme();
        $logo = SiteSettings::publicValues($locale)['site_logo'] ?? null;

        return [
            'primary' => $theme['primary'],
            'onBrand' => $theme['on_brand'],
            'brandText' => $theme['brand_text'],
            'tint' => $theme['scale'][50],
            'siteName' => SiteSettings::get('site_name'),
            'logo' => $logo && preg_match('#^https?://#', $logo) && ! str_ends_with(strtolower($logo), '.svg') ? $logo : null,
            'email' => SiteSettings::get('email'),
            'phone' => SiteSettings::get('phone'),
            'phoneHref' => ContactLinks::phoneHref(SiteSettings::get('phone')),
            'whatsappUrl' => ContactLinks::whatsapp(SiteSettings::get('whatsapp')),
            'whatsapp' => SiteSettings::get('whatsapp'),
        ];
    }

    /** Human-readable summary rows in the given locale. */
    protected function summary(string $locale): array
    {
        $i = $this->inquiry;
        $service = $i->service_slug === 'other'
            ? __('inquiry.something_else', [], $locale)
            : ($i->service_slug ? (Service::where('slug', $i->service_slug)->first()?->getTranslation('title', $locale) ?? $i->service_slug) : null);
        $plan = $i->plan_slug ? (PricingPlan::where('slug', $i->plan_slug)->first()?->getTranslation('name', $locale) ?? $i->plan_slug) : null;

        $label = fn (string $field) => Str::ucfirst(__("inquiry.fields.$field", [], $locale));

        return array_filter([
            $label('service') => $service,
            $label('plan') => $plan,
            $label('budget') => $i->budget ? __("inquiry.budgets.{$i->budget}", [], $locale) : null,
            $label('timeline') => $i->timeline ? __("inquiry.timelines.{$i->timeline}", [], $locale) : null,
        ]);
    }

    protected function fromName(): string
    {
        return SiteSettings::get('mail_from_name') ?: SiteSettings::get('site_name') ?: config('mail.from.name');
    }
}
