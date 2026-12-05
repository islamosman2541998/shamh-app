<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Locale;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public const CACHE_KEY = 'sitemap.xml';

    public function __invoke(): Response
    {
        $xml = Cache::rememberForever(self::CACHE_KEY, fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    protected function build(): string
    {
        $english = Locale::englishEnabled();
        $order = ['home', 'about', 'services', 'bride', 'contact'];
        $pages = Page::with('sections:id,page_id,updated_at')
            ->where('is_active', true)->where('in_sitemap', true)->where('noindex', false)->get()
            ->sortBy(fn ($p) => array_search($p->key, $order));

        $e = fn ($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $out = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($pages as $page) {
            $name = 'site.'.$page->key;
            $ar = Locale::route($name, [], 'ar');
            $en = $english ? Locale::route($name, [], 'en') : null;
            $lastmod = collect([$page->updated_at])->merge($page->sections->pluck('updated_at'))->filter()->max();

            foreach (array_filter(['ar' => $ar, 'en' => $en]) as $loc) {
                $out .= "  <url>\n    <loc>{$e($loc)}</loc>\n";
                if ($lastmod) {
                    $out .= '    <lastmod>'.$lastmod->toAtomString()."</lastmod>\n";
                }
                $out .= "    <xhtml:link rel=\"alternate\" hreflang=\"ar\" href=\"{$e($ar)}\"/>\n";
                if ($en) {
                    $out .= "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$e($en)}\"/>\n";
                }
                $out .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$e($ar)}\"/>\n";
                $out .= '    <priority>'.($page->key === 'home' ? '1.0' : '0.8')."</priority>\n  </url>\n";
            }
        }

        return $out.'</urlset>'."\n";
    }
}
