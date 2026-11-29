<?php

namespace App\Http\Resources;

use App\Support\ContactLinks;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Admin-only (inquiries are never public). */
class InquiryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $label = fn (string $group, ?string $key) => $key ? __("inquiry.$group.$key", [], 'en') : null;

        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'type' => $this->type,
            'locale' => $this->locale,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'service_slug' => $this->service_slug,
            'plan_slug' => $this->plan_slug,
            'budget' => $this->budget,
            'budget_label' => $label('budgets', $this->budget),
            'timeline' => $this->timeline,
            'timeline_label' => $label('timelines', $this->timeline),
            'message' => $this->message,
            'source_page' => $this->source_page,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,
            'auto_reply_status' => $this->auto_reply_status,
            'admin_notified_at' => $this->admin_notified_at?->toIso8601String(),
            'whatsapp_url' => ContactLinks::whatsapp($this->phone, "Hi {$this->name}, thanks for contacting Juktora Technologies (ref {$this->reference})."),
            'ip_address' => $this->ip_address,
            'user_agent' => $this->user_agent,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
