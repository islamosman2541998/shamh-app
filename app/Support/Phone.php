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

    /**
     * Accepts what people actually type (Arabic-Indic or Persian digits, spaces,
     * dashes, brackets, 05…, 5…, 9665…, +9665…, 009665…) and returns
     * "+9665XXXXXXXX", or null when it is not a Saudi mobile number.
     */
    public static function normalize(?string $raw): ?string
    {
        $digits = strtr((string) $raw, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]);
        $digits = preg_replace('/\D+/', '', $digits);

        $local = match (true) {
            str_starts_with($digits, '00966') => substr($digits, 5),
            str_starts_with($digits, '966') => substr($digits, 3),
            str_starts_with($digits, '0') => substr($digits, 1),
            default => $digits,
        };

        return preg_match('/^5\d{8}$/', $local) ? '+966'.$local : null;
    }
}
