@extends('layouts.app')

@section('title', 'تجارة وتوريد مواد كيميائية صناعية')
@section('meta_description', 'كيم كور Chem Core شريككم في تجارة وتوريد المواد الكيميائية الصناعية للمصانع والمشاريع في مصر والمنطقة. جودة معتمدة، أسعار تنافسية، وتوريد في المواعيد.')
@section('meta_keywords', 'كيم كور, تجارة كيماويات, توريد مواد كيميائية, كيماويات صناعية مصر, عرض سعر كيماويات')

@push('schema')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'WebSite',
  'name' => config('cimi.name_ar') . ' | ' . config('cimi.name_en'),
  'url' => config('app.url'),
  'inLanguage' => 'ar',
  'publisher' => [
    '@type' => 'Organization',
    'name' => config('cimi.name_ar'),
  ],
  'potentialAction' => [
    '@type' => 'SearchAction',
    'target' => route('products') . '?q={search_term_string}',
    'query-input' => 'required name=search_term_string',
  ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'BreadcrumbList',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => route('home')],
  ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => [
    [
      '@type' => 'Question',
      'name' => 'ما هو نشاط شركة كيم كور؟',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'كيم كور شركة متخصصة في تجارة وتوريد المواد الكيميائية الصناعية للمصانع والمشاريع بمواصفات معتمدة وأسعار تنافسية.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'كم يستغرق الرد على طلب عرض السعر؟',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'يرد فريق المبيعات خلال ساعات عمل قليلة وبمتوسط لا يتجاوز 24 ساعة عمل مع توضيح السعر والكمية ومدة التوريد.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'هل تتوفر شهادات التحليل مع الشحنات؟',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'نعم، نراجع شهادات التحليل والمستندات الفنية مع كل توريد لضمان مطابقة المواصفات المطلوبة لخط الإنتاج.',
      ],
    ],
  ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
