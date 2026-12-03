@php
    $faviconVersion = filemtime(public_path('favicon.ico')) ?: 1;
@endphp
<link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $faviconVersion }}" sizes="any">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ $faviconVersion }}">
<link rel="icon" type="image/png" href="{{ asset('images/favicon-16.png') }}?v={{ $faviconVersion }}" sizes="16x16">
<link rel="icon" type="image/png" href="{{ asset('images/favicon-32.png') }}?v={{ $faviconVersion }}" sizes="32x32">
<link rel="icon" type="image/png" href="{{ asset('images/profitmasstradepro-favicon.png') }}?v={{ $faviconVersion }}" sizes="512x512">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v={{ $faviconVersion }}">
