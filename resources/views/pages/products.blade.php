@extends('layouts.app')

@section('title', 'المنتجات الكيميائية للتوريد')
@section('meta_description', 'تصفح منتجات كيم كور: هيدروكسيد الصوديوم، حمض الكبريتيك، هيبوكلوريت الصوديوم، كبريتات الألومنيوم والمذيبات. توريد تجاري للمصانع والمشاريع.')
@section('meta_keywords', 'منتجات كيميائية, توريد هيدروكسيد الصوديوم, حمض الكبريتيك للبيع, كيماويات صناعية مصر')

@push('schema')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'CollectionPage',
  'name' => 'منتجات كيم كور الكيميائية',
  'description' => 'تشكيلة مواد كيميائية صناعية متاحة للتوريد التجاري',
  'url' => route('products'),
  'isPartOf' => ['@type' => 'WebSite', 'name' => config('cimi.name_ar'), 'url' => config('app.url')],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
<section class="page-hero">
  <div class="container-site">
    <p class="eyebrow text-accent">المنتجات</p>
    <h1 class="max-w-3xl text-4xl font-extrabold md:text-5xl">مواد كيميائية جاهزة للتوريد التجاري</h1>
    <p class="mt-4 max-w-2xl text-white/80">
      نوفر أبرز المواد الكيميائية المطلوبة في السوق الصناعي. حدّد المنتج والكمية، وفريق المبيعات يجهّز لك عرض سعر واضح وسريع.
    </p>
  </div>
</section>

<section class="section">
  <div class="container-site grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @foreach ($products as $product)
      <article class="card" itemscope itemtype="https://schema.org/Product">
        <span class="text-xs font-semibold text-accent">{{ $product['category'] }}</span>
        <h2 class="mt-2 text-xl font-bold text-ink" itemprop="name">{{ $product['name'] }}</h2>
        <p class="mt-3 text-sm leading-relaxed text-muted" itemprop="description">{{ $product['desc'] }}</p>
        <meta itemprop="brand" content="{{ config('cimi.name_ar') }}">
        <div class="mt-5 flex items-center gap-4">
          <a href="{{ route('products.show', $product['slug']) }}" class="inline-flex text-sm font-semibold text-brand hover:text-brand-light">
            تفاصيل المنتج
          </a>
          <a href="{{ route('quote') }}" class="inline-flex text-sm font-semibold text-accent hover:text-brand">
            اطلب عرض سعر
          </a>
        </div>
      </article>
    @endforeach
  </div>
</section>

<section class="section bg-brand text-white">
  <div class="container-site text-center">
    <h2 class="text-3xl font-bold">ما لقيت المنتج اللي بتدور عليه؟</h2>
    <p class="mx-auto mt-4 max-w-xl text-white/80">قول لنا احتياجك وشبكة توريد {{ config('cimi.name_ar') }} تقدر توفّر بدائل ومواصفات حسب طلبك.</p>
    <a href="{{ route('quote') }}" class="btn-primary mt-8">اطلب عرض سعر مخصص</a>
  </div>
</section>
@endsection
