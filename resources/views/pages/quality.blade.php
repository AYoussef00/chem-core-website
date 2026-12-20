@extends('layouts.app')

@section('title', 'الجودة والاعتمادات')
@section('meta_description', 'التزام كيم كور بمعايير الجودة والسلامة في توريد المواد الكيميائية: مراجعة المواصفات، شهادات التحليل، ونقل آمن للشحنات.')
@section('meta_keywords', 'جودة توريد كيماويات, شهادات تحليل, سلامة نقل مواد كيميائية')

@section('content')
<section class="page-hero">
  <div class="container-site">
    <p class="eyebrow text-accent">الجودة والاعتمادات</p>
    <h1 class="max-w-3xl text-4xl font-extrabold md:text-5xl">جودة التوريد قبل أي شيء</h1>
    <p class="mt-4 max-w-2xl text-white/80">
      كشركة تجارة وتوريد، نضع رقابة صارمة على المواصفات والمستندات قبل اعتماد أي شحنة. لأن استقرار إنتاج عملائنا يبدأ من جودة المادة المورّدة.
    </p>
  </div>
</section>

<section class="section">
  <div class="container-site grid gap-6 md:grid-cols-2 lg:grid-cols-4">
    @foreach ([
      ['title' => 'مراجعة المواصفات', 'desc' => 'تطابق تركيز ونقاوة المادة مع طلب العميل قبل التوريد.'],
      ['title' => 'شهادات التحليل', 'desc' => 'توفير مستندات فنية وشهادات تحليل مع الشحنات عند الطلب.'],
      ['title' => 'نقل آمن', 'desc' => 'الالتزام باشتراطات السلامة في التخزين والمناولة والنقل.'],
      ['title' => 'تتبع الشحنة', 'desc' => 'متابعة واضحة من تأكيد الطلب حتى الاستلام في موقع العميل.'],
    ] as $item)
      <article class="card text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-brand text-accent font-extrabold">
          Q
        </div>
        <h2 class="text-xl font-bold">{{ $item['title'] }}</h2>
        <p class="mt-2 text-sm text-muted">{{ $item['desc'] }}</p>
      </article>
    @endforeach
  </div>
</section>

<section class="section bg-surface">
  <div class="container-site grid items-center gap-10 lg:grid-cols-2">
    <div>
      <h2 class="section-title">رقابة على سلسلة التوريد بالكامل</h2>
      <p class="mt-4 leading-relaxed text-muted">
        نراجع مصادر التوريد، نتحقق من صلاحية المستندات، وننسّق اللوجستيات بما يضمن وصول المادة بالحالة والمواصفات المتفق عليها مع فريق المشتريات لديكم.
      </p>
      <ul class="mt-6 space-y-3 text-sm text-ink">
        <li class="flex gap-2"><span class="text-accent">●</span> اختيار موردين موثوقين ومعتمدين</li>
        <li class="flex gap-2"><span class="text-accent">●</span> مطابقة الطلب مع شهادات التحليل</li>
        <li class="flex gap-2"><span class="text-accent">●</span> توثيق واضح لكل عملية توريد</li>
      </ul>
    </div>
    <div class="overflow-hidden rounded-3xl border border-line shadow-lg">
      <img
        src="https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1200&q=80"
        alt="فحص جودة المواد الكيميائية قبل التوريد"
        width="1200"
        height="800"
        class="h-full w-full object-cover"
        loading="lazy"
      >
    </div>
  </div>
</section>
@endsection
