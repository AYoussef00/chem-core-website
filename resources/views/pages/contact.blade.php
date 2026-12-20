@extends('layouts.app')

@section('title', 'تواصل معنا')
@section('meta_description', 'تواصل مع فريق مبيعات كيم كور للاستفسارات وعروض الأسعار وتوريد المواد الكيميائية الصناعية في مصر.')
@section('meta_keywords', 'تواصل كيم كور, مبيعات كيماويات, واتساب توريد كيماويات')

@push('schema')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'ContactPage',
  'name' => 'تواصل مع كيم كور',
  'url' => route('contact'),
  'mainEntity' => [
    '@type' => 'Organization',
    'name' => config('cimi.name_ar'),
    'telephone' => config('cimi.phone'),
    'email' => config('cimi.email_info'),
    'address' => config('cimi.address'),
  ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
<section class="page-hero">
  <div class="container-site">
    <p class="eyebrow text-accent">تواصل معنا</p>
    <h1 class="max-w-3xl text-4xl font-extrabold md:text-5xl">خلّينا نساعدك في توريد احتياجك</h1>
    <p class="mt-4 max-w-2xl text-white/80">
      فريق {{ config('cimi.name_ar') }} جاهز لاستفسارات المبيعات، عروض الأسعار، والعقود الدورية للتوريد.
    </p>
  </div>
</section>

<section class="section">
  <div class="container-site grid gap-8 lg:grid-cols-3">
    <article class="card">
      <h2 class="mb-2 text-lg font-bold">العنوان</h2>
      <p class="text-sm leading-relaxed text-muted">{{ config('cimi.address') }}</p>
    </article>
    <article class="card">
      <h2 class="mb-2 text-lg font-bold">الهاتف والواتساب</h2>
      <p class="text-sm text-muted">
        <a class="hover:text-brand" href="tel:{{ preg_replace('/\s+/', '', config('cimi.phone')) }}">{{ config('cimi.phone') }}</a><br>
        <a class="hover:text-brand" href="https://wa.me/{{ config('cimi.whatsapp') }}" target="_blank" rel="noopener">تواصل عبر واتساب المبيعات</a>
      </p>
    </article>
    <article class="card">
      <h2 class="mb-2 text-lg font-bold">البريد الإلكتروني</h2>
      <p class="text-sm text-muted">
        <a class="hover:text-brand" href="mailto:{{ config('cimi.email_info') }}">{{ config('cimi.email_info') }}</a><br>
        <a class="hover:text-brand" href="mailto:{{ config('cimi.email_sales') }}">{{ config('cimi.email_sales') }}</a>
      </p>
    </article>
  </div>

  <div class="container-site mt-10 text-center">
    <a href="{{ route('quote') }}" class="btn-primary">اطلب عرض سعر الآن</a>
  </div>
</section>
@endsection