<section class="hero">
  <div class="container-site relative z-10 py-20">
    <h1 class="reveal reveal-delay-1 max-w-3xl text-4xl font-extrabold leading-tight md:text-5xl lg:text-6xl">
      {{ config('cimi.name_ar') }}
      <span class="mt-2 block text-2xl font-bold text-white/90 md:text-3xl lg:text-4xl">
        توريد كيميائي موثوق يحرّك إنتاجكم بلا توقف
      </span>
    </h1>
    <p class="reveal reveal-delay-2 mt-5 max-w-2xl text-base leading-relaxed text-white/85 md:text-lg">
      نتخصص في تجارة وتوريد المواد الكيميائية الصناعية للمصانع والمشاريع. نوفر لكم المواد الخام بالمواصفات والمعايير المعتمدة، بأسعار تنافسية، ومتابعة كاملة من الطلب حتى التسليم.
    </p>
    <div class="reveal reveal-delay-3 mt-8 flex flex-wrap gap-3">
      <a href="{{ route('quote') }}" class="btn-primary">اطلب عرض سعر الآن</a>
      <a href="{{ route('products') }}" class="btn-secondary">استكشف المنتجات</a>
    </div>

    <div class="reveal reveal-delay-3 mt-14 grid grid-cols-2 gap-6 border-t border-white/15 pt-8 md:grid-cols-4">
      <div class="stat-item">
        <div class="stat-value">+{{ config('cimi.years') }}</div>
        <div class="stat-label">سنة في تجارة الكيماويات</div>
      </div>
      <div class="stat-item">
        <div class="stat-value">+{{ config('cimi.clients') }}</div>
        <div class="stat-label">عميل صناعي موثوق</div>
      </div>
      <div class="stat-item">
        <div class="stat-value">+{{ config('cimi.products') }}</div>
        <div class="stat-label">منتج كيميائي متوفر</div>
      </div>
      <div class="stat-item">
        <div class="stat-value">{{ config('cimi.countries') }}</div>
        <div class="stat-label">أسواق توريد</div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container-site">
    <p class="eyebrow">ليش {{ config('cimi.name_ar') }}؟</p>
    <h2 class="section-title">نقرّب المواد الكيميائية من خطوط إنتاجكم</h2>
    <p class="section-lead">
      نختار لكم مصادر موثوقة، ونتأكد من مطابقة المواصفات، ونلبّي احتياجكم في الوقت المناسب، لضمان استمرارية الإنتاج بكفاءة دون تعطّل.
    </p>

    <div class="mt-10 grid gap-6 md:grid-cols-3">
      <article class="card">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-brand/10 text-brand">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z"/></svg>
        </div>
        <h3 class="mb-2 text-xl font-bold text-ink">مصادر موثوقة</h3>
        <p class="text-sm leading-relaxed text-muted">نتعامل مع موردين موثوقين، ونراجع شهادات التحليل مع كل توريد للتأكد من مطابقة المواصفات.</p>
      </article>
      <article class="card">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-brand/10 text-brand">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12h13M12 7l5 5-5 5M3 19h7"/></svg>
        </div>
        <h3 class="mb-2 text-xl font-bold text-ink">توريد في الوقت المناسب</h3>
        <p class="text-sm leading-relaxed text-muted">نعتمد على سلسلة إمداد مرنة وتخطيط لوجستي يساعد على تقليل المخاطر واستمرارية مخزون مصنعكم.</p>
      </article>
      <article class="card">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-brand/10 text-brand">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21a9 9 0 100-18 9 9 0 000 18zM8 12h8M12 8v8"/></svg>
        </div>
        <h3 class="mb-2 text-xl font-bold text-ink">استشارة قبل الشراء</h3>
        <p class="text-sm leading-relaxed text-muted">فريقنا يساعدكم تختارون المادة والتركيز والكمية المناسبة، ويضمن لكم تلبية احتياج خط الإنتاج.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-site">
    <div class="grid items-center gap-10 lg:grid-cols-2">
      <div>
        <p class="eyebrow">قيمة حقيقية لعميلك</p>
        <h2 class="section-title">مو بس نبيع كيماويات، نسهّل عليك قرار الشراء</h2>
        <p class="mt-4 leading-relaxed text-muted">
          في سوق مليان موردين، {{ config('cimi.name_ar') }} تفرق معك بالوضوح في المواصفات، وسرعة الرد، والأسعار الشفافة، والالتزام بالتوريد في الوقت المحدد.
        </p>
        <ul class="mt-6 space-y-3 text-sm text-ink">
          <li class="flex gap-2"><span class="font-bold text-accent">01</span> عروض أسعار خلال ساعات عمل قليلة</li>
          <li class="flex gap-2"><span class="font-bold text-accent">02</span> كميات مرنة تناسب المصانع الصغيرة والكبيرة</li>
          <li class="flex gap-2"><span class="font-bold text-accent">03</span> متابعة للشحنة وتحديثات لين توصلك</li>
        </ul>
      </div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div class="card bg-brand text-white">
          <div class="text-3xl font-extrabold text-accent">24 ساعة</div>
          <p class="mt-2 text-sm text-white/80">متوسط الرد على طلبات عروض الأسعار</p>
        </div>
        <div class="card">
          <div class="text-3xl font-extrabold text-brand">B2B</div>
          <p class="mt-2 text-sm text-muted">نركّز على خدمة المصانع والتجار</p>
        </div>
        <div class="card sm:col-span-2">
          <h3 class="text-lg font-bold">القطاعات اللي نخدمها</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">معالجة المياه، والمنظفات، والأسمدة، والنسيج، والورق، والدهانات، والصناعات المعدنية، والتعقيم الصناعي، وغير ذلك.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container-site">
    <p class="eyebrow">منتجاتنا</p>
    <h2 class="section-title">مواد كيميائية جاهزة للتوريد</h2>
    <p class="section-lead">نوفر لكم تشكيلة من أكثر المواد طلبًا في السوق الصناعي، بكميات تجارية تناسب احتياجكم.</p>

    <div class="mt-10 grid gap-6 md:grid-cols-3">
      <article class="card overflow-hidden !p-0">
        <div class="h-48 overflow-hidden bg-surface">
          <img
            src="{{ asset('images/products/sodium-hydroxide.jpg') }}"
            alt="هيدروكسيد الصوديوم للتوريد التجاري"
            width="900"
            height="480"
            class="h-full w-full object-cover"
            loading="lazy"
          >
        </div>
        <div class="p-6">
          <span class="text-xs font-semibold text-accent">قلويات صناعية</span>
          <h3 class="mt-2 text-xl font-bold">هيدروكسيد الصوديوم</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">من أكثر المواد طلبًا في المنظفات ومعالجة المياه وصناعة الورق. نوفره بمواصفات تجارية واضحة.</p>
        </div>
      </article>
      <article class="card overflow-hidden !p-0">
        <div class="h-48 overflow-hidden bg-surface">
          <img
            src="{{ asset('images/products/alum.jpg') }}"
            alt="كبريتات الألومنيوم للتوريد التجاري"
            width="900"
            height="480"
            class="h-full w-full object-cover"
            loading="lazy"
          >
        </div>
        <div class="p-6">
          <span class="text-xs font-semibold text-accent">معالجة مياه</span>
          <h3 class="mt-2 text-xl font-bold">كبريتات الألومنيوم</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">مادة أساسية لمحطات معالجة المياه والصرف. وتوريدها المنتظم يساعد على استقرار تشغيلكم.</p>
        </div>
      </article>
      <article class="card overflow-hidden !p-0">
        <div class="h-48 overflow-hidden bg-surface">
          <img
            src="{{ asset('images/products/sulfuric.jpg') }}"
            alt="حمض الكبريتيك للتوريد التجاري"
            width="900"
            height="480"
            class="h-full w-full object-cover"
            loading="lazy"
          >
        </div>
        <div class="p-6">
          <span class="text-xs font-semibold text-accent">أحماض صناعية</span>
          <h3 class="mt-2 text-xl font-bold">حمض الكبريتيك</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">حمض صناعي أساسي للأسمدة ومعالجة المعادن. نوفره مع الالتزام بمتطلبات السلامة والنقل.</p>
        </div>
      </article>
    </div>

    <div class="mt-10 text-center">
      <a href="{{ route('products') }}" class="btn-outline">عرض كل المنتجات</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-site text-center">
    <p class="eyebrow">كيف نشتغل معكم؟</p>
    <h2 class="section-title">من الاستفسار إلى التسليم في ٤ خطوات</h2>
    <div class="mt-10 grid gap-6 text-right md:grid-cols-4">
      @foreach ([
        ['t' => 'اطلب عرض سعر', 'd' => 'أرسل لنا اسم المنتج والكمية المطلوبة عبر النموذج أو واتساب.'],
        ['t' => 'نراجع احتياجكم', 'd' => 'نتأكد من المواصفات ونقترح لكم البدائل الأنسب.'],
        ['t' => 'عرض واضح', 'd' => 'نرسل لكم السعر والكمية ومدة التوريد والشروط بكل وضوح.'],
        ['t' => 'توريد ومتابعة', 'd' => 'نرتب الشحنة ونتابعها معكم لين تستلمونها في موقعكم.'],
      ] as $i => $step)
        <article class="card">
          <div class="mb-3 text-sm font-extrabold text-accent">0{{ $i + 1 }}</div>
          <h3 class="text-lg font-bold">{{ $step['t'] }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step['d'] }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="section bg-brand text-white">
  <div class="container-site text-center">
    <p class="mx-auto max-w-2xl text-white/80">
      فريق مبيعات {{ config('cimi.name_ar') }} جاهز يرد عليكم خلال ساعات العمل بعرض سعر مخصص يناسب حجم طلبكم.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="{{ route('quote') }}" class="btn-primary">اطلب عرض سعر</a>
      <a href="{{ route('contact') }}" class="btn-secondary">تواصل مع المبيعات</a>
    </div>
  </div>
</section>
@endsection
