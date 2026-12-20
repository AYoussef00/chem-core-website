@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="section">
  <div class="container-site py-16 text-center">
    <p class="eyebrow">404</p>
    <h1 class="section-title">الصفحة غير موجودة</h1>
    <p class="section-lead mx-auto">الرابط الذي تبحث عنه غير متاح أو تم نقله. يمكنك العودة للرئيسية أو تصفح المنتجات.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="{{ route('home') }}" class="btn-primary">العودة للرئيسية</a>
      <a href="{{ route('products') }}" class="btn-outline">تصفح المنتجات</a>
    </div>
  </div>
</section>
@endsection
