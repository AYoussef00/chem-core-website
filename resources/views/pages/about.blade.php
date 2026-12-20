@extends('layouts.app')

@section('title', 'من نحن')
@section('meta_description', 'تعرف على كيم كور Chem Core شركة تجارة وتوريد مواد كيميائية صناعية تركز على الموثوقية، جودة المواصفات، وخدمة العملاء الصناعيين في مصر.')
@section('meta_keywords', 'من نحن كيم كور, شركة تجارة كيماويات, توريد كيماويات مصر')

@section('content')
<section class="page-hero">
  <div class="container-site">
    <p class="eyebrow text-accent">من نحن</p>
    <h1 class="max-w-3xl text-4xl font-extrabold md:text-5xl">قصة {{ config('cimi.name_ar') }}</h1>
    <p class="mt-4 max-w-2xl text-white/80">
      شركة تجارية متخصصة في توريد المواد الكيميائية الصناعية، بخبرة تمتد لأكثر من {{ config('cimi.years') }} عامًا في خدمة المصانع والمشاريع داخل مصر والأسواق المجاورة.
    </p>
  </div>
</section>

<section class="section">
  <div class="container-site grid items-center gap-10 lg:grid-cols-2">
    <div>
      <h2 class="section-title">نتخصص في التجارة. ونتميّز في التوريد</h2>
      <p class="mt-4 leading-relaxed text-muted">
        {{ config('cimi.name_ar') }} ليست مصنعًا؛ نحن شريك توريد وتجارة. نختار أفضل المصادر، ندقق في المواصفات، ونبني علاقات طويلة الأمد مع عملائنا الصناعيين على أساس الالتزام والوضوح.
      </p>
      <p class="mt-4 leading-relaxed text-muted">
        هدفنا بسيط: نوصل لكم المادة المناسبة في الوقت المناسب، بسعر عادل، وبمتابعة تجارية وفنية تريح فريق المشتريات لديكم.
      </p>
    </div>
    <div class="overflow-hidden rounded-3xl border border-line shadow-lg">
      <img
        src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80"
        alt="فريق كيم كور لتوريد المواد الكيميائية"
        width="1200"
        height="800"
        class="h-full w-full object-cover"
        loading="lazy"
      >
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container-site">
    <h2 class="section-title">المبادئ اللي بنشتغل بيها</h2>
    <div class="mt-10 grid gap-6 md:grid-cols-3">
      <article class="card">
        <h3 class="mb-2 text-xl font-bold">السلامة أولًا</h3>
        <p class="text-sm leading-relaxed text-muted">نلتزم بمعايير السلامة في التخزين والنقل والمناولة لحماية العاملين والبيئة في كل عملية توريد.</p>
      </article>
      <article class="card">
        <h3 class="mb-2 text-xl font-bold">مواصفات بلا تنازلات</h3>
        <p class="text-sm leading-relaxed text-muted">كل شحنة نراجع لها المستندات الفنية وشهادات التحليل قبل اعتماد التوريد للعميل.</p>
      </article>
      <article class="card">
        <h3 class="mb-2 text-xl font-bold">قرب من المشتريات</h3>
        <p class="text-sm leading-relaxed text-muted">فريق مبيعات ودعم فني قريب من احتياجات عملائنا، بحلول مرنة للكميات والعقود الدورية.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-site text-center">
    <h2 class="section-title">هل تبحث عن مورد كيماويات يمكن الاعتماد عليه؟</h2>
    <p class="section-lead mx-auto">تصفح منتجاتنا أو اطلب عرض سعر مباشر من فريق المبيعات.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="{{ route('products') }}" class="btn-primary">تصفح المنتجات</a>
      <a href="{{ route('quote') }}" class="btn-outline">اطلب عرض سعر</a>
    </div>
  </div>
</section>
@endsection
