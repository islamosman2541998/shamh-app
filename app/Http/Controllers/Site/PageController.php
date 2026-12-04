<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public const PAGES = ['home', 'about', 'services', 'bride', 'contact'];

    public function show(string $page = 'home'): View
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        return view('site.pages.'.$page, ['pageKey' => $page]);
    }
}
