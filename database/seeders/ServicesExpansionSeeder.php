<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Hair services, styling & makeup, hair treatments, and the "safe for children from age 5" note.
 *
 * Safe to run on the live site, and to run again: it only adds what is missing.
 * Anything already edited (or deleted) from the dashboard is left as it is.
 *   php artisan db:seed --class=ServicesExpansionSeeder --force
 */
class ServicesExpansionSeeder extends Seeder
{
    private const KIDS = ['ar' => 'آمن للأطفال من عمر 5 سنوات', 'en' => 'Safe for children from age 5'];

    /** Placeholder photos (no faces) until the centre's own are uploaded. */
    private const IMG = [
        'hair' => '1734111719430-fe4a3973f8af',
        'styling-makeup' => '1596462502278-27bfdc403348',
        'hair-treatments' => '1602928298849-325cec8771c0',
    ];

    /** Shown as chips in the booking form. */
    private const IN_FORM = ['blowdry-straight', 'evening-makeup', 'protein-treatment'];

    public function run(): void
    {
        DB::transaction(function () {
            $this->catalog();
            $this->kids();
        });
    }

    private static function t(string $ar, string $en): array
    {
        return ['ar' => $ar, 'en' => $en];
    }

    private function catalog(): void
    {
        $t = fn ($ar, $en) => self::t($ar, $en);

        $cats = [
            'hair' => [
                'name' => $t('خدمات الشعر', 'Hair services'), 'subtitle' => $t('قص واستشوار', 'Cuts & blow-dry'),
                'services' => [
                    ['hair-trim', $t('قص الأطراف', 'Trim'), $t('تنظيف الأطراف المتقصفة مع الحفاظ على الطول.', 'Tidying split ends while keeping the length.')],
                    ['layered-cut', $t('قص طبقات (ليرز)', 'Layered cut'), $t('طبقات تمنح الشعر حركة وكثافة.', 'Layers that give your hair movement and body.')],
                    ['short-cut', $t('قص قصير وبوب', 'Short & bob cuts'), $t('قصّات قصيرة وبوب بالشكل الذي يناسب وجهكِ.', 'Short cuts and bobs shaped to suit your face.')],
                    ['fringe-cut', $t('قص غرة', 'Fringe cut'), $t('غرة مستقيمة أو جانبية.', 'A straight or side-swept fringe.')],
                    ['kids-haircut', $t('قص شعر الأطفال', 'Kids\' haircut'), $t('قصّة لطيفة للصغيرات، آمنة للأطفال من عمر 5 سنوات.', 'A gentle cut for young girls, safe for children from age 5.')],
                    ['blowdry-straight', $t('استشوار ناعم', 'Straight blow-dry'), $t('شعر ناعم ولامع بلمسة طبيعية.', 'Smooth, glossy hair with a natural finish.')],
                    ['blowdry-wavy', $t('استشوار ويفي', 'Wavy blow-dry'), $t('تموّجات ناعمة تدوم طوال اليوم.', 'Soft waves that last all day.')],
                    ['blowdry-volume', $t('استشوار بالفرشاة (فوليوم)', 'Volume blow-dry'), $t('حجم وكثافة من الجذور بالفرشاة الدائرية.', 'Lift and volume from the roots with a round brush.')],
                    ['blowdry-iron', $t('استشوار مع مكواة', 'Blow-dry & flat iron'), $t('نعومة تامة مع لمسة المكواة.', 'A sleek finish with the flat iron.')],
                ],
            ],
            'styling-makeup' => [
                'name' => $t('تساريح ومكياج', 'Styling & makeup'), 'subtitle' => $t('لمناسباتكِ', 'For your occasions'),
                'services' => [
                    ['evening-hairstyle', $t('تسريحة سهرة', 'Evening hairstyle'), $t('تسريحة أنيقة لمناسباتكِ.', 'An elegant style for your occasions.')],
                    ['curls-styling', $t('تسريحة كيرلي وويفي', 'Curls & waves'), $t('تموّجات وكيرلي بالشكل الذي تحبينه.', 'Curls and waves the way you like them.')],
                    ['updo', $t('تسريحة رفعة', 'Updo'), $t('رفعة كلاسيكية أو ناعمة.', 'A classic or soft updo.')],
                    ['bridal-hairstyle', $t('تسريحة عروس', 'Bridal hairstyle'), $t('تسريحة ليومكِ الكبير تناسب طرحتكِ وإطلالتكِ.', 'A style for your big day, matched to your veil and look.')],
                    ['soft-makeup', $t('مكياج ناعم', 'Soft makeup'), $t('إطلالة طبيعية خفيفة للنهار.', 'A light, natural daytime look.')],
                    ['evening-makeup', $t('مكياج سهرة', 'Evening makeup'), $t('مكياج كامل يدوم طوال السهرة.', 'A full look that lasts all evening.')],
                    ['bridal-makeup', $t('مكياج عروس', 'Bridal makeup'), $t('مكياج يومكِ الكبير بعناية بكل تفصيلة.', 'Makeup for your big day, with care in every detail.')],
                    ['lashes', $t('تركيب رموش', 'Lash application'), $t('رموش تكمّل إطلالتكِ.', 'Lashes to complete your look.')],
                ],
            ],
            'hair-treatments' => [
                'name' => $t('معالجات الشعر', 'Hair treatments'), 'subtitle' => $t('عناية من الجذور', 'Care from the roots'),
                'services' => [
                    ['protein-treatment', $t('بروتين', 'Protein treatment'), $t('يقلّل الهيشان ويمنح الشعر نعومة ولمعاناً.', 'Tames frizz and leaves hair smooth and glossy.')],
                    ['keratin', $t('كيراتين', 'Keratin'), $t('فرد ونعومة تدوم لفترة.', 'Lasting straightness and smoothness.')],
                    ['hair-botox', $t('بوتوكس الشعر', 'Hair botox'), $t('ترميم عميق للشعر التالف والمتقصف.', 'Deep repair for damaged, brittle hair.')],
                    ['collagen', $t('كولاجين', 'Collagen'), $t('لمعان وكثافة وحيوية للشعر.', 'Shine, body and life for your hair.')],
                    ['moroccan-oil-bath', $t('حمّام زيت مغربي', 'Moroccan oil bath'), $t('زيوت دافئة تغذّي الشعر من الجذور.', 'Warm oils that nourish hair from the roots.')],
                    ['deep-moisture-mask', $t('ماسك ترطيب عميق', 'Deep moisture mask'), $t('ترطيب مكثّف للشعر الجاف.', 'Intense moisture for dry hair.')],
                    ['scalp-treatment', $t('علاج فروة الرأس', 'Scalp treatment'), $t('تنظيف وتغذية لفروة رأس صحية.', 'Cleansing and nourishment for a healthy scalp.')],
                ],
            ],
        ];

        foreach ($cats as $slug => $c) {
            $cat = ServiceCategory::firstOrNew(['slug' => $slug]);
            if (! $cat->exists) {
                $cat->fill([
                    'name' => $c['name'], 'subtitle' => $c['subtitle'], 'display' => 'list',
                    'image' => ContentSeeder::img(self::IMG[$slug], 1000),
                    'is_active' => true, 'show_on_home' => true,
                    'sort' => (int) ServiceCategory::max('sort') + 1,
                ])->save();
            }

            foreach ($c['services'] as $n => [$svcSlug, $name, $short]) {
                // withTrashed: a service deleted from the dashboard stays deleted.
                $service = Service::withTrashed()->firstOrNew(['slug' => $svcSlug]);
                if ($service->exists) {
                    continue;
                }
                $service->fill([
                    'category_id' => $cat->id, 'name' => $name, 'short' => $short,
                    'is_active' => true, 'show_on_home' => false,
                    'in_booking_form' => in_array($svcSlug, self::IN_FORM, true), 'sort' => $n + 1,
                ])->save();
            }
        }
    }

