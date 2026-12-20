@extends('layouts.app')

@section('title', 'توريد ' . $product['name'])
@section('meta_description', 'توريد ' . $product['name'] . ' من كيم كور بأعلى المواصفات التجارية للمصانع والمشاريع. ' . $product['desc'])
@section('meta_keywords', $product['name'] . ', توريد ' . $product['name'] . ', ' . $product['category'] . ', كيم كور')
@section('og_type', 'product')
@section('og_image', asset($product['image']))

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'description' => $product['desc'],
    'category' => $product['category'],
    'image' => asset($product['image']),
    'brand' => [
        '@type' => 'Brand',
        'name' => config('cimi.name_ar'),
    ],
    'offers' => [
        '@type' => 'Offer',
        'availability' => 'https://schema.org/InStock',
        'priceCurrency' => 'EGP',
        'url' => route('quote'),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'المنتجات', 'item' => route('products')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'], 'item' => route('products.show', $product['slug'])],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
<section class="page-hero">
  <div class="container-site">
    <nav aria-label="مسار الصفحة" class="mb-4 text-xs text-white/70">
      <a href="{{ route('home') }}" class="hover:text-white">الرئيسية</a>
      <span class="mx-2">/</span>
      <a href="{{ route('products') }}" class="hover:text-white">المنتجات</a>
      <span class="mx-2">/</span>
      <span class="text-accent">{{ $product['name'] }}</span>
    </nav>
    <p class="eyebrow text-accent">{{ $product['category'] }}</p>
    <h1 class="max-w-3xl text-4xl font-extrabold md:text-5xl">{{ $product['name'] }}</h1>
    <p class="mt-4 max-w-2xl text-white/80">{{ $product['desc'] }}</p>
  </div>
</section>

<section class="section">
  <div class="container-site grid items-start gap-10 lg:grid-cols-2">
    <div class="overflow-hidden rounded-3xl border border-line shadow-lg">
      <img
        src="{{ asset($product['image']) }}"
        alt="{{ $product['name'] }} للتوريد التجاري من كيم كور"
        width="900"
        height="600"
        class="h-full w-full object-cover"
      >
    </div>
    <div>
      <h2 class="section-title">الاستخدامات الصناعية</h2>
      <p class="mt-4 leading-relaxed text-muted">{{ $product['uses'] }}</p>

      <div class="mt-8 rounded-2xl border border-line bg-surface p-6">
        <h3 class="text-lg font-bold text-ink">اطلب عرض سعر لتوريد {{ $product['name'] }}</h3>
        <p class="mt-2 text-sm text-muted">نوفر الكميات التجارية مع مراجعة شهادات التحليل ومواعيد توريد واضحة.</p>
        <div class="mt-5 flex flex-wrap gap-3">
          <a href="{{ route('quote') }}" class="btn-primary">اطلب عرض سعر الآن</a>
          <a href="https://wa.me/{{ config('cimi.whatsapp') }}?text={{ urlencode('مرحباً، أرغب في عرض سعر لمنتج ' . $product['name']) }}" target="_blank" rel="noopener noreferrer" class="btn-outline">استفسار عبر واتساب</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container-site">
    <h2 class="section-title">منتجات أخرى متوفرة للتوريد</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
      @foreach ($related as $item)
        <article class="card">
          <span class="text-xs font-semibold text-accent">{{ $item['category'] }}</span>
          <h3 class="mt-2 text-xl font-bold text-ink">{{ $item['name'] }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item['desc'] }}</p>
          <a href="{{ route('products.show', $item['slug']) }}" class="mt-4 inline-flex text-sm font-semibold text-brand hover:text-brand-light">تفاصيل المنتج</a>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endsection
