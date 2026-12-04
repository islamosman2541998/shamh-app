<?php

namespace App\Support;

/** Builds wa.me links. The centre's number comes from settings('contact.whatsapp'). */
class WhatsApp
{
    public static function url(string $text = '', ?string $to = null): string
    {
        $number = preg_replace('/\D+/', '', $to ?? (string) settings('contact.whatsapp', ''));
        $url = 'https://wa.me/'.$number;

        return $text === '' ? $url : $url.'?text='.rawurlencode($text);
    }

    /** "Hello Shamh, I would like to book {service}." in the current locale. */
    public static function serviceUrl(string $serviceName): string
    {
        return self::url(__('site.wa.book_service', ['service' => $serviceName]));
    }

    /** Generic booking message from settings. */
    public static function generalUrl(): string
    {
        return self::url(t_field(settings('contact.wa_message')));
    }
}
