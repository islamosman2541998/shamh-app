<?php

namespace App\Support;

/** Saudi mobile numbers: normalising user input and displaying stored values. */
class Phone
{
    /** "+966505595750" → "+966 50 559 5750"; anything else is returned unchanged. */
    public static function display(?string $phone): string
    {
        $phone = (string) $phone;
        if (preg_match('/^\+966(5\d)(\d{3})(\d{4})$/', $phone, $m)) {
            return "+966 {$m[1]} {$m[2]} {$m[3]}";
        }

        return $phone;
    }
}
