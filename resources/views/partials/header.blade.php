@php
  $links = [
    ['route' => 'home', 'label' => 'الرئيسية'],
    ['route' => 'about', 'label' => 'من نحن'],
    ['route' => 'products', 'label' => 'المنتجات'],
    ['route' => 'quality', 'label' => 'الجودة والاعتمادات'],
    ['route' => 'contact', 'label' => 'تواصل معنا'],
  ];
@endphp

<header class="site-header" data-site-header>
  <div class="container-site flex h-16 items-center justify-between gap-4 md:h-20">
    <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('cimi.name_ar') }}. الصفحة الرئيسية">
      <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand text-[10px] font-extrabold leading-tight text-accent">
        CC
      </span>
      <span class="leading-tight">
        <span class="block text-lg font-extrabold text-brand">{{ config('cimi.name_ar') }}</span>
        <span class="block text-xs text-muted">{{ config('cimi.tagline_ar') }}</span>
      </span>
    </a>

    <nav class="hidden items-center gap-6 lg:flex" aria-label="القائمة الرئيسية">
      @foreach ($links as $link)
        <a
          href="{{ route($link['route']) }}"
          class="{{ request()->routeIs($link['route']) ? 'nav-link-active' : 'nav-link' }}"
          @if(request()->routeIs($link['route'])) aria-current="page" @endif
        >
          {{ $link['label'] }}
        </a>
      @endforeach
    </nav>

    <div class="hidden items-center gap-3 lg:flex">
      <a href="{{ route('quote') }}" class="btn-primary !py-2.5 !text-sm">اطلب عرض سعر</a>
    </div>

    <button
      type="button"
      class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line text-brand lg:hidden"
      data-nav-toggle
      aria-expanded="false"
      aria-controls="mobile-menu"
      aria-label="فتح القائمة"
    >
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path d="M4 7h16M4 12h16M4 17h16"/>
      </svg>
    </button>
  </div>

  <div id="mobile-menu" class="hidden border-t border-line bg-white lg:hidden" data-nav-menu>
    <div class="container-site flex flex-col gap-1 py-4">
      @foreach ($links as $link)
        <a
          href="{{ route($link['route']) }}"
          class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs($link['route']) ? 'bg-surface text-brand' : 'text-ink hover:bg-surface' }}"
        >
          {{ $link['label'] }}
        </a>
      @endforeach
      <a href="{{ route('quote') }}" class="btn-primary mt-2">اطلب عرض سعر</a>
    </div>
  </div>
</header>
