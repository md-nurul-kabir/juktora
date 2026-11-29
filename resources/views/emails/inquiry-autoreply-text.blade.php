{{ $body }}

{{ __('inquiry.email.summary', [], $locale) }}
{{ __('inquiry.email.reference', [], $locale) }}: {{ $inquiry->reference }}
@foreach ($summary as $label => $value)
{{ $label }}: {{ $value }}
@endforeach

{{ $excerpt }}

{{ __('inquiry.email.reach_us', [], $locale) }}
@if ($email){{ $email }}
@endif
@if ($phone){{ $phone }}
@endif
@if ($whatsappUrl){{ $whatsappUrl }}
@endif

{{ __('inquiry.email.signoff', [], $locale) }}
{{ $siteName }}
