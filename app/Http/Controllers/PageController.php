<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
  public function home(): View
  {
    return view('pages.home');
  }

  public function about(): View
  {
    return view('pages.about');
  }

  public function products(): View
  {
    $products = [
      [
        'name' => 'هيدروكسيد الصوديوم',
        'category' => 'قلويات صناعية',
        'desc' => 'مادة قلوية عالية الطلب في المنظفات ومعالجة المياه والورق والنسيج. متوفرة للتوريد التجاري حسب الكمية.',
      ],
      [
        'name' => 'هيبوكلوريت الصوديوم',
        'category' => 'تعقيم ومعالجة مياه',
        'desc' => 'محلول مطهر ومبيّض لتعقيم مياه الشرب والمسابح والتعقيم الصناعي، بتوريد منتظم للكميات الكبيرة.',
      ],
      [
        'name' => 'حمض الكبريتيك',
        'category' => 'أحماض صناعية',
        'desc' => 'حمض صناعي أساسي للأسمدة والبطاريات والمعالجة المعدنية، ضمن ضوابط نقل وسلامة معتمدة.',
      ],
      [
        'name' => 'كبريتات الألومنيوم',
        'category' => 'معالجة مياه',
        'desc' => 'مادة مخثرة أساسية لمحطات مياه الشرب والصرف وصناعة الورق. خيارات توريد مرنة.',
      ],
      [
        'name' => 'محلول الأمونيا',
        'category' => 'مواد متعددة الاستخدام',
        'desc' => 'يُستخدم في التنظيف الصناعي والأسمدة وأنظمة التبريد ومعالجة المياه.',
      ],
      [
        'name' => 'البوراكس',
        'category' => 'مواد متعددة الاستخدام',
        'desc' => 'مادة متعددة الاستخدامات في المنظفات والزجاج والسيراميك ومثبطات الحريق.',
      ],
      [
        'name' => 'ميتابيسلفيت الصوديوم',
        'category' => 'معالجة مياه',
        'desc' => 'لإزالة الكلور من المياه، وكمادة حافظة، وفي صناعة النسيج.',
      ],
      [
        'name' => 'الإيثانول',
        'category' => 'مذيبات',
        'desc' => 'مذيب متعدد الاستخدامات في المطهرات ومستحضرات التجميل والصناعات الدوائية.',
      ],
      [
        'name' => 'الميثانول',
        'category' => 'مذيبات',
        'desc' => 'مذيب صناعي لتصنيع الفورمالديهايد ومضادات التجمد والتفاعلات الكيميائية.',
      ],
    ];

    return view('pages.products', compact('products'));
  }

  public function quality(): View
  {
    return view('pages.quality');
  }

  public function contact(): View
  {
    return view('pages.contact');
  }

  public function quote(): View
  {
    return view('pages.quote');
  }

  public function robots(): Response
  {
    $content = implode("\n", [
      'User-agent: *',
      'Allow: /',
      '',
      'Sitemap: ' . url('/sitemap.xml'),
      '',
    ]);

    return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
  }

  public function sitemap(): Response
  {
    $urls = [
      ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
      ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
      ['loc' => route('products'), 'priority' => '0.9', 'changefreq' => 'weekly'],
      ['loc' => route('quality'), 'priority' => '0.7', 'changefreq' => 'monthly'],
      ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
      ['loc' => route('quote'), 'priority' => '0.9', 'changefreq' => 'monthly'],
    ];

    $xml = view('seo.sitemap', [
      'urls' => $urls,
      'lastmod' => now()->toAtomString(),
    ])->render();

    return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
  }
}
