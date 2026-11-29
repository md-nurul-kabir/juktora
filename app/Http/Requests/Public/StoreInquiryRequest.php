<?php

namespace App\Http\Requests\Public;

use App\Data\InquiryData;
use App\Models\PricingPlan;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $services = Service::query()->active()->pluck('slug')->push('other')->all();
        $plans = PricingPlan::query()->active()->pluck('slug')->all();

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'service' => ['nullable', 'string', Rule::in($services)],
            'plan' => ['nullable', 'string', Rule::in($plans)],
            'budget' => ['nullable', Rule::in(config('site.inquiry.budgets'))],
            'timeline' => ['nullable', Rule::in(config('site.inquiry.timelines'))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'source_page' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'], // honeypot
        ];
    }

    public function attributes(): array
    {
        return collect(['name', 'email', 'phone', 'company', 'service', 'plan', 'budget', 'timeline', 'message'])
            ->mapWithKeys(fn ($field) => [$field => __("inquiry.fields.$field")])->all();
    }

    public function isSpam(): bool
    {
        return trim((string) $this->input('website', '')) !== '';
    }

    public function toData(): InquiryData
    {
        $clean = fn (string $key) => ($v = trim((string) $this->input($key, ''))) === '' ? null : $v;

        return new InquiryData(
            name: trim((string) $this->input('name')),
            email: trim((string) $this->input('email')),
            phone: $clean('phone'),
            company: $clean('company'),
            service: $clean('service'),
            plan: $clean('plan'),
            budget: $clean('budget'),
            timeline: $clean('timeline'),
            message: trim((string) $this->input('message')),
            source_page: $clean('source_page'),
            locale: app()->getLocale(),
            ip_address: $this->ip(),
            user_agent: mb_substr((string) $this->userAgent(), 0, 1000),
        );
    }
}
