<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    private function catalog(): array
    {
        return [
            [
                'slug' => 'sodium-hydroxide',
                'name' => 'هيدروكسيد الصوديوم',
                'category' => 'قلويات صناعية',
                'desc' => 'مادة قلوية عالية الطلب في المنظفات ومعالجة المياه والورق والنسيج. متوفرة للتوريد التجاري حسب الكمية.',
                'uses' => 'صناعة الصابون والمنظفات، معالجة المياه، صناعة الورق والنسيج، وتعديل درجة الحموضة.',
                'image' => 'images/products/sodium-hydroxide.jpg',
            ],
            [
                'slug' => 'sodium-hypochlorite',
                'name' => 'هيبوكلوريت الصوديوم',
                'category' => 'تعقيم ومعالجة مياه',
                'desc' => 'محلول مطهر ومبيّض لتعقيم مياه الشرب والمسابح والتعقيم الصناعي، بتوريد منتظم للكميات الكبيرة.',
                'uses' => 'تعقيم مياه الشرب، المسابح، التطهير الصناعي، وصناعة المبيّضات.',
                'image' => 'images/products/alum.jpg',
            ],
            [
                'slug' => 'sulfuric-acid',
                'name' => 'حمض الكبريتيك',
                'category' => 'أحماض صناعية',
                'desc' => 'حمض صناعي أساسي للأسمدة والبطاريات والمعالجة المعدنية، ضمن ضوابط نقل وسلامة معتمدة.',
                'uses' => 'صناعة الأسمدة، البطاريات، معالجة المعادن، والعمليات الكيميائية الصناعية.',
                'image' => 'images/products/sulfuric.jpg',
            ],
            [
                'slug' => 'aluminum-sulfate',
                'name' => 'كبريتات الألومنيوم',
                'category' => 'معالجة مياه',
                'desc' => 'مادة مخثرة أساسية لمحطات مياه الشرب والصرف وصناعة الورق. خيارات توريد مرنة.',
                'uses' => 'ترويق مياه الشرب، معالجة مياه الصرف الصناعي، وصناعة الورق.',
                'image' => 'images/products/alum.jpg',
            ],
            [
                'slug' => 'ammonia-solution',
                'name' => 'محلول الأمونيا',
                'category' => 'مواد متعددة الاستخدام',
                'desc' => 'يُستخدم في التنظيف الصناعي والأسمدة وأنظمة التبريد ومعالجة المياه.',
                'uses' => 'التنظيف الصناعي، صناعة الأسمدة، أنظمة التبريد، ومعالجة المياه.',
                'image' => 'images/products/sodium-hydroxide.jpg',
            ],
            [
                'slug' => 'borax',
                'name' => 'البوراكس',
                'category' => 'مواد متعددة الاستخدام',
                'desc' => 'مادة متعددة الاستخدامات في المنظفات والزجاج والسيراميك ومثبطات الحريق.',
                'uses' => 'صناعة المنظفات، الزجاج والسيراميك، ومثبطات الحريق.',
                'image' => 'images/products/sodium-hydroxide.jpg',
            ],
            [
                'slug' => 'sodium-metabisulfite',
                'name' => 'ميتابيسلفيت الصوديوم',
                'category' => 'معالجة مياه',
                'desc' => 'لإزالة الكلور من المياه، وكمادة حافظة، وفي صناعة النسيج.',
                'uses' => 'إزالة الكلور من المياه، معالجة محطات التحلية، وصناعة النسيج.',
                'image' => 'images/products/alum.jpg',
            ],
            [
                'slug' => 'ethanol',
                'name' => 'الإيثانول',
                'category' => 'مذيبات',
                'desc' => 'مذيب متعدد الاستخدامات في المطهرات ومستحضرات التجميل والصناعات الدوائية.',
                'uses' => 'المطهرات، مستحضرات التجميل، الأحبار، والتطبيقات الصناعية.',
                'image' => 'images/products/sulfuric.jpg',
            ],
            [
                'slug' => 'methanol',
                'name' => 'الميثانول',
                'category' => 'مذيبات',
                'desc' => 'مذيب صناعي لتصنيع الفورمالديهايد ومضادات التجمد والتفاعلات الكيميائية.',
                'uses' => 'تصنيع الفورمالديهايد، المذيبات الصناعية، والتفاعلات الكيميائية.',
                'image' => 'images/products/sulfuric.jpg',
            ],
        ];
    }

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
        $products = $this->catalog();

        return view('pages.products', compact('products'));
    }

    public function product(string $slug): View
    {
        $products = $this->catalog();
        $product = collect($products)->firstWhere('slug', $slug);

        abort_if(! $product, 404);

        $related = collect($products)->where('slug', '!=', $slug)->take(3)->values()->all();

        return view('pages.product', compact('product', 'related'));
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

        foreach ($this->catalog() as $item) {
            $urls[] = [
                'loc' => route('products.show', $item['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        $xml = view('seo.sitemap', [
            'urls' => $urls,
            'lastmod' => now()->toAtomString(),
        ])->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
