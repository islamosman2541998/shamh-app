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

    /** Full message for a saved request, written in the language the visitor used. */
    public static function bookingText(\App\Models\BookingRequest $r): string
    {
        $l = in_array($r->locale, ['ar', 'en'], true) ? $r->locale : 'ar';
        $tr = fn (string $key, array $rep = []) => __('site.booking.'.$key, $rep, $l);

        if ($r->type === 'bride') {
            $lines = [$tr('bride_hello')];
            if ($r->wedding_date) {
                $lines[] = $tr('wedding_line').' '.$r->wedding_date->locale($l)->translatedFormat('j F Y').'.';
            }
            if ($r->guests) {
                $lines[] = $tr('guests_line').' '.$r->guests.'.';
            }
            if ($r->extras) {
                $lines[] = $tr('extras_line').' '.implode($tr('and'), $r->extras).'.';
            }
        } else {
            $services = $r->serviceNames($l);
            $line = $tr('hello').' '.($services ? implode($tr('and'), $services) : $tr('appointment'));
            if ($r->day) {
                $line .= ' '.$tr('on_day').' '.$r->day;
            }
            if ($r->time) {
                $line .= ' '.$r->time;
            }
            $lines = [$line.'.'];
        }

        if ($r->notes) {
            $lines[] = $tr('notes_line').' '.$r->notes;
        }
        $lines[] = $tr('name_line').' '.$r->name;

        return implode("\n", $lines);
    }
}
