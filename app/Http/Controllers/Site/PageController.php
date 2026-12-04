<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public const PAGES = ['home', 'about', 'services', 'bride', 'contact'];

    /** Where the nav "Book now" button points on each page. */
    protected const NAV_CTA = ['home' => '#booking', 'bride' => '#bride-form', 'contact' => '#booking'];

    public function show(string $page = 'home'): View
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        $model = Page::byKey($page);
        abort_if(! $model || ! $model->is_active, 404);

        return view('site.pages.show', [
            'page' => $model,
            'pageKey' => $page,
            'navCta' => self::NAV_CTA[$page] ?? lroute('site.contact').'#booking',
            'pageTitle' => $model->seo_title ?: $model->title,
        ]);
    }
}
