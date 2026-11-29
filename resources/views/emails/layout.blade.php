<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#FAFAF7;font-family:{{ $locale === 'bn' ? "'Noto Sans Bengali'," : '' }}Inter,Segoe UI,Helvetica,Arial,sans-serif;color:#2F3744;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FAFAF7;padding:24px 12px;">
    <tr><td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#FFFFFF;border:1px solid #E7E5DE;border-radius:16px;overflow:hidden;">
            <tr><td style="padding:24px 28px;border-bottom:1px solid #E7E5DE;">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" height="32" style="display:block;height:32px;width:auto;border:0;">
                @else
                    <span style="font-size:20px;font-weight:700;letter-spacing:.02em;color:#14181F;">{{ strtoupper(\App\Support\SiteSettings::get('brand_short') ?: $siteName) }}</span>
                    <span style="font-size:10px;font-weight:600;letter-spacing:.18em;color:{{ $brandText }};padding-left:6px;">TECHNOLOGIES</span>
                @endif
            </td></tr>
            <tr><td style="padding:28px;font-size:15px;line-height:{{ $locale === 'bn' ? '1.8' : '1.65' }};">
                @yield('content')
            </td></tr>
            <tr><td style="padding:20px 28px;background:#F3F2EC;font-size:13px;line-height:1.6;color:#5B6472;">
                {{ $siteName }}
                @if ($email) · <a href="mailto:{{ $email }}" style="color:{{ $brandText }};">{{ $email }}</a>@endif
                @if ($phone) · <a href="{{ $phoneHref }}" style="color:{{ $brandText }};">{{ $phone }}</a>@endif
                @if ($whatsappUrl) · <a href="{{ $whatsappUrl }}" style="color:{{ $brandText }};">WhatsApp</a>@endif
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
