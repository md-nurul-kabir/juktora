<?php

namespace App\Mail;

use App\Support\ContactLinks;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Admin notification (always English). */
class InquiryReceived extends InquiryMail
{
    public function envelope(): Envelope
    {
        $type = $this->inquiry->type === 'project_brief' ? 'Project brief' : 'Contact message';

        return new Envelope(
            from: new Address(config('mail.from.address'), $this->fromName()),
            replyTo: [new Address($this->inquiry->email, $this->inquiry->name)],
            subject: "New {$type} {$this->inquiry->reference} from {$this->inquiry->name}",
        );
    }

    public function content(): Content
    {
        $i = $this->inquiry;

        return new Content(
            view: 'emails.inquiry-received',
            text: 'emails.inquiry-received-text',
            with: [
                ...$this->brand('en'),
                'locale' => 'en',
                'summary' => $this->summary('en'),
                'visitorLocale' => config("site.locales.{$i->locale}", $i->locale),
                'replyUrl' => 'mailto:'.$i->email.'?subject='.rawurlencode("Re: your inquiry {$i->reference}"),
                'visitorWhatsapp' => ContactLinks::whatsapp($i->phone, "Hi {$i->name}, thanks for contacting Juktora Technologies (ref {$i->reference})."),
                'adminUrl' => rtrim(config('app.url'), '/').'/admin/inquiries/'.$i->id,
            ],
        );
    }
}
