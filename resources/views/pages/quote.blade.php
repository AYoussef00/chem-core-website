@extends('layouts.app')

@section('title', 'اطلب عرض سعر')
@section('meta_description', 'اطلب عرض سعر من كيم كور خلال 24 ساعة لتوريد المواد الكيميائية الصناعية بالكميات والمواصفات التي تحتاجها.')
@section('meta_keywords', 'عرض سعر كيماويات, طلب توريد مواد كيميائية, كيم كور عرض سعر')

@section('content')
<section class="page-hero">
  <div class="container-site">
    <p class="eyebrow text-accent">عرض سعر</p>
    <h1 class="max-w-3xl text-4xl font-extrabold md:text-5xl">احصل على عرض سعر توريد خلال 24 ساعة</h1>
    <p class="mt-4 max-w-2xl text-white/80">
      اكتب المنتج والكمية التقريبية. فريق مبيعات {{ config('cimi.name_ar') }} يرد عليك بعرض واضح يشمل السعر ومدة التوريد.
    </p>
  </div>
</section>

<section class="section">
  <div class="container-site max-w-3xl">
    @if (session('success'))
      <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('quote.store') }}" method="POST" class="card space-y-5" novalidate>
      @csrf
      <p class="text-sm text-muted">بياناتك سرية وتُستخدم فقط للرد على طلب التوريد.</p>

      <div class="grid gap-5 md:grid-cols-2">
        <div>
          <label class="form-label" for="name">الاسم</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-input" required autocomplete="name">
          @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
          <label class="form-label" for="company">الشركة</label>
          <input id="company" name="company" type="text" value="{{ old('company') }}" class="form-input" required autocomplete="organization">
          @error('company') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="grid gap-5 md:grid-cols-2">
        <div>
          <label class="form-label" for="email">البريد الإلكتروني</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-input" required autocomplete="email">
          @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
          <label class="form-label" for="phone">رقم الهاتف</label>
          <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="form-input" required autocomplete="tel">
          @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="grid gap-5 md:grid-cols-2">
        <div>
          <label class="form-label" for="product">المنتج المطلوب</label>
          <input id="product" name="product" type="text" value="{{ old('product') }}" class="form-input" required placeholder="مثال: هيدروكسيد الصوديوم">
          @error('product') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
          <label class="form-label" for="quantity">الكمية التقريبية</label>
          <input id="quantity" name="quantity" type="text" value="{{ old('quantity') }}" class="form-input" placeholder="مثال: 5 طن شهريًا">
          @error('quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
      </div>

      <div>
        <label class="form-label" for="message">ملاحظات إضافية</label>
        <textarea id="message" name="message" rows="4" class="form-input" placeholder="المواصفات، التركيز، مواعيد التسليم، أو أي تفاصيل مهمة">{{ old('message') }}</textarea>
        @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
      </div>

      <button type="submit" class="btn-primary w-full md:w-auto">إرسال طلب عرض السعر</button>
    </form>
  </div>
</section>
@endsection
