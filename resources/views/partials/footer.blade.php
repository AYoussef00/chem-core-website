<footer class="relative overflow-hidden bg-brand-dark text-white" role="contentinfo">
  <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"
     style="background: radial-gradient(circle at 10% 0%, rgba(196,163,90,.22), transparent 40%), radial-gradient(circle at 90% 100%, rgba(22,87,77,.45), transparent 45%);"></div>

  <div class="container-site relative border-b border-white/10 py-12">
    <div class="grid items-center gap-6 rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm md:grid-cols-[1.4fr_auto] md:p-8">
      <div>
        <p class="max-w-xl text-sm leading-relaxed text-white/75 md:text-base">
          احصل على عرض سعر سريع من فريق {{ config('cimi.name_ar') }}. توريد موثوق، مواصفات واضحة، ومتابعة حتى التسليم.
        </p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('quote') }}" class="btn-primary">اطلب عرض سعر الآن</a>
        <a href="https://wa.me/{{ config('cimi.whatsapp') }}" target="_blank" rel="noopener" class="btn-secondary">واتساب مباشر</a>
      </div>
    </div>
  </div>

  <div class="container-site relative grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-12">
    <div class="lg:col-span-4">
      <div class="mb-5 flex items-center gap-3">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent text-sm font-extrabold text-brand-dark">CC</span>
        <div>
          <div class="text-xl font-extrabold">{{ config('cimi.name_ar') }}</div>
          <div class="text-xs tracking-wide text-white/55">{{ config('cimi.name_en') }} | {{ config('cimi.tagline_en') }}</div>
        </div>
      </div>
      <p class="max-w-sm text-sm leading-8 text-white/70">
        شريككم التجاري في توريد المواد الكيميائية الصناعية. نوفّر المواد المناسبة لمصانعكم ومشاريعكم بجودة معتمدة، أسعار تنافسية، وسلسلة إمداد مستقرة.
      </p>
      <div class="mt-6 flex gap-3">
        <a href="{{ config('cimi.social.facebook') }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-accent hover:text-accent" aria-label="فيسبوك">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg>
        </a>
        <a href="{{ config('cimi.social.instagram') }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-accent hover:text-accent" aria-label="انستغرام">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm10 2H7a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3zm-5 3.5A4.5 4.5 0 1112 16.5 4.5 4.5 0 0112 7.5zm0 2A2.5 2.5 0 1014.5 12 2.5 2.5 0 0012 9.5zM17.5 6.2a1 1 0 11-1 1 1 1 0 011-1z"/></svg>
        </a>
        <a href="{{ config('cimi.social.linkedin') }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-accent hover:text-accent" aria-label="لينكدإن">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 8.5H3.7V20h2.8V8.5zM5.1 4a1.6 1.6 0 100 3.2A1.6 1.6 0 005.1 4zM20.3 20h-2.8v-5.6c0-1.5-.5-2.5-1.8-2.5-1 0-1.5.7-1.8 1.3-.1.2-.1.6-.1.9V20H11V8.5h2.7v1.6c.4-.6 1.1-1.8 2.9-1.8 2.1 0 3.7 1.4 3.7 4.4V20z"/></svg>
        </a>
      </div>
    </div>

    <div class="lg:col-span-2">
      <h3 class="mb-4 text-sm font-bold tracking-wide text-accent">روابط سريعة</h3>
      <ul class="space-y-3">
        <li><a class="footer-link" href="{{ route('about') }}">من نحن</a></li>
        <li><a class="footer-link" href="{{ route('products') }}">المنتجات</a></li>
        <li><a class="footer-link" href="{{ route('quality') }}">الجودة والاعتمادات</a></li>
        <li><a class="footer-link" href="{{ route('quote') }}">اطلب عرض سعر</a></li>
        <li><a class="footer-link" href="{{ route('contact') }}">تواصل معنا</a></li>
      </ul>
    </div>

    <div class="lg:col-span-3">
      <h3 class="mb-4 text-sm font-bold tracking-wide text-accent">أبرز المنتجات</h3>
      <ul class="space-y-3">
        <li><a class="footer-link" href="{{ route('products') }}">هيدروكسيد الصوديوم</a></li>
        <li><a class="footer-link" href="{{ route('products') }}">حمض الكبريتيك</a></li>
        <li><a class="footer-link" href="{{ route('products') }}">هيبوكلوريت الصوديوم</a></li>
        <li><a class="footer-link" href="{{ route('products') }}">كبريتات الألومنيوم</a></li>
        <li><a class="footer-link" href="{{ route('products') }}">مذيبات صناعية</a></li>
      </ul>
    </div>

    <div class="lg:col-span-3">
      <ul class="space-y-5 text-sm text-white/80">
        <li class="flex items-center gap-3">
          <span class="footer-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15.5 15.5 0 006.6 6.6l2.2-2.2a1 1 0 011.1-.2 11.4 11.4 0 003.6.6 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.4a1 1 0 011 1 11.4 11.4 0 00.6 3.6 1 1 0 01-.2 1.1l-2.2 2.1z"/></svg>
          </span>
          <a class="hover:text-accent" href="tel:{{ preg_replace('/\s+/', '', config('cimi.phone')) }}">{{ config('cimi.phone') }}</a>
        </li>
        <li class="flex items-center gap-3">
          <span class="footer-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11.8 11.8 0 0012 0C5.4 0 0 5.4 0 12a11.9 11.9 0 001.6 6L0 24l6.2-1.6A12 12 0 0012 24c6.6 0 12-5.4 12-12a11.8 11.8 0 00-3.5-8.5zM12 22a9.9 9.9 0 01-5-.1l-.4-.2-3.7 1 .9-3.6-.2-.4A9.9 9.9 0 1122 12 9.9 9.9 0 0112 22zm5.4-7.4c-.3-.1-1.7-.8-2-1s-.4-.1-.6.1-.7.9-.9 1.1-.3.2-.6.1a8 8 0 01-2.4-1.5 8.8 8.8 0 01-1.6-2c-.2-.3 0-.4.1-.6l.4-.5c.1-.2.2-.3.3-.5s0-.3 0-.5l-.9-2.1c-.2-.6-.5-.5-.7-.5h-.5a.8.8 0 00-.6.3 2.5 2.5 0 00-.8 1.9 4.3 4.3 0 001.2 2.3c.2.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6a4 4 0 001.9.1c.6-.1 1.7-.7 2-1.4s.2-1.2.2-1.3-.2-.2-.5-.4z"/></svg>
          </span>
          <a class="hover:text-accent" href="https://wa.me/{{ config('cimi.whatsapp') }}" target="_blank" rel="noopener">واتساب المبيعات</a>
        </li>
        <li class="flex items-start gap-3">
          <span class="footer-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          </span>
          <div class="pt-1.5">
            <a class="block hover:text-accent" href="mailto:{{ config('cimi.email_info') }}">{{ config('cimi.email_info') }}</a>
            <a class="mt-1 block hover:text-accent" href="mailto:{{ config('cimi.email_sales') }}">{{ config('cimi.email_sales') }}</a>
          </div>
        </li>
      </ul>
    </div>
  </div>

  <div class="relative border-t border-white/10">
    <div class="container-site flex flex-col items-center justify-between gap-3 py-5 text-xs text-white/50 md:flex-row md:text-sm">
      <p>© {{ date('Y') }} {{ config('cimi.name_ar') }} ({{ config('cimi.name_en') }}). جميع الحقوق محفوظة.</p>
      <p class="text-center md:text-left">تجارة وتوريد مواد كيميائية صناعية موثوقة</p>
    </div>
  </div>
</footer>
