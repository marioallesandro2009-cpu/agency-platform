@php
    $siteName = $settings['general']['website_name'] ?? 'Website';
    $fullTitle = $seoTitle ? "{$seoTitle} | {$siteName}" : $siteName;
    $metaDescription = \App\Support\BrandEntity::metaDescription($seoDescription ?: ($settings['general']['description'] ?? ''), $siteName);
    $canonicalUrl = url()->current();

    $ogImage = $seoImage ?: ($settings['general']['og_image'] ?? null);
    if ($ogImage && !preg_match('/^https?:\/\//', $ogImage)) {
        $ogImage = url($ogImage);
    }

    $organizationJsonLd = \App\Support\BrandEntity::organization($settings);
    $websiteJsonLd = \App\Support\BrandEntity::website($settings);
    $siteVerification = $settings['integrations']['google_site_verification'] ?? null;
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

<meta name="application-name" content="{{ $siteName }}">
@if ($siteVerification)
    <meta name="google-site-verification" content="{{ $siteVerification }}">
@endif

<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
@if ($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}">
@endif

<script type="application/ld+json" nonce="{{ app('csp-nonce') }}">{!! \App\Support\BrandEntity::json($organizationJsonLd) !!}</script>
<script type="application/ld+json" nonce="{{ app('csp-nonce') }}">{!! \App\Support\BrandEntity::json($websiteJsonLd) !!}</script>

@foreach ($seoJsonLd as $block)
    <script type="application/ld+json" nonce="{{ app('csp-nonce') }}">{!! \App\Support\BrandEntity::json($block) !!}</script>
@endforeach
