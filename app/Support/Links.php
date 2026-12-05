<?php

namespace App\Support;

/** One rule for every link typed in the dashboard (menus and page sections). */
class Links
{
    public const PAGES = ['home', 'about', 'services', 'bride', 'contact'];

    /** route:site.<known page>[#anchor] · /path · #anchor · http(s) URL · tel: · mailto: — never javascript: */
    public static function rule(): string
    {
        return 'regex:~^(route:site\.('.implode('|', self::PAGES).')(#[\w-]+)?|/[^\s]*|#[\w-]+|https?://[^\s]+|tel:\+?\d+|mailto:[^\s@]+@[^\s]+)$~i';
    }
}
