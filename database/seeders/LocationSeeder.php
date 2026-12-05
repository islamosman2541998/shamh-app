<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * The centre's real location (Google Maps pin 18.293751, 42.696976):
 * Al Attaf Complex, Al Diyafa district, Imam Muhammad bin Saud Road, Khamis Mushait.
 *
 * Changes only the map, address and Google business location, so it is safe on the live site:
 *   php artisan db:seed --class=LocationSeeder --force
 */
class LocationSeeder extends Seeder
{
    public const LAT = '18.293751';

    public const LNG = '42.696976';

    public const CITY = 'خميس مشيط';

    /** Short form, shown on the site (hero bar, contact cards, contact page). */
    public const ADDRESS = ['ar' => 'مجمع العطاف، حي الضيافة، خميس مشيط', 'en' => 'Al Attaf Complex, Al Diyafa, Khamis Mushait'];

    /** Street address for Google (JSON-LD). */
    public const STREET = ['ar' => 'مجمع العطاف، طريق الإمام محمد بن سعود، حي الضيافة', 'en' => 'Al Attaf Complex, Imam Muhammad bin Saud Rd, Al Diyafa'];

    public static function mapUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.self::LAT.','.self::LNG;
    }

    public static function mapEmbed(): string
    {
        return 'https://maps.google.com/maps?q='.self::LAT.','.self::LNG.'&z=17&output=embed';
    }

    /** The business block's location fields (merged over whatever else it holds). */
    public static function business(): array
    {
        return ['address' => self::STREET, 'city' => self::CITY, 'country' => 'SA', 'lat' => self::LAT, 'lng' => self::LNG];
    }

    public function run(): void
    {
        settings()->setMany([
            'contact.address' => self::ADDRESS,
            'contact.map_url' => self::mapUrl(),
            'contact.map_embed' => self::mapEmbed(),
            'seo.business' => array_merge((array) settings('seo.business', []), self::business()),
        ]);
    }
}
