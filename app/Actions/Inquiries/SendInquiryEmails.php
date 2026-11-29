<?php

namespace App\Actions\Inquiries;

use App\Mail\InquiryAutoReply;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Email failures are logged and recorded but never break the submission. */
class SendInquiryEmails
{
    public function handle(Inquiry $inquiry): void
    {
        $status = 'skipped';
        if (SiteSettings::get('autoreply_enabled')) {
            try {
                Mail::to($inquiry->email, $inquiry->name)->locale($inquiry->locale)->send(new InquiryAutoReply($inquiry));
                $status = 'sent';
            } catch (Throwable $e) {
                Log::warning('Inquiry auto-reply failed', ['inquiry' => $inquiry->reference, 'error' => $e->getMessage()]);
                $status = 'failed';
            }
        }

        $notifiedAt = null;
        $to = SiteSettings::get('notification_email');
        if (SiteSettings::get('admin_notify_enabled') && $to) {
            try {
                Mail::to($to)->locale('en')->send(new InquiryReceived($inquiry));
                $notifiedAt = now();
            } catch (Throwable $e) {
                Log::warning('Inquiry admin notification failed', ['inquiry' => $inquiry->reference, 'error' => $e->getMessage()]);
            }
        }

        $inquiry->forceFill(['auto_reply_status' => $status, 'admin_notified_at' => $notifiedAt])->save();
    }
}
