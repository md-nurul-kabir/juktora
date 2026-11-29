@extends('emails.layout')

@section('content')
    <p style="margin:0 0 16px;font-size:16px;color:#14181F;">{{ $body }}</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;background:{{ $tint }};border-radius:12px;">
        <tr><td style="padding:16px 20px;">
            <p style="margin:0 0 8px;font-size:12px;font-weight:600;color:{{ $brandText }};{{ $locale === 'bn' ? '' : 'text-transform:uppercase;letter-spacing:.08em;' }}">{{ __('inquiry.email.summary', [], $locale) }}</p>
            <p style="margin:0 0 6px;"><strong>{{ __('inquiry.email.reference', [], $locale) }}:</strong> {{ $inquiry->reference }}</p>
            @foreach ($summary as $label => $value)
                <p style="margin:0 0 6px;"><strong>{{ $label }}:</strong> {{ $value }}</p>
            @endforeach
            <p style="margin:10px 0 0;color:#5B6472;white-space:pre-line;">{{ $excerpt }}</p>
        </td></tr>
    </table>

    <p style="margin:0 0 20px;">{{ __('inquiry.email.reach_us', [], $locale) }}</p>
    @if ($whatsappUrl)
        <a href="{{ $whatsappUrl }}" style="display:inline-block;background:{{ $primary }};color:{{ $onBrand }};text-decoration:none;font-weight:600;padding:12px 20px;border-radius:12px;">{{ __('inquiry.email.whatsapp', [], $locale) }}</a>
    @endif
    <p style="margin:24px 0 0;">{{ __('inquiry.email.signoff', [], $locale) }}<br><strong>{{ $siteName }}</strong></p>
@endsection
