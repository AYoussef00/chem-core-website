<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  @php
    $pageTitle = trim($__env->yieldContent('title', 'الرئيسية'));
        $fullTitle = $pageTitle . ' | ' . config('cimi.name_ar') . ' | ' . config('cimi.name_en');
    $description = trim($__env->yieldContent('meta_description', config('cimi.description')));
    $canonical = url()->current();
    $ogImage = trim($__env->yieldContent('og_image', asset('images/og-cover.jpg')));
    $robots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
  @endphp

  <title>{{ $fullTitle }}</title>
  <meta name="description" content="{{ $description }}">
  <meta name="keywords" content="@yield('meta_keywords', config('cimi.keywords'))">
  <meta name="author" content="{{ config('cimi.name_ar') }} {{ config('cimi.name_en') }}">
  <meta name="robots" content="{{ $robots }}">
  <meta name="googlebot" content="{{ $robots }}">
  <meta name="theme-color" content="#0e3d36">
  <meta name="format-detection" content="telephone=yes">
  <link rel="canonical" href="{{ $canonical }}">
  <link rel="alternate" hreflang="ar" href="{{ $canonical }}">
  <link rel="alternate" hreflang="x-default" href="{{ $canonical }}">

  {{-- Open Graph --}}
  <meta property="og:locale" content="ar_EG">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:site_name" content="{{ config('cimi.name_ar') }} | {{ config('cimi.name_en') }}">
  <meta property="og:title" content="{{ $fullTitle }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="{{ config('cimi.name_ar') }} {{ config('cimi.tagline_ar') }}">

  {{-- Twitter --}}
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $fullTitle }}">
  <meta name="twitter:description" content="{{ $description }}">
  <meta name="twitter:image" content="{{ $ogImage }}">

  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&family=Fustat:wght@200..800&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  @stack('head')

  <script type="application/ld+json">
  {!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => config('cimi.name_ar') . ' | ' . config('cimi.name_en'),
    'alternateName' => [config('cimi.name_ar'), config('cimi.name_en'), 'كيم كور', 'Chem Core'],
    'url' => config('app.url'),
    'logo' => asset('images/logo.png'),
    'description' => config('cimi.description'),
    'email' => config('cimi.email_info'),
    'telephone' => config('cimi.phone'),
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => config('cimi.address'),
      'addressLocality' => 'الجيزة',
      'addressCountry' => 'EG',
    ],
    'geo' => [
      '@type' => 'GeoCoordinates',
      'latitude' => config('cimi.geo.lat'),
      'longitude' => config('cimi.geo.lng'),
    ],
    'areaServed' => 'EG',
    'sameAs' => array_values(array_filter(config('cimi.social'), fn ($url) => is_string($url) && str_starts_with($url, 'http'))),
    'contactPoint' => [
      [
        '@type' => 'ContactPoint',
        'telephone' => config('cimi.phone'),
        'contactType' => 'sales',
        'availableLanguage' => ['Arabic', 'English'],
      ],
    ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
  </script>

  <script type="application/ld+json">
  {!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WholesaleStore',
    'name' => config('cimi.name_ar') . ' | ' . config('cimi.name_en'),
    'image' => asset('images/og-cover.jpg'),
    'url' => config('app.url'),
    'telephone' => config('cimi.phone'),
    'email' => config('cimi.email_info'),
    'priceRange' => '$$',
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => config('cimi.address'),
      'addressLocality' => 'الجيزة',
      'addressCountry' => 'EG',
    ],
    'geo' => [
      '@type' => 'GeoCoordinates',
      'latitude' => config('cimi.geo.lat'),
      'longitude' => config('cimi.geo.lng'),
    ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>

  @stack('schema')
</head>
<body>
  <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:right-4 focus:z-50 focus:rounded-md focus:bg-brand focus:px-4 focus:py-2 focus:text-white">تخطي إلى المحتوى الرئيسي</a>
  @include('partials.header')

  <main id="main-content">
    @yield('content')
  </main>

  @include('partials.footer')

  <a
    class="whatsapp-float"
    href="https://wa.me/{{ config('cimi.whatsapp') }}?text={{ urlencode('مرحباً، أرغب في الاستفسار عن منتجات كيم كور') }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="تواصل معنا عبر واتساب"
    title="واتساب كيم كور"
  >
    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .2 5.3.2 11.86c0 2.09.55 4.13 1.6 5.93L0 24l6.4-1.67a11.8 11.8 0 0 0 5.66 1.44h.01c6.55 0 11.86-5.3 11.86-11.86 0-3.17-1.23-6.15-3.41-8.43ZM12.07 21.5h-.01a9.64 9.64 0 0 1-4.91-1.35l-.35-.21-3.8 1 1.01-3.7-.23-.38a9.64 9.64 0 0 1-1.48-5.15c0-5.33 4.34-9.67 9.68-9.67 2.59 0 5.02 1.01 6.85 2.84a9.6 9.6 0 0 1 2.83 6.84c0 5.33-4.34 9.68-9.69 9.68Zm5.3-7.24c-.29-.15-1.72-.85-1.99-.94-.27-.1-.46-.15-.66.14-.2.29-.76.94-.93 1.13-.17.2-.34.22-.63.07-.29-.14-1.22-.45-2.33-1.44-.86-.77-1.44-1.72-1.61-2.01-.17-.29-.02-.45.13-.6.13-.13.29-.34.43-.51.15-.17.2-.29.29-.49.1-.2.05-.37-.02-.52-.07-.14-.66-1.59-.9-2.18-.24-.57-.48-.49-.66-.5h-.56c-.2 0-.51.07-.78.37-.27.29-1.02 1-1.02 2.43s1.05 2.82 1.19 3.01c.15.2 2.06 3.15 5 4.42.7.3 1.24.48 1.67.61.7.22 1.34.19 1.84.12.56-.09 1.72-.7 1.97-1.38.24-.68.24-1.26.17-1.38-.07-.12-.26-.2-.55-.34Z"/>
    </svg>
  </a>
</body>
</html>
