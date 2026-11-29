<!DOCTYPE html>
<html lang="{{ $lang ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meta['title'] ?? config('app.name') }}</title>
    <meta name="description" content="{{ $meta['description'] ?? '' }}">
    <meta name="robots" content="{{ $meta['robots'] ?? 'index,follow' }}">
    <meta name="theme-color" content="{{ $themeColor ?? '#0D9488' }}">
    @if (! empty($canonical) && ($meta['indexable'] ?? false))
        <link rel="canonical" href="{{ $canonical }}">
    @endif
    @foreach ($alternates ?? [] as $hreflang => $href)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach
    <meta property="og:site_name" content="{{ $siteName ?? config('app.name') }}">
    <meta property="og:type" content="{{ $meta['type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $meta['title'] ?? '' }}">
    <meta property="og:description" content="{{ $meta['description'] ?? '' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:locale" content="{{ $ogLocale ?? 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ ($ogLocale ?? 'en_US') === 'bn_BD' ? 'en_US' : 'bn_BD' }}">
    @if (! empty($meta['image']))
        <meta property="og:image" content="{{ $meta['image'] }}">
        <meta name="twitter:image" content="{{ $meta['image'] }}">
    @endif
    <meta name="twitter:card" content="{{ ! empty($meta['image']) ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $meta['title'] ?? '' }}">
    <meta name="twitter:description" content="{{ $meta['description'] ?? '' }}">
    @if (! empty($favicon))
        <link rel="icon" href="{{ $favicon }}">
    @else
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap">
    @if (($lang ?? 'en') === 'bn')
        <link rel="stylesheet" id="font-bn" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@600;700&family=Noto+Sans+Bengali:wght@400;500;600&display=swap">
    @endif
    <style>:root{ {!! $themeCss ?? '' !!} }</style>
    @if (! empty($meta['json_ld']))
        <script type="application/ld+json">{!! json_encode($meta['json_ld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div id="app"></div>
</body>
</html>
