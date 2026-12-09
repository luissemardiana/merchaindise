@php
    $svgVer = file_exists(public_path('favicon.svg')) ? filemtime(public_path('favicon.svg')) : '1';
    $pngVer = file_exists(public_path('assets/brand/mbauniform-mark-32.png')) ? filemtime(public_path('assets/brand/mbauniform-mark-32.png')) : '1';
    $icoVer = file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '1';
    $touchVer = file_exists(public_path('apple-touch-icon.png')) ? filemtime(public_path('apple-touch-icon.png')) : '1';
@endphp
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ $svgVer }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/brand/mbauniform-mark-32.png') }}?v={{ $pngVer }}">
<link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $icoVer }}" sizes="any">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ $touchVer }}">
<meta name="theme-color" content="#141414">
