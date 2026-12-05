<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $body = rtrim(str_replace("\r\n", "\n", (string) settings('seo.robots', "User-agent: *\nAllow: /")));
        // Drop any Sitemap line typed by hand; we always append the real one.
        $body = preg_replace('/^Sitemap:.*$/mi', '', $body);
        $body = rtrim(preg_replace("/\n{3,}/", "\n\n", $body))."\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
