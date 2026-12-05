<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Default values for every dashboard setting (spec §11).
 * Everything here can be changed later from the dashboard.
 */
class SettingsSeeder extends Seeder
{
    public static function defaults(): array
    {
        return [
            // ---------------- General ----------------
            'general.site_name' => ['ar' => 'شامة', 'en' => 'Shamh'],
            'general.tagline' => ['ar' => 'حمّام مغربي وسبا للسيدات', 'en' => 'Moroccan hammam & spa for women'],
            'general.footer_text' => [
                'ar' => 'حمّام مغربي وسبا للسيدات. طقوس أصيلة وعناية متكاملة في مكان هادئ وخاص.',
                'en' => 'A Moroccan hammam and spa for women. Authentic rituals and complete care in a calm, private space.',
            ],
            'general.english_enabled' => true,
            'general.timezone' => 'Asia/Riyadh',
            'general.maintenance' => false,
            'general.maintenance_message' => [
                'ar' => 'نجهّز الموقع حالياً، وسنعود قريباً. للحجز راسلينا على واتساب.',
                'en' => 'We are preparing the site and will be back soon. To book, message us on WhatsApp.',
            ],

            // ---------------- Contact ----------------
            'contact.whatsapp' => '+966505595750',
            'contact.phone' => '+966505595750',
            'contact.snapchat' => 'shamh5132',
            'contact.instagram' => '',
            'contact.tiktok' => '',
            'contact.address' => ['ar' => 'الضيافة، مجمع العطاف', 'en' => 'Al Diyafa, Al Attaf Complex'],
            // Temporary location (Riyadh) until the centre's real Google Maps pin is added in Settings → Contact.
            'contact.map_url' => 'https://www.google.com/maps/search/?api=1&query=24.7114,46.6744',
            'contact.map_embed' => 'https://maps.google.com/maps?q=24.7114,46.6744&z=15&output=embed',
            'contact.hours' => [
                'ar' => 'راسلينا على واتساب لمعرفة الأوقات المتاحة.',
                'en' => 'Message us on WhatsApp to check available times.',
            ],
            'contact.wa_message' => [
                'ar' => 'مرحباً شامة، أودّ حجز موعد.',
                'en' => 'Hello Shamh, I would like to book an appointment.',
            ],

            // ---------------- Site design ----------------
            'design.color_taupe' => '#7B6B57',
            'design.color_taupe_dark' => '#5E5042',
            'design.color_deep' => '#3B3128',
            'design.color_cream' => '#F7F2EC',
            'design.color_sand' => '#EFE6DB',
            'design.color_gold' => '#B89C78',
            'design.color_ink' => '#2F271F',
            'design.font' => 'tajawal',
            'design.preloader' => true,
            'design.animations' => true,
            'design.hero_motion' => true,
            'design.wa_fab' => true,
            'design.hero_info' => true,
            'design.logo_light' => 'images/brand/logo-light.png',
            'design.logo_dark' => 'images/brand/logo-dark.png',
            'design.favicon' => null,
            'design.og_default' => null,
            'design.copyright' => [
                'ar' => '© :year شامة. جميع الحقوق محفوظة.',
                'en' => '© :year Shamh. All rights reserved.',
            ],

            // ---------------- Dashboard design ----------------
            'admin.theme' => 'light', // light | dark | system
            'admin.primary' => '#7B6B57',
            'admin.sidebar_compact' => false,
            'admin.logo' => 'images/brand/logo-dark.png',

            // ---------------- Login page ----------------
            'login.path' => 'admin',
            'login.title' => ['ar' => 'أهلاً بكِ في لوحة شامة', 'en' => 'Welcome to the Shamh dashboard'],
            'login.subtitle' => ['ar' => 'سجّلي الدخول لإدارة الموقع والطلبات.', 'en' => 'Sign in to manage the site and requests.'],
            'login.image' => null,
            'login.logo' => 'images/brand/logo-dark.png',
            'login.primary' => '#7B6B57',
            'login.remember' => true,
            'login.forgot' => true,
            'login.lang_switch' => true,
            'login.max_attempts' => 5,
            'login.lockout_minutes' => 15,

            // ---------------- Email notifications (SMTP lives in .env) ----------------
            'mail.enabled' => true,
            'mail.recipients' => [],
            'mail.notify_general' => true,
            'mail.notify_bride' => true,
            'mail.last_error' => null,

            // ---------------- Spam protection ----------------
            'spam.captcha' => 'off', // off | recaptcha | turnstile
            'spam.site_key' => '',
            'spam.secret_key' => '',

            // ---------------- SEO ----------------
            'seo.title_pattern' => '{page} | {site}',
            'seo.description' => [
                'ar' => 'شامة: حمّام مغربي وسبا للسيدات في الضيافة، مجمع العطاف. طقوس أصيلة ومساج وعناية متكاملة، والحجز عبر واتساب.',
                'en' => 'Shamh: a Moroccan hammam and spa for women in Al Diyafa, Al Attaf Complex. Authentic rituals, massage and full care, booked on WhatsApp.',
            ],
            'seo.google_verification' => '',
            'seo.bing_verification' => '',
            'seo.ga4' => '',
            'seo.ga4_on' => false,
            'seo.gtm' => '',
            'seo.gtm_on' => false,
            'seo.snap_pixel' => '',
            'seo.snap_on' => false,
            'seo.robots' => "User-agent: *\nAllow: /\nDisallow: /dashboard\n",
            'seo.business' => [
                'name' => ['ar' => 'مركز شامة سبا للسيدات', 'en' => 'Shamh Spa for Women'],
                'type' => 'DaySpa',
                'phone' => '+966505595750',
                'address' => ['ar' => 'الضيافة، مجمع العطاف', 'en' => 'Al Diyafa, Al Attaf Complex'],
                'city' => 'الرياض',
                'country' => 'SA',
                'lat' => '24.7114',
                'lng' => '46.6744',
                'hours' => '',
            ],
            'seo.sitemap_generated_at' => null,

            // ---------------- Performance ----------------
            'performance.page_cache' => true,
            'performance.image_quality' => 80,

            // ---------------- Booking form options ----------------
            'booking.days' => [
                'ar' => ['اليوم', 'غداً', 'الخميس', 'الجمعة', 'السبت'],
                'en' => ['Today', 'Tomorrow', 'Thursday', 'Friday', 'Saturday'],
            ],
            'booking.times' => [
                'ar' => ['صباحاً', 'ظهراً', 'مساءً'],
                'en' => ['Morning', 'Afternoon', 'Evening'],
            ],
            'booking.guests' => [
                'ar' => ['بدون مرافقات', '١ – ٢', '٣ – ٥', 'أكثر من ٥'],
                'en' => ['No companions', '1 – 2', '3 – 5', 'More than 5'],
            ],
            'booking.bride_extras' => [
                'ar' => ['عناية اليدين والقدمين', 'إزالة الشعر'],
                'en' => ['Hand & foot care', 'Hair removal'],
            ],
        ];
    }

    public function run(): void
    {
        settings()->setMany(self::defaults());
    }
}
