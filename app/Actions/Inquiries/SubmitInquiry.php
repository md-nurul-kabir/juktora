<?php

namespace App\Actions\Inquiries;

use App\Data\InquiryData;
use App\Models\Inquiry;
use Illuminate\Support\Facades\DB;

class SubmitInquiry
{
    public function __construct(private readonly SendInquiryEmails $emails) {}

    public function handle(InquiryData $data): Inquiry
    {
        $inquiry = DB::transaction(function () use ($data) {
            $inquiry = Inquiry::create([
                'type' => $data->isProjectBrief() ? 'project_brief' : 'contact',
                'locale' => $data->locale,
                'name' => $data->name,
                'email' => $data->email,
                'phone' => $data->phone,
                'company' => $data->company,
                'service_slug' => $data->service,
                'plan_slug' => $data->plan,
                'budget' => $data->budget,
                'timeline' => $data->timeline,
                'message' => $data->message,
                'source_page' => $data->source_page,
                'status' => 'new',
                'auto_reply_status' => 'skipped',
                'ip_address' => $data->ip_address,
                'user_agent' => $data->user_agent,
            ]);
            $inquiry->forceFill(['reference' => Inquiry::referenceFor($inquiry->id)])->save();

            return $inquiry;
        });

        $this->emails->handle($inquiry);

        return $inquiry->refresh();
    }
}
