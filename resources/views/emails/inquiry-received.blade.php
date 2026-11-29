@extends('emails.layout')

@section('content')
    <p style="margin:0 0 4px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:{{ $brandText }};">{{ $inquiry->type === 'project_brief' ? 'New project brief' : 'New contact message' }}</p>
    <h1 style="margin:0 0 20px;font-size:22px;line-height:1.3;color:#14181F;">{{ $inquiry->reference }} — {{ $inquiry->name }}</h1>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
        @foreach (array_filter([
            'Name' => $inquiry->name,
            'Email' => $inquiry->email,
            'Phone / WhatsApp' => $inquiry->phone,
            'Company' => $inquiry->company,
            ...$summary,
            'Language' => $visitorLocale,
            'Source page' => $inquiry->source_page,
            'Received' => optional($inquiry->created_at)->toDayDateTimeString(),
        ]) as $label => $value)
            <tr>
                <td style="padding:8px 12px 8px 0;border-bottom:1px solid #E7E5DE;color:#5B6472;width:38%;vertical-align:top;">{{ $label }}</td>
                <td style="padding:8px 0;border-bottom:1px solid #E7E5DE;color:#14181F;">{{ $value }}</td>
            </tr>
        @endforeach
    </table>

    <p style="margin:20px 0 6px;font-weight:600;color:#14181F;">Message</p>
    <p style="margin:0 0 24px;white-space:pre-line;">{{ $inquiry->message }}</p>

    <a href="{{ $replyUrl }}" style="display:inline-block;background:{{ $primary }};color:{{ $onBrand }};text-decoration:none;font-weight:600;padding:12px 18px;border-radius:12px;margin:0 8px 8px 0;">Reply by email</a>
    @if ($visitorWhatsapp)
        <a href="{{ $visitorWhatsapp }}" style="display:inline-block;background:#FFFFFF;color:#14181F;border:1px solid #E7E5DE;text-decoration:none;font-weight:600;padding:11px 18px;border-radius:12px;margin:0 8px 8px 0;">Open WhatsApp</a>
    @endif
    <a href="{{ $adminUrl }}" style="display:inline-block;background:#FFFFFF;color:#14181F;border:1px solid #E7E5DE;text-decoration:none;font-weight:600;padding:11px 18px;border-radius:12px;margin:0 0 8px;">Open in admin</a>
@endsection