    /** Adds the age note to the kids' services and FAQ, without touching text edited from the dashboard. */
    private function kids(): void
    {
        $mentions = fn (array $rows) => collect($rows)->contains(fn ($r) => str_contains((string) ($r['ar'] ?? ''), '5 سنوات'));

        if ($hammam = Service::where('slug', 'kids-hammam')->first()) {
            $includes = (array) $hammam->includes;
            $tags = (array) $hammam->tags;
            if (! $mentions($includes)) {
                $includes[] = self::KIDS;
            }
            if (! $mentions($tags)) {
                $tags[] = ['ar' => 'من عمر 5 سنوات', 'en' => 'From age 5'];
            }
            $hammam->update(['includes' => $includes, 'tags' => $tags]);
        }

        $this->replaceIfUnchanged(
            Service::where('slug', 'kids-nails')->first(), 'short',
            'عناية لطيفة بأظافر الصغيرات.',
            self::t('عناية لطيفة بأظافر الصغيرات، آمنة للأطفال من عمر 5 سنوات.', 'Gentle nail care for young girls, safe for children from age 5.'),
        );

        $this->replaceIfUnchanged(
            Faq::where('question->ar', 'هل توجد خدمات للأطفال؟')->first(), 'answer',
            'نعم، لدينا حمّام مخصّص للصغيرات وعناية بأظافر الأطفال، ويمكن حجزها مع جلستكِ.',
            self::t(
                'نعم، لدينا حمّام مخصّص للصغيرات، وقص شعر وعناية بأظافر الأطفال، وكلها آمنة للأطفال من عمر 5 سنوات، ويمكن حجزها مع جلستكِ.',
                'Yes, we have a hammam for young girls, kids\' haircuts and nail care, all safe for children from age 5, which you can book with your session.',
            ),
        );
    }

    /** Swap in the new text only while the field still holds the original seeded Arabic. */
    private function replaceIfUnchanged(?object $model, string $field, string $original, array $new): void
    {
        if ($model && $model->getTranslation($field, 'ar', false) === $original) {
            $model->update([$field => $new]);
        }
    }
}
