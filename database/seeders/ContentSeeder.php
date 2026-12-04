<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

/**
 * Initial site content, transcribed from the approved mockups
 * (D:\laragon\www\shamh\mockups). Arabic is verbatim; English is a first
 * translation to be reviewed. Images are placeholder photos until the
 * centre's own photos are uploaded from the dashboard.
 */
class ContentSeeder extends Seeder
{
    private static function t(string $ar, string $en): array
    {
        return ['ar' => $ar, 'en' => $en];
    }

    public static function img(string $id, int $w = 1600): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&q=80&auto=format&fit=crop";
    }

    public const IMG = [
        'hero' => '1761470575018-135c213340eb', 'dome' => '1740744931699-11d1db68c0d4', 'candles' => '1632665152039-8e19f6f79884',
        's1' => '1714648775477-a15cc5aed21f', 's2' => '1659614536075-2cf8f82cf9db', 's3' => '1539020140153-e479b8c22e70',
        's4' => '1706795033849-7ca391f007c5', 's5' => '1636714528228-f469eefb3eef', 's6' => '1621468644467-37e6df96e446',
        'massage' => '1600334089648-b0d9d3028eb2', 'nails' => '1610992015732-2449b76344bc', 'wax' => '1515377905703-c4788e51af15',
        'bride' => '1668947277383-2bcc2d5fbe16', 'g1' => '1714648775497-9f54f75eb3ea', 'g2' => '1601479604588-68d9e6d386b5',
        'g3' => '1665824249476-a7951ab0aaaa', 'g4' => '1573461160327-b450ce3d8e7f', 'g5' => '1607779097040-26e80aa78e66',
    ];

    public function run(): void
    {
        $this->pages();
        $this->catalog();
        $this->faqs();
        $this->gallery();
        $this->menus();
    }

    // ------------------------------------------------------------------ pages

    private function pages(): void
    {
        $t = fn ($ar, $en) => self::t($ar, $en);
        $i = fn ($k, $w = 1600) => self::img(self::IMG[$k], $w);
        $rows = fn (array $pairs) => array_map(fn ($p) => ['text' => $t($p[0], $p[1])], $pairs);

        $ritualSteps = [
            ['title' => $t('البخار', 'Steam'), 'text' => $t('غرفة دافئة تفتح المسام وتهيّئ الجسم.', 'A warm room that opens the pores and prepares the body.')],
            ['title' => $t('الصابوناج', 'Savonnage'), 'text' => $t('صابون بلدي يليّن البشرة ويجهّزها للتقشير.', 'Black beldi soap softens the skin and prepares it for exfoliation.')],
            ['title' => $t('الكوماج', 'Gommage'), 'text' => $t('تقشير بالكيس المغربي لبشرة ناعمة ونقية.', 'Exfoliation with the Moroccan kessa glove for smooth, clean skin.')],
            ['title' => $t('المساج', 'Massage'), 'text' => $t('زيوت دافئة تُرخي العضلات وتريح الجسم.', 'Warm oils that loosen the muscles and relax the body.')],
            ['title' => $t('الاسترخاء', 'Relaxation'), 'text' => $t('لحظات هادئة بعد الجلسة قبل أن تغادري.', 'Quiet moments after your session before you leave.')],
        ];
        $bookingSteps = $rows([
            ['اختاري الخدمة التي تريدينها', 'Choose the service you want'],
            ['حدّدي اليوم والوقت المناسب', 'Pick a day and time that suit you'],
            ['أرسلي الرسالة ونؤكد موعدكِ', 'Send the message and we confirm your booking'],
        ]);
        $bookingSection = [
            'kicker' => $t('الحجز', 'Booking'),
            'title' => $t("احجزي موعدكِ\nعبر واتساب", "Book your visit\non WhatsApp"),
            'lead' => $t('اختاري الخدمة واليوم المناسب، وسنفتح لكِ واتساب برسالة جاهزة.', 'Choose a service and a day, and we will open WhatsApp with your message ready.'),
            'steps' => $bookingSteps,
            'form_title' => $t('جهّزي رسالة الحجز', 'Prepare your booking message'),
            'send_label' => $t('أرسلي عبر واتساب', 'Send on WhatsApp'),
        ];
        $galleryHead = fn ($ar, $en) => ['kicker' => $t('أجواء شامة', 'Inside Shamh'), 'title' => $t($ar, $en)];
        $cta = fn ($ar, $en, $par, $pen, $b2ar = 'تصفّحي الخدمات', $b2en = 'Browse services', $b2link = 'route:site.services') => [
            'title' => $t($ar, $en), 'text' => $t($par, $pen),
            'btn_label' => $t('احجزي عبر واتساب', 'Book on WhatsApp'),
            'btn2_label' => $t($b2ar, $b2en), 'btn2_link' => $b2link,
        ];

        $pages = [
            'home' => [
                'title' => $t('الرئيسية', 'Home'),
                'seo_title' => $t('حمّام مغربي وسبا للسيدات', 'Moroccan hammam & spa for women'),
                'sections' => [
                    'hero' => [
                        'badge' => $t('سبا نسائي خاص', 'A private spa for women'),
                        'title_1' => $t('حمّامكِ المغربي', 'Your Moroccan hammam'),
                        'title_2' => $t('بلمسة شامة', 'the Shamh way'),
                        'text' => $t('طقوس الحمّام المغربي الأصيلة، والمساج، والعناية بجمالكِ في مكان هادئ مخصّص للسيدات.', 'Authentic Moroccan hammam rituals, massage and beauty care in a calm space made for women.'),
                        'image' => $i('hero', 2400),
                        'btn_label' => $t('احجزي عبر واتساب', 'Book on WhatsApp'), 'btn_link' => '#booking',
                        'btn2_label' => $t('اكتشفي خدماتنا', 'Explore our services'), 'btn2_link' => 'route:site.services',
                    ],
                    'features' => ['items' => [
                        ['icon' => 'shield', 'title' => $t('للسيدات فقط', 'Women only'), 'text' => $t('مركز نسائي بالكامل، بخصوصية تامة وراحة لكِ.', 'A women-only centre, fully private and comfortable.')],
                        ['icon' => 'leaf', 'title' => $t('طقوس مغربية أصيلة', 'Authentic Moroccan rituals'), 'text' => $t('صابون بلدي وكيس مغربي، وخطوات الحمّام كما هي.', 'Beldi soap, the kessa glove and every traditional step.')],
                        ['icon' => 'spark', 'title' => $t('عناية متكاملة', 'Complete care'), 'text' => $t('حمّام ومساج وأظافر وإزالة شعر في مكان واحد.', 'Hammam, massage, nails and hair removal in one place.')],
                        ['icon' => 'wa', 'title' => $t('حجز سريع', 'Quick booking'), 'text' => $t('راسلينا على واتساب، ونؤكد موعدكِ في وقت قصير.', 'Message us on WhatsApp and we confirm your time quickly.')],
                    ]],
                    'about' => [
                        'kicker' => $t('عن شامة', 'About Shamh'),
                        'title' => $t("مساحة هادئة،\nمخصّصة لكِ وحدكِ", "A quiet space,\nmade just for you"),
                        'text' => $t('في شامة نقدّم طقوس الحمّام المغربي كما عرفتها النساء جيلاً بعد جيل، مع جلسات المساج والعناية باليدين والقدمين وإزالة الشعر. كل التفاصيل مصمّمة لتخرجي بإحساس الراحة والانتعاش.', 'At Shamh we offer the Moroccan hammam the way women have known it for generations, alongside massage, hand and foot care and hair removal. Every detail is designed so you leave relaxed and refreshed.'),
                        'checks' => $rows([['مكان نسائي بالكامل', 'A women-only space'], ['منتجات مغربية أصيلة', 'Authentic Moroccan products'], ['أجواء هادئة ومريحة', 'Calm, restful atmosphere'], ['باقات خاصة للعرائس', 'Special bridal packages']]),
                        'image_main' => $i('dome', 1100), 'image_small' => $i('candles', 700),
                        'stamp_title' => $t('شامة', 'Shamh'), 'stamp_text' => $t('حمّام مغربي وسبا', 'Hammam & spa'),
                        'btn_label' => $t('اعرفي المزيد عن شامة', 'More about Shamh'),
                        'btn2_label' => $t('احجزي جلستكِ', 'Book your session'), 'btn2_link' => '#booking',
                    ],
                    'ritual' => [
                        'kicker' => $t('رحلة الحمّام', 'The hammam journey'),
                        'title' => $t('خطوات الحمّام المغربي في شامة', 'The steps of a Moroccan hammam at Shamh'),
                        'text' => $t('طقس متكامل تمرّين فيه بكل مرحلة على مهل.', 'A complete ritual where you move through each stage at your own pace.'),
                        'steps' => $ritualSteps,
                    ],
                    'services' => [
                        'kicker' => $t('خدماتنا', 'Our services'),
                        'title' => $t('باقات الحمّام المغربي', 'Moroccan hammam packages'),
                        'text' => $t('اختاري الباقة المناسبة لكِ، واحجزيها مباشرة عبر واتساب.', 'Choose the package that suits you and book it directly on WhatsApp.'),
                    ],
                    'care' => ['title' => $t('العناية والجمال', 'Care & beauty'), 'more_label' => $t('عرض كل الخدمات', 'See all services')],
                    'bride' => [
                        'badge' => $t('باقة العروس', 'Bridal package'),
                        'title' => $t('حمّام العروس', 'Bridal hammam'),
                        'text' => $t('يومٌ يليق بكِ قبل يومكِ الكبير. طقوس الحمّام المغربي كاملة بأجواء احتفالية، لكِ ولمرافقاتكِ.', 'A day worthy of you before your big day: the full Moroccan hammam ritual in a festive setting, for you and your companions.'),
                        'image' => $i('bride', 2200),
                        'checks' => $rows([['شامل جميع الطقوس', 'Every ritual included'], ['كوماج وصابوناج', 'Gommage & savonnage'], ['مساج استرخاء', 'Relaxing massage'], ['حجز للمرافقات', 'Booking for companions']]),
                        'btn_label' => $t('احجزي حمّام العروس', 'Book the bridal hammam'),
                        'btn2_label' => $t('تفاصيل الباقة', 'Package details'),
                    ],
                    'gallery' => $galleryHead('لحظات من الهدوء', 'Moments of calm'),
                    'booking' => $bookingSection,
                    'contact' => [
                        'kicker' => $t('تواصلي معنا', 'Contact us'),
                        'title' => $t('يسعدنا استقبالكِ', 'We look forward to welcoming you'),
                        'text' => $t('كل طرق التواصل والخريطة في', 'Every way to reach us, plus the map, is on the'),
                        'link_label' => $t('صفحة التواصل', 'contact page'),
                    ],
                ],
            ],

            'about' => [
                'title' => $t('عن شامة', 'About Shamh'),
                'seo_title' => $t('عن شامة', 'About Shamh'),
                'seo_description' => $t('تعرّفي على شامة: مركز نسائي للحمّام المغربي والعناية في الضيافة، مجمع العطاف.', 'Meet Shamh: a women-only Moroccan hammam and care centre in Al Diyafa, Al Attaf Complex.'),
                'sections' => [
                    'hero' => ['title' => $t('عن شامة', 'About Shamh'), 'text' => $t('مركز نسائي للحمّام المغربي والسبا في الضيافة، مجمع العطاف. نهتم بكِ من لحظة وصولكِ حتى تغادري.', 'A women-only Moroccan hammam and spa in Al Diyafa, Al Attaf Complex. We look after you from the moment you arrive until you leave.'), 'image' => $i('dome', 2200)],
                    'story' => [
                        'kicker' => $t('قصتنا', 'Our story'),
                        'title' => $t("طقوس توارثتها النساء،\nفي مكان يليق بكِ", "Rituals passed down by women,\nin a place worthy of you"),
                        'text' => $t("بدأت شامة من فكرة بسيطة: أن تجد المرأة مكاناً تهتم فيه بنفسها بهدوء وخصوصية. لذلك جمعنا طقوس الحمّام المغربي الأصيلة مع خدمات العناية والجمال تحت سقف واحد.\n\nنستخدم الصابون البلدي والكيس المغربي، ونعتني بكل خطوة حتى تخرجي بإحساس الراحة والانتعاش.", "Shamh began with a simple idea: a place where a woman can take care of herself calmly and privately. So we brought authentic Moroccan hammam rituals and beauty care together under one roof.\n\nWe use beldi soap and the Moroccan kessa, and look after every step so you leave relaxed and refreshed."),
                        'checks' => $rows([['حمّام مغربي بخطواته الأصيلة', 'A traditional Moroccan hammam'], ['مساج وعناية بالجسم', 'Massage and body care'], ['أظافر وإزالة شعر', 'Nails and hair removal'], ['باقات للعرائس والصغيرات', 'Packages for brides and girls']]),
                        'image_main' => $i('candles', 1100), 'image_small' => $i('g1', 700),
                        'stamp_title' => $t('شامة', 'Shamh'), 'stamp_text' => $t('للسيدات فقط', 'Women only'),
                        'btn_label' => $t('احجزي جلستكِ', 'Book your session'), 'btn2_label' => $t('', ''), 'btn2_link' => '',
                    ],
                    'values' => [
                        'kicker' => $t('ما يميّزنا', 'What sets us apart'),
                        'title' => $t('التفاصيل التي تهمّكِ', 'The details that matter to you'),
                        'text' => $t('أربعة أشياء نحرص عليها في كل جلسة.', 'Four things we take care of in every session.'),
                        'items' => [
                            ['icon' => 'shield', 'title' => $t('خصوصية تامة', 'Complete privacy'), 'text' => $t('مركز نسائي بالكامل، من الاستقبال حتى غرف الحمّام.', 'Women only, from reception to the hammam rooms.')],
                            ['icon' => 'leaf', 'title' => $t('منتجات أصيلة', 'Authentic products'), 'text' => $t('صابون بلدي وكيس مغربي وزيوت طبيعية.', 'Beldi soap, the Moroccan kessa and natural oils.')],
                            ['icon' => 'spark', 'title' => $t('النظافة أولاً', 'Cleanliness first'), 'text' => $t('أدوات معقّمة وغرف تُجهَّز بعناية قبل كل جلسة.', 'Sterilised tools and rooms carefully prepared before every session.')],
                            ['icon' => 'hand', 'title' => $t('أيدٍ خبيرة', 'Experienced hands'), 'text' => $t('فريق متمرّس في طقوس الحمّام المغربي والعناية.', 'A team practised in Moroccan hammam rituals and care.')],
                        ],
                    ],
                    'experience' => [
                        'kicker' => $t('تجربتكِ في شامة', 'Your visit'),
                        'title' => $t('من لحظة وصولكِ حتى تغادري', 'From the moment you arrive until you leave'),
                        'steps' => [
                            ['image' => $i('dome', 1100), 'title' => $t('استقبال هادئ', 'A calm welcome'), 'text' => $t('نستقبلكِ في أجواء مريحة، ونتعرّف على ما تحتاجينه لنجهّز جلستكِ كما تحبين.', 'We welcome you in a relaxed setting and learn what you need so your session is just as you like it.'), 'link_label' => $t('', ''), 'link' => ''],
                            ['image' => $i('s1', 1100), 'title' => $t('جلسة الحمّام', 'The hammam session'), 'text' => $t('تمرّين بخطوات الحمّام المغربي على مهل: البخار، ثم الصابون البلدي، ثم التقشير بالكيس.', 'You move through the hammam at your own pace: steam, then beldi soap, then exfoliation with the kessa.'), 'link_label' => $t('تعرّفي على الباقات', 'See the packages'), 'link' => 'route:site.services'],
                            ['image' => $i('g3', 1100), 'title' => $t('وقت للاسترخاء', 'Time to unwind'), 'text' => $t('بعد الجلسة، خذي وقتكِ للراحة قبل أن تغادري، ببشرة ناعمة وإحساس بالخفة.', 'After your session, take your time to rest before you leave, with soft skin and a light feeling.'), 'link_label' => $t('', ''), 'link' => ''],
                        ],
                    ],
                    'gallery' => $galleryHead('لمحة من المكان', 'A glimpse of the place'),
                    'cta' => $cta('جاهزة لجلستكِ القادمة؟', 'Ready for your next session?', 'راسلينا على واتساب ونرتّب لكِ الموعد المناسب.', 'Message us on WhatsApp and we will arrange a time that suits you.'),
                ],
            ],

            'services' => [
                'title' => $t('الخدمات', 'Services'),
                'seo_title' => $t('الخدمات', 'Services'),
                'seo_description' => $t('باقات الحمّام المغربي والمساج والعناية باليدين والقدمين وإزالة الشعر في شامة.', 'Moroccan hammam packages, massage, hand and foot care and hair removal at Shamh.'),
                'sections' => [
                    'hero' => ['title' => $t('خدماتنا', 'Our services'), 'text' => $t('باقات الحمّام المغربي، والمساج، والعناية باليدين والقدمين، وإزالة الشعر. اختاري ما يناسبكِ واحجزيه مباشرة عبر واتساب.', 'Moroccan hammam packages, massage, hand and foot care and hair removal. Choose what suits you and book it directly on WhatsApp.'), 'image' => $i('g1', 2200)],
                    'packages' => ['kicker' => $t('الحمّام المغربي', 'Moroccan hammam'), 'title' => $t('باقات الحمّام', 'Hammam packages'), 'text' => $t('ست باقات تناسب كل احتياج، من الحمّام الكلاسيكي حتى تجربة VIP الخاصة.', 'Six packages for every need, from the classic hammam to the private VIP experience.')],
                    'categories' => [],
                    'ritual' => ['kicker' => $t('رحلة الحمّام', 'The hammam journey'), 'title' => $t('ماذا يحدث في جلسة الحمّام؟', 'What happens in a hammam session?'), 'text' => $t('خمس مراحل تمرّين بها على مهل في كل باقة حمّام.', 'Five stages you move through at your own pace in every hammam package.'), 'steps' => $ritualSteps],
                    'faq' => ['kicker' => $t('أسئلة شائعة', 'FAQ'), 'title' => $t('قبل أن تحجزي', 'Before you book')],
                    'cta' => $cta('لم تجدي ما تبحثين عنه؟', 'Didn\'t find what you are looking for?', 'راسلينا على واتساب ونساعدكِ في اختيار الخدمة المناسبة.', 'Message us on WhatsApp and we will help you choose the right service.', 'صفحة التواصل', 'Contact page', 'route:site.contact'),
                ],
            ],

            'bride' => [
                'title' => $t('حمّام العروس', 'Bridal hammam'),
                'seo_title' => $t('حمّام العروس', 'Bridal hammam'),
                'seo_description' => $t('باقة حمّام العروس في شامة: تجهيز كامل قبل يومكِ الكبير لكِ ولمرافقاتكِ.', 'The Shamh bridal hammam: complete preparation before your big day, for you and your companions.'),
                'sections' => [
                    'hero' => ['title' => $t('حمّام العروس', 'Bridal hammam'), 'text' => $t('تجهيز كامل قبل يومكِ الكبير، بأجواء خاصة لكِ ولمرافقاتكِ.', 'Complete preparation before your big day, in a private setting for you and your companions.'), 'image' => $i('bride', 2200), 'btn_label' => $t('جهّزي طلب الحجز', 'Prepare your request'), 'btn2_label' => $t('ماذا تشمل الباقة؟', 'What is included?')],
                    'intro' => [
                        'kicker' => $t('باقة العروس', 'Bridal package'),
                        'title' => $t("يومٌ لكِ،\nقبل يومكِ الكبير", "A day for you,\nbefore your big day"),
                        'text' => $t('أيام ما قبل الزفاف مزدحمة. لذلك جهّزنا باقة تجمع ما تحتاجينه في زيارة واحدة، لتصلي إلى يومكِ ببشرة ناعمة وإحساس بالراحة.', 'The days before a wedding are busy, so we built a package that brings what you need into one visit, so you arrive at your day with soft skin and a rested feeling.'),
                        'checks' => $rows([['شامل جميع الطقوس', 'Every ritual included'], ['كوماج وصابوناج', 'Gommage & savonnage'], ['مساج استرخاء', 'Relaxing massage'], ['حجز للمرافقات', 'Booking for companions']]),
                        'image_main' => $i('s5', 1100), 'image_small' => $i('g3', 700),
                        'stamp_title' => $t('للعروس', 'For the bride'), 'stamp_text' => $t('ومرافقاتها', 'and her companions'),
                        'btn_label' => $t('احجزي حمّام العروس', 'Book the bridal hammam'), 'btn2_label' => $t('', ''), 'btn2_link' => '',
                    ],
                    'included' => [
                        'kicker' => $t('تفاصيل الباقة', 'Package details'),
                        'title' => $t('ماذا تشمل الباقة؟', 'What is included?'),
                        'text' => $t('الأساسيات مشمولة، وتختارين ما تريدين إضافته.', 'The essentials are included, and you choose what to add.'),
                        'label' => $t('مشمول في الباقة', 'Included'),
                        'items' => [
                            ['icon' => 'leaf', 'title' => $t('الحمّام المغربي الكامل', 'The full Moroccan hammam'), 'text' => $t('بخار وصابون بلدي وتقشير بالكيس المغربي.', 'Steam, beldi soap and exfoliation with the kessa.')],
                            ['icon' => 'spark', 'title' => $t('كوماج وصابوناج', 'Gommage & savonnage'), 'text' => $t('لبشرة نقية وناعمة تلمع في يومكِ.', 'For clean, soft skin that glows on your day.')],
                            ['icon' => 'hand', 'title' => $t('مساج استرخاء', 'Relaxing massage'), 'text' => $t('زيوت دافئة تريح جسمكِ من ضغط التحضيرات.', 'Warm oils that ease the stress of the preparations.')],
                        ],
                    ],
                    'addons' => [
                        'label' => $t('إضافات تختارينها', 'Add-ons you can choose'),
                        'items' => [
                            ['icon' => 'spark', 'title' => $t('عناية اليدين والقدمين', 'Hand & foot care'), 'text' => $t('بدكير ولون تختارينه ليومكِ.', 'A manicure, pedicure and the colour you choose for your day.')],
                            ['icon' => 'leaf', 'title' => $t('إزالة الشعر', 'Hair removal'), 'text' => $t('واكس للجسم وتحديد الحواجب.', 'Body waxing and brow shaping.')],
                            ['icon' => 'users', 'title' => $t('جلسة للمرافقات', 'A session for companions'), 'text' => $t('احجزي لأمكِ وأخواتكِ وصديقاتكِ معكِ.', 'Book for your mother, sisters and friends with you.')],
                        ],
                    ],
                    'form' => [
                        'kicker' => $t('احجزي باقتكِ', 'Book your package'),
                        'title' => $t("جهّزي طلب\nحمّام العروس", "Prepare your\nbridal request"),
                        'lead' => $t('أخبرينا بموعد الزفاف وعدد المرافقات، وسنرتّب لكِ كل شيء.', 'Tell us your wedding date and the number of companions, and we will arrange everything.'),
                        'steps' => $rows([['حدّدي موعد الزفاف', 'Set your wedding date'], ['اختاري عدد المرافقات والإضافات', 'Choose companions and add-ons'], ['أرسلي الطلب ونتواصل معكِ', 'Send the request and we will contact you']]),
                        'form_title' => $t('تفاصيل الطلب', 'Request details'),
                        'send_label' => $t('أرسلي الطلب عبر واتساب', 'Send the request on WhatsApp'),
                    ],
                    'gallery' => $galleryHead('لحظات تستحقينها', 'Moments you deserve'),
                ],
            ],

            'contact' => [
                'title' => $t('تواصلي معنا', 'Contact us'),
                'seo_title' => $t('تواصلي معنا', 'Contact us'),
                'seo_description' => $t('تواصلي مع شامة عبر واتساب أو سناب شات، وزورينا في الضيافة، مجمع العطاف.', 'Contact Shamh on WhatsApp or Snapchat, and visit us in Al Diyafa, Al Attaf Complex.'),
                'sections' => [
                    'hero' => ['title' => $t('تواصلي معنا', 'Contact us'), 'text' => $t('يسعدنا الردّ على أسئلتكِ وترتيب موعدكِ. أسرع طريقة للحجز هي واتساب.', 'We are happy to answer your questions and arrange your visit. WhatsApp is the fastest way to book.'), 'image' => $i('g2', 2200)],
                    'channels' => [],
                    'map' => ['title' => $t('زورينا', 'Visit us')],
                    'booking' => $bookingSection,
                ],
            ],
        ];

        foreach ($pages as $key => $def) {
            $page = Page::updateOrCreate(['key' => $key], [
                'title' => $def['title'],
                'seo_title' => $def['seo_title'] ?? null,
                'seo_description' => $def['seo_description'] ?? null,
            ]);

            $sort = 0;
            foreach ($def['sections'] as $sectionKey => $data) {
                $page->sections()->updateOrCreate(['key' => $sectionKey], ['sort' => ++$sort, 'is_visible' => true, 'data' => $data]);
            }
        }
    }

    // ---------------------------------------------------------------- catalog

    private function catalog(): void
    {
        $t = fn ($ar, $en) => self::t($ar, $en);
        $list = fn (array $pairs) => array_map(fn ($p) => $t($p[0], $p[1]), $pairs);

        $cats = [
            'hammam' => ['name' => $t('الحمّام المغربي', 'Moroccan hammam'), 'subtitle' => $t('باقات الحمّام', 'Hammam packages'), 'display' => 'cards', 'image' => self::img(self::IMG['s1'], 1000), 'show_on_home' => false],
            'massage' => ['name' => $t('المساج', 'Massage'), 'subtitle' => $t('لراحة الجسم والذهن', 'For body and mind'), 'display' => 'list', 'image' => self::img(self::IMG['massage'], 1000)],
            'nails' => ['name' => $t('اليدين والقدمين', 'Hands & feet'), 'subtitle' => $t('بدكير وأظافر', 'Manicure, pedicure & nails'), 'display' => 'list', 'image' => self::img(self::IMG['nails'], 1000)],
            'wax' => ['name' => $t('إزالة الشعر', 'Hair removal'), 'subtitle' => $t('واكس وشمع', 'Waxing'), 'display' => 'list', 'image' => self::img(self::IMG['wax'], 1000)],
        ];
        $catIds = [];
        $sort = 0;
        foreach ($cats as $slug => $c) {
            $catIds[$slug] = ServiceCategory::updateOrCreate(['slug' => $slug], $c + ['sort' => ++$sort, 'is_active' => true, 'show_on_home' => $c['show_on_home'] ?? true])->id;
        }

        $hammam = [
            ['shamh-hammam', 's1', $t('حمّام شامة', 'Shamh Hammam'), $t('الأكثر طلباً', 'Most popular'), [['كوماج', 'Gommage'], ['صابوناج', 'Savonnage'], ['مساج', 'Massage']], $t('تجربتنا المميزة: الحمّام المغربي الكامل مع مساج استرخاء في الختام.', 'Our signature experience: the full Moroccan hammam finished with a relaxing massage.'), [['غرفة البخار', 'Steam room'], ['صابون بلدي وتقشير بالكيس', 'Beldi soap and kessa exfoliation'], ['مساج استرخاء ختامي', 'A closing relaxing massage']]],
            ['classic-hammam', 's2', $t('حمّام كلاسيكي', 'Classic Hammam'), null, [['كوماج', 'Gommage'], ['صابوناج', 'Savonnage']], $t('الحمّام المغربي التقليدي بخطواته الأساسية لبشرة نظيفة وناعمة.', 'The traditional Moroccan hammam with its essential steps, for clean, soft skin.'), [['غرفة البخار', 'Steam room'], ['صابون بلدي', 'Beldi soap'], ['تقشير بالكيس المغربي', 'Moroccan kessa exfoliation']]],
            ['royal-vip-hammam', 's3', $t('حمّام ملكي VIP', 'Royal VIP Hammam'), $t('VIP', 'VIP'), [['تجربة خاصة', 'Private experience'], ['عناية فاخرة', 'Luxury care']], $t('جلسة خاصة بعناية أوسع وتفاصيل أكثر، لمن تبحث عن تجربة استثنائية.', 'A private session with more care and more detail, for an exceptional experience.'), [['جلسة خاصة بالكامل', 'A fully private session'], ['طقوس الحمّام كاملة', 'The complete hammam ritual'], ['عناية إضافية بالبشرة', 'Extra skin care']]],
            ['nafisa-hammam', 's4', $t('حمّام النفيسة', 'Al Nafisa Hammam'), null, [['شامل الطقوس', 'All rituals']], $t('باقة متكاملة تشمل جميع طقوس الحمّام المغربي من البداية للنهاية.', 'A complete package covering every Moroccan hammam ritual from start to finish.'), [['جميع طقوس الحمّام', 'Every hammam ritual'], ['كوماج وصابوناج', 'Gommage & savonnage'], ['وقت للاسترخاء', 'Time to relax']]],
            ['bridal-hammam', 's5', $t('حمّام العروس', 'Bridal Hammam'), null, [['شامل الطقوس', 'All rituals'], ['للعرائس', 'For brides']], $t('تجهيز كامل قبل يومكِ الكبير، بأجواء خاصة لكِ ولمرافقاتكِ.', 'Complete preparation before your big day, in a private setting for you and your companions.'), [['جميع طقوس الحمّام', 'Every hammam ritual'], ['مساج استرخاء', 'Relaxing massage'], ['حجز للمرافقات', 'Booking for companions']]],
            ['kids-hammam', 's6', $t('حمّام الأطفال', 'Kids Hammam'), null, [['للصغيرات', 'For young girls']], $t('جلسة لطيفة ومناسبة للأطفال، يمكن حجزها مع جلستكِ.', 'A gentle session suited to children, which you can book alongside yours.'), [['خطوات لطيفة ومناسبة', 'Gentle, suitable steps'], ['منتجات خفيفة على البشرة', 'Mild products for the skin'], ['يُحجز مع جلسة الأم', 'Booked with the mother\'s session']]],
        ];
        // Services offered as chips in the booking form (the rest can be enabled from the dashboard).
        $inForm = ['shamh-hammam', 'classic-hammam', 'royal-vip-hammam', 'bridal-hammam', 'relaxing-massage', 'therapeutic-massage', 'manicure', 'body-wax'];

        foreach ($hammam as $n => [$slug, $img, $name, $badge, $tags, $short, $inc]) {
            Service::updateOrCreate(['slug' => $slug], [
                'category_id' => $catIds['hammam'], 'name' => $name, 'short' => $short, 'badge' => $badge,
                'tags' => $list($tags), 'includes' => $list($inc), 'image' => self::img(self::IMG[$img], 900),
                'is_active' => true, 'show_on_home' => true, 'in_booking_form' => in_array($slug, $inForm, true), 'sort' => $n + 1,
            ]);
        }

        $listed = [
            'massage' => [
                ['wood-massage', $t('مساج بالأخشاب', 'Wood therapy massage'), $t('تقنية بأدوات خشبية تنشّط الجسم وتخفّف الشد.', 'A technique with wooden tools that energises the body and eases tension.')],
                ['relaxing-massage', $t('مساج استرخاء', 'Relaxing massage'), $t('حركات هادئة بزيوت دافئة تريح الجسم والذهن.', 'Calm movements with warm oils that rest body and mind.')],
                ['therapeutic-massage', $t('مساج علاجي', 'Therapeutic massage'), $t('ضغط مركّز على مناطق التعب والشد في العضلات.', 'Focused pressure on tired, tense muscles.')],
            ],
            'nails' => [
                ['manicure', $t('بدكير أيدي', 'Manicure'), $t('تنظيف وتشكيل الأظافر وترطيب اليدين.', 'Cleaning and shaping the nails and moisturising the hands.')],
                ['pedicure', $t('بدكير أرجل', 'Pedicure'), $t('عناية كاملة بالقدمين وتنعيم الكعب.', 'Complete foot care and smoothing of the heels.')],
                ['nail-polish', $t('لون عادي وفرنسي', 'Classic & French polish'), $t('لون تختارينه، أو فرنسي كلاسيكي.', 'A colour of your choice, or a classic French finish.')],
                ['nail-extensions', $t('تركيب أظافر', 'Nail extensions'), $t('بالطول والشكل الذي تحبينه.', 'In the length and shape you like.')],
                ['kids-nails', $t('أظافر الأطفال', 'Kids\' nails'), $t('عناية لطيفة بأظافر الصغيرات.', 'Gentle nail care for young girls.')],
            ],
            'wax' => [
                ['body-wax', $t('واكس للجسم', 'Body waxing'), $t('إزالة الشعر لمنطقة محدّدة من الجسم.', 'Hair removal for a specific area of the body.')],
                ['full-wax', $t('واكس كامل', 'Full body waxing'), $t('الجسم بالكامل في جلسة واحدة.', 'The whole body in one session.')],
                ['face-wax', $t('شمع الوجه', 'Face waxing'), $t('إزالة شعر الوجه بلطف.', 'Gentle facial hair removal.')],
                ['brow-wax', $t('شمع الحواجب', 'Brow waxing'), $t('تحديد وتنظيف الحواجب.', 'Shaping and tidying the brows.')],
            ],
        ];
        foreach ($listed as $cat => $items) {
            foreach ($items as $n => [$slug, $name, $short]) {
                Service::updateOrCreate(['slug' => $slug], [
                    'category_id' => $catIds[$cat], 'name' => $name, 'short' => $short,
                    'is_active' => true, 'show_on_home' => false, 'in_booking_form' => in_array($slug, $inForm, true), 'sort' => $n + 1,
                ]);
            }
        }
    }

    // ------------------------------------------------------------------- faqs

    private function faqs(): void
    {
        $t = fn ($ar, $en) => self::t($ar, $en);
        $faqs = [
            [$t('هل المركز مخصّص للسيدات فقط؟', 'Is the centre for women only?'), $t('نعم، شامة مركز نسائي بالكامل، بخصوصية تامة من الاستقبال حتى غرف الحمّام.', 'Yes. Shamh is entirely for women, fully private from reception to the hammam rooms.')],
            [$t('كيف أحجز موعدي؟', 'How do I book?'), $t('راسلينا على واتساب بالخدمة واليوم المناسب لكِ ونؤكد الموعد. يمكنكِ أيضاً الضغط على زر «احجزي» بجانب أي خدمة لتجهيز الرسالة تلقائياً.', 'Message us on WhatsApp with the service and day you want and we will confirm. You can also tap "Book" next to any service to prepare the message automatically.')],
            [$t('كم تستغرق جلسة الحمّام؟', 'How long is a hammam session?'), $t('تختلف المدة حسب الباقة. اسألينا عبر واتساب وسنوضح لكِ تفاصيل كل باقة.', 'It depends on the package. Ask us on WhatsApp and we will explain the details of each one.')],
            [$t('هل أحتاج إلى إحضار شيء معي؟', 'Do I need to bring anything?'), $t('نوفّر لكِ مستلزمات الجلسة. وإن كان لديكِ أي سؤال قبل موعدكِ، راسلينا.', 'We provide what you need for the session. If you have any question before your visit, message us.')],
            [$t('هل يمكن الحجز مع صديقاتي؟', 'Can I book with my friends?'), $t('نعم، يمكن ترتيب حجز جماعي. أخبرينا بعدد الأشخاص والخدمات التي تريدنها.', 'Yes, group bookings can be arranged. Tell us how many of you are coming and which services you want.')],
            [$t('هل توجد خدمات للأطفال؟', 'Do you have services for children?'), $t('نعم، لدينا حمّام مخصّص للصغيرات وعناية بأظافر الأطفال، ويمكن حجزها مع جلستكِ.', 'Yes, we have a hammam for young girls and kids\' nail care, which you can book with your session.')],
        ];
        foreach ($faqs as $n => [$q, $a]) {
            Faq::updateOrCreate(['sort' => $n + 1, 'placement' => 'services'], ['question' => $q, 'answer' => $a, 'is_active' => true]);
        }
    }

    // ---------------------------------------------------------------- gallery

    private function gallery(): void
    {
        $t = fn ($ar, $en) => self::t($ar, $en);
        $images = [
            ['g1', 1200, $t('غرفة الحمّام في شامة', 'The hammam room at Shamh')],
            ['g2', 800, $t('شموع وأجواء هادئة', 'Candles and a calm atmosphere')],
            ['g3', 800, $t('شمعة على حافة الحوض', 'A candle by the pool')],
            ['g4', 800, $t('زيوت العناية', 'Care oils')],
            ['g5', 800, $t('عناية بالأظافر', 'Nail care')],
        ];
        foreach ($images as $n => [$k, $w, $alt]) {
            GalleryImage::updateOrCreate(['sort' => $n + 1], [
                'image' => self::img(self::IMG[$k], $w), 'alt' => $alt,
                'on_home' => true, 'on_about' => true, 'on_bride' => true, 'is_active' => true,
            ]);
        }
    }

    // ------------------------------------------------------------------ menus

    private function menus(): void
    {
        $t = fn ($ar, $en) => self::t($ar, $en);
        $header = [
            ['route:site.home', $t('الرئيسية', 'Home')],
            ['route:site.about', $t('عن شامة', 'About')],
            ['route:site.services', $t('الخدمات', 'Services')],
            ['route:site.bride', $t('حمّام العروس', 'Bridal hammam')],
            ['route:site.contact', $t('تواصلي معنا', 'Contact')],
        ];
        foreach ($header as $n => [$link, $label]) {
            MenuItem::updateOrCreate(['location' => 'header', 'link' => $link], ['label' => $label, 'sort' => $n + 1, 'is_active' => true]);
        }
        foreach (array_slice($header, 1) as $n => [$link, $label]) {
            MenuItem::updateOrCreate(['location' => 'footer', 'link' => $link], ['label' => $label, 'sort' => $n + 1, 'is_active' => true]);
        }
    }
}
