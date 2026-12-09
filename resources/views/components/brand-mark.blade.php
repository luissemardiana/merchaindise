@props([
    'size' => 24,
    'variant' => 'default',
])
@php
    $isDark = $variant === 'dark';
    $badgeFill = $isDark ? '#FFFFFF' : '#141414';
    $letterFill = $isDark ? '#141414' : '#FFFFFF';
@endphp
<svg {{ $attributes->merge([
    'width' => (string) $size,
    'height' => (string) $size,
    'viewBox' => '0 0 64 64',
    'fill' => 'none',
    'aria-hidden' => 'true',
]) }}>
    <rect width="64" height="64" rx="16" fill="{{ $badgeFill }}"/>
    <path d="M12 49V15H20L30.1 27.6L24.7 34.35L20.4 29V49H12Z" fill="{{ $letterFill }}"/>
    <path d="M43.6 33.8L52 23.3V49H43.6V33.8Z" fill="{{ $letterFill }}"/>
    <path d="M44 15H52V18.5L32 43.5L26.6 36.75L44 15Z" fill="#FF671A"/>
</svg>
