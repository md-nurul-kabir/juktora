<?php

namespace App\Mail;

use App\Support\SiteSettings;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

/** Thank-you email to the visitor, in the visitor's language. */
class InquiryAutoReply extends InquiryMail
{
    public function envelope(): Envelope
    {
        $locale = $this->inquiry->locale ?: 'en';
        $notify = SiteSettings::get('notification_email');

        return new Envelope(
            from: new Address(config('mail.from.address'), $this->fromName()),
            replyTo: $notify ? [new Address($notify, $this->fromName())] : [],
            subject: $this->fill((string) SiteSettings::get('autoreply_subject', $locale)),
        );
    }

    public function content(): Content
    {
        $locale = $this->inquiry->locale ?: 'en';

        return new Content(
            view: 'emails.inquiry-autoreply',
            text: 'emails.inquiry-autoreply-text',
            with: [
                ...$this->brand($locale),
                'locale' => $locale,
                'body' => $this->fill((string) SiteSettings::get('autoreply_body', $locale)),
                'summary' => $this->summary($locale),
                'excerpt' => Str::limit($this->inquiry->message, 400),
            ],
        );
    }

    private function fill(string $template): string
    {
        return strtr($template, ['{name}' => $this->inquiry->name, '{reference}' => (string) $this->inquiry->reference]);
    }
}
