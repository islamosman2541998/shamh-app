<?php

namespace App\Livewire\Admin\Settings;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\WithToast;
use App\Models\Redirect;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use App\Support\MailTester;
use App\Support\PageCache;
use App\Support\Phone;
use Database\Seeders\SettingsSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission, WithFileUploads, WithToast;

    public const TABS = ['general', 'contact', 'booking', 'site-design', 'admin-design', 'login', 'mail', 'seo', 'sitemap', 'performance'];

    /** Booking form option lists edited one item per line, per language. */
    public const BOOKING_LISTS = ['days', 'times', 'guests', 'bride_extras'];

    /** Setting groups edited on each tab ("seo.robots" lives on the sitemap tab). */
    protected const GROUPS = [
        'general' => ['general'], 'contact' => ['contact'], 'booking' => [], 'site-design' => ['design'], 'admin-design' => ['admin'],
        'login' => ['login'], 'mail' => ['mail', 'spam'], 'seo' => ['seo'], 'sitemap' => [], 'performance' => ['performance'],
    ];

    /** Image settings: upload key => setting key. */
    public const IMAGES = [
        'design_logo_light' => 'design.logo_light', 'design_logo_dark' => 'design.logo_dark', 'design_favicon' => 'design.favicon',
        'design_og_default' => 'design.og_default', 'admin_logo' => 'admin.logo', 'login_image' => 'login.image', 'login_logo' => 'login.logo',
    ];

    public const COLORS = ['color_taupe', 'color_taupe_dark', 'color_deep', 'color_cream', 'color_sand', 'color_gold', 'color_ink'];

    public const FONTS = ['tajawal' => 'Tajawal', 'cairo' => 'Cairo', 'almarai' => 'Almarai', 'ibm-plex-sans-arabic' => 'IBM Plex Sans Arabic'];

    public const RESERVED_PATHS = ['dashboard', 'dashboard-language', 'en', 'booking', 'about', 'services', 'bride', 'contact', 'logout', 'storage', 'build', 'livewire', 'sitemap', 'robots', 'up', 'fonts', 'images', 'vendor'];

    public const BUSINESS_TYPES = ['DaySpa', 'BeautySalon', 'HealthAndBeautyBusiness'];

    public const TIMEZONES = ['Asia/Riyadh', 'Asia/Kuwait', 'Asia/Bahrain', 'Asia/Qatar', 'Asia/Dubai', 'Asia/Muscat', 'Africa/Cairo', 'UTC'];

    #[Url]
    public string $tab = 'general';

    public array $s = [];

    public array $files = [];

    public array $lists = [];

    public string $testTo = '';

    public array $redirect = ['from' => '', 'to' => '', 'code' => 301];

    public function mount(?string $tab = null): void
    {
        $this->ensureCan('settings.manage');
        $this->tab = in_array($tab ?? $this->tab, self::TABS, true) ? ($tab ?? $this->tab) : 'general';
        $this->load();
        $this->testTo = (string) (settings('mail.recipients')[0] ?? auth()->user()->email);
    }

    protected function load(): void
    {
        $defaults = SettingsSeeder::defaults();
        $s = [];
        foreach ($defaults as $key => $default) {
            [$g, $k] = explode('.', $key, 2);
            $s[$g][$k] = settings($key, $default);
            if (is_array($default) && array_keys($default) === ['ar', 'en']) {
                $s[$g][$k] = (is_array($s[$g][$k]) ? $s[$g][$k] : []) + ['ar' => '', 'en' => ''];
            }
        }
        $s['seo']['business'] = (array) ($s['seo']['business'] ?? []) + $defaults['seo.business'];
        foreach (['name', 'address'] as $k) {
            $s['seo']['business'][$k] = (array) ($s['seo']['business'][$k] ?? []) + ['ar' => '', 'en' => ''];
        }
        $s['mail']['recipients'] = array_values((array) ($s['mail']['recipients'] ?? []));
        $this->s = $s;

        foreach (self::BOOKING_LISTS as $list) {
            $v = (array) settings('booking.'.$list, $defaults['booking.'.$list]);
            $this->lists[$list] = ['ar' => implode("\n", (array) ($v['ar'] ?? [])), 'en' => implode("\n", (array) ($v['en'] ?? []))];
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, self::TABS, true)) {
            $this->tab = $tab;
            $this->resetValidation();
        }
    }

    // --------------------------------------------------------------- rules

    protected function rulesFor(string $tab): array
    {
        $t = fn (string $p, int $max = 200, bool $req = false) => ["s.$p.ar" => [$req ? 'required' : 'nullable', 'string', "max:$max"], "s.$p.en" => ['nullable', 'string', "max:$max"]];
        $img = fn (string $key) => ["files.$key" => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']];
        $color = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];
        $bool = ['boolean'];

        return match ($tab) {
            'general' => [...$t('general.site_name', 60, true), ...$t('general.tagline', 120), ...$t('general.footer_text', 300), ...$t('general.maintenance_message', 500),
                's.general.english_enabled' => $bool, 's.general.maintenance' => $bool,
                's.general.timezone' => ['required', Rule::in(self::TIMEZONES)]],
            'contact' => [
                's.contact.whatsapp' => ['required', 'string', 'max:30'], 's.contact.phone' => ['nullable', 'string', 'max:30'],
                's.contact.snapchat' => ['nullable', 'string', 'max:60', 'regex:/^[\w.\-]*$/'], 's.contact.instagram' => ['nullable', 'string', 'max:60', 'regex:/^[\w.\-]*$/'],
                's.contact.tiktok' => ['nullable', 'string', 'max:60', 'regex:/^@?[\w.\-]*$/'],
                ...$t('contact.address', 200, true), ...$t('contact.hours', 300), ...$t('contact.wa_message', 300, true),
                's.contact.map_url' => ['nullable', 'url', 'max:1000'],
                's.contact.map_embed' => ['nullable', 'url', 'max:2000', 'regex:~^https://(www\.)?(google\.[a-z.]+/maps|maps\.google\.[a-z.]+)/~i'],
            ],
            'site-design' => [...array_combine(array_map(fn ($c) => "s.design.$c", self::COLORS), array_fill(0, count(self::COLORS), $color)),
                's.design.font' => ['required', Rule::in(array_keys(self::FONTS))], ...$t('design.copyright', 200),
                's.design.animations' => $bool, 's.design.hero_motion' => $bool, 's.design.wa_fab' => $bool, 's.design.hero_info' => $bool,
                ...$img('design_logo_light'), ...$img('design_logo_dark'), ...$img('design_favicon'), ...$img('design_og_default')],
            'admin-design' => ['s.admin.theme' => ['required', Rule::in(['light', 'dark', 'system'])], 's.admin.primary' => $color, 's.admin.sidebar_compact' => $bool, ...$img('admin_logo')],
            'login' => [
                's.login.path' => ['required', 'string', 'min:3', 'max:40', 'regex:/^[a-z0-9][a-z0-9\-]*$/', Rule::notIn(self::RESERVED_PATHS)],
                ...$t('login.title', 120, true), ...$t('login.subtitle', 300), 's.login.primary' => $color,
                's.login.remember' => $bool, 's.login.forgot' => $bool, 's.login.lang_switch' => $bool,
                's.login.max_attempts' => ['required', 'integer', 'min:1', 'max:20'], 's.login.lockout_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
                ...$img('login_image'), ...$img('login_logo'),
            ],
            'mail' => [
                's.mail.recipients' => ['array', 'max:10'], 's.mail.recipients.*' => ['required', 'email:rfc', 'max:190'],
                's.mail.enabled' => $bool, 's.mail.notify_general' => $bool, 's.mail.notify_bride' => $bool,
                's.spam.captcha' => ['required', Rule::in(['off', 'recaptcha', 'turnstile'])],
                's.spam.site_key' => ['nullable', 'string', 'max:200', 'required_unless:s.spam.captcha,off'],
                's.spam.secret_key' => ['nullable', 'string', 'max:200', 'required_unless:s.spam.captcha,off'],
            ],
            'seo' => [
                's.seo.title_pattern' => ['required', 'string', 'max:80', 'regex:/\{page\}/'], ...$t('seo.description', 300),
                's.seo.google_verification' => ['nullable', 'string', 'max:120', 'regex:/^[\w\-]*$/'], 's.seo.bing_verification' => ['nullable', 'string', 'max:120', 'regex:/^[\w\-]*$/'],
                's.seo.ga4' => ['nullable', 'regex:/^G-[A-Z0-9]{4,20}$/i'], 's.seo.gtm' => ['nullable', 'regex:/^GTM-[A-Z0-9]{4,20}$/i'], 's.seo.snap_pixel' => ['nullable', 'regex:/^[a-f0-9\-]{8,64}$/i'],
                's.seo.ga4_on' => $bool, 's.seo.gtm_on' => $bool, 's.seo.snap_on' => $bool,
                ...$t('seo.business.name', 120, true), ...$t('seo.business.address', 200),
                's.seo.business.type' => ['required', Rule::in(self::BUSINESS_TYPES)], 's.seo.business.phone' => ['nullable', 'string', 'max:30'],
                's.seo.business.city' => ['nullable', 'string', 'max:80'], 's.seo.business.country' => ['nullable', 'string', 'size:2'],
                's.seo.business.lat' => ['nullable', 'numeric', 'between:-90,90'], 's.seo.business.lng' => ['nullable', 'numeric', 'between:-180,180'],
                's.seo.business.hours' => ['nullable', 'string', 'max:200'],
            ],
            'sitemap' => ['s.seo.robots' => ['required', 'string', 'max:5000']],
            'booking' => collect(self::BOOKING_LISTS)->flatMap(fn ($l) => ["lists.$l.ar" => ['required', 'string', 'max:1000'], "lists.$l.en" => ['nullable', 'string', 'max:1000']])->all(),
            'performance' => ['s.performance.page_cache' => $bool, 's.performance.image_quality' => ['required', 'integer', 'min:50', 'max:95']],
            default => [],
        };
    }

    protected function prepare(string $tab): void
    {
        if ($tab === 'contact') {
            foreach (['whatsapp', 'phone'] as $k) {
                $raw = (string) ($this->s['contact'][$k] ?? '');
                $this->s['contact'][$k] = Phone::normalize($raw) ?? $raw;
            }
            $embed = trim((string) ($this->s['contact']['map_embed'] ?? ''));
            if (preg_match('~src=["\']([^"\']+)["\']~i', $embed, $m)) {
                $embed = html_entity_decode($m[1]);
            }
            $this->s['contact']['map_embed'] = $embed;
        }
        if ($tab === 'mail') {
            $this->s['mail']['recipients'] = array_values(array_unique(array_filter(array_map(fn ($e) => strtolower(trim((string) $e)), $this->s['mail']['recipients'] ?? []))));
        }
        if ($tab === 'login') {
            $this->s['login']['path'] = strtolower(trim((string) $this->s['login']['path']));
        }
    }

    // ---------------------------------------------------------------- save

    public function save(string $tab): void
    {
        $this->ensureCan('settings.manage');
        abort_unless(in_array($tab, self::TABS, true), 404);
        $this->prepare($tab);
        $this->validate($this->rulesFor($tab), [], $this->attributeNames());

        $values = [];
        $known = SettingsSeeder::defaults();
        foreach (self::GROUPS[$tab] as $group) {
            foreach ($this->s[$group] ?? [] as $key => $value) {
                if (! array_key_exists("$group.$key", $known)) {
                    continue; // never store keys the client invented
                }
                if ("$group.$key" === 'seo.robots' || "$group.$key" === 'mail.last_error' || "$group.$key" === 'seo.sitemap_generated_at' || isset(array_flip(self::IMAGES)["$group.$key"])) {
                    continue;
                }
                $values["$group.$key"] = $value;
            }
        }
        if ($tab === 'booking') {
            foreach (self::BOOKING_LISTS as $list) {
                $split = fn ($text) => array_values(array_slice(array_filter(array_map(fn ($l) => mb_substr(trim($l), 0, 40), preg_split('/\R/u', (string) $text))), 0, 12));
                $values['booking.'.$list] = ['ar' => $split($this->lists[$list]['ar'] ?? ''), 'en' => $split($this->lists[$list]['en'] ?? '')];
            }
        }
        if ($tab === 'sitemap') {
            $values['seo.robots'] = str_replace("\r\n", "\n", (string) $this->s['seo']['robots']);
        }
        foreach (['login.max_attempts', 'login.lockout_minutes', 'performance.image_quality'] as $intKey) {
            if (array_key_exists($intKey, $values)) {
                $values[$intKey] = (int) $values[$intKey];
            }
        }

        foreach (self::IMAGES as $upload => $settingKey) {
            if (! empty($this->files[$upload]) && str_starts_with($settingKey, $this->groupPrefixFor($tab))) {
                $old = settings($settingKey);
                $values[$settingKey] = ImageStore::store($this->files[$upload], 'settings');
                if ($old && ! str_starts_with($old, 'images/')) {
                    ImageStore::delete($old);
                }
            }
        }

        settings()->setMany($values);
        ActivityLogger::log('settings.update', null, ['tab' => $tab]);
        $this->files = [];
        $this->load();
        $this->dispatch('saved');
        $this->toast('success', __('admin.toast.saved'));
    }

    protected function groupPrefixFor(string $tab): string
    {
        return ['site-design' => 'design.', 'admin-design' => 'admin.', 'login' => 'login.'][$tab] ?? '__none__';
    }

    public function removeImage(string $upload): void
    {
        $this->ensureCan('settings.manage');
        $key = self::IMAGES[$upload] ?? abort(404);
        $default = SettingsSeeder::defaults()[$key] ?? null;
        $old = settings($key);
        if ($old && $old !== $default && ! str_starts_with($old, 'images/')) {
            ImageStore::delete($old);
        }
        settings()->set($key, $default);
        unset($this->files[$upload]);
        $this->load();
        $this->toast('success', __('admin.settings.image_reset'));
    }

    protected function attributeNames(): array
    {
        return [
            's.contact.whatsapp' => __('admin.settings.f.whatsapp'), 's.contact.map_embed' => __('admin.settings.f.map_embed'),
            's.login.path' => __('admin.settings.f.login_path'), 's.mail.recipients.*' => __('admin.settings.f.recipient'),
            's.seo.title_pattern' => __('admin.settings.f.title_pattern'), 's.seo.ga4' => 'GA4', 's.seo.gtm' => 'GTM',
        ];
    }

    // ------------------------------------------------------------- actions

    public function resetColors(): void
    {
        $d = SettingsSeeder::defaults();
        foreach (self::COLORS as $c) {
            $this->s['design'][$c] = $d["design.$c"];
        }
        $this->toast('info', __('admin.settings.colors_reset'));
    }

    public function addRecipient(): void
    {
        $this->s['mail']['recipients'][] = '';
    }

    public function removeRecipient(int $i): void
    {
        unset($this->s['mail']['recipients'][$i]);
        $this->s['mail']['recipients'] = array_values($this->s['mail']['recipients']);
    }

    public function sendTest(): void
    {
        $this->ensureCan('settings.manage');
        $this->validate(['testTo' => ['required', 'email:rfc']], [], ['testTo' => __('admin.settings.f.test_to')]);
        $res = MailTester::send($this->testTo);
        if ($res['ok']) {
            $this->toast('success', __('admin.mail.test_sent', ['email' => $this->testTo]));
        } else {
            $this->toast('error', $res['error'] === 'env_missing' ? __('admin.mail.env_missing') : __('admin.mail.test_failed', ['error' => mb_substr($res['error'], 0, 200)]));
        }
    }

    public function resetRobots(): void
    {
        $this->s['seo']['robots'] = SettingsSeeder::defaults()['seo.robots'];
    }

    public function regenerateSitemap(): void
    {
        $this->ensureCan('settings.manage');
        Cache::forget('sitemap.xml');
        settings()->set('seo.sitemap_generated_at', now()->toIso8601String());
        $this->load();
        $this->toast('success', __('admin.settings.sitemap_regenerated'));
    }

    public function addRedirect(): void
    {
        $this->ensureCan('settings.manage');
        $from = rtrim(rawurldecode(trim((string) $this->redirect['from'])), '/');
        $this->redirect['from'] = $from;
        $this->redirect['to'] = trim((string) $this->redirect['to']);
        $login = '/'.settings('login.path', 'admin');
        $this->validate([
            'redirect.from' => ['required', 'string', 'max:255', 'regex:~^/[^\s?#]+$~', Rule::unique('redirects', 'from'), Rule::notIn(['/dashboard', '/booking', $login]),
                function ($attr, $value, $fail) use ($login) {
                    if (str_starts_with($value, '/dashboard/') || str_starts_with($value, $login.'/')) {
                        $fail(__('admin.settings.redirect_reserved'));
                    }
                }],
            'redirect.to' => ['required', 'string', 'max:500', 'regex:~^(/[^\s]*|https?://[^\s]+)$~', 'different:redirect.from',
                function ($attr, $value, $fail) use ($from) {
                    // /a → /b while /b → /a already exists would loop forever.
                    if (Redirect::where('from', rtrim(rawurldecode($value), '/'))->where('to', $from)->exists()) {
                        $fail(__('admin.settings.redirect_loop'));
                    }
                }],
            'redirect.code' => ['required', Rule::in([301, 302])],
        ], [], ['redirect.from' => __('admin.settings.f.redirect_from'), 'redirect.to' => __('admin.settings.f.redirect_to')]);

        $r = Redirect::create($this->redirect + ['is_active' => true]);
        ActivityLogger::log('create', $r);
        $this->redirect = ['from' => '', 'to' => '', 'code' => 301];
        $this->toast('success', __('admin.toast.created'));
    }

    public function toggleRedirect(int $id): void
    {
        $this->ensureCan('settings.manage');
        $r = Redirect::findOrFail($id);
        $r->update(['is_active' => ! $r->is_active]);
    }

    public function deleteRedirect(int $id): void
    {
        $this->ensureCan('settings.manage');
        $r = Redirect::findOrFail($id);
        $r->delete();
        ActivityLogger::log('delete', $r);
        $this->toast('success', __('admin.toast.deleted'));
    }

    public function clearCache(): void
    {
        $this->ensureCan('settings.manage');
        PageCache::flush();
        Cache::forget('sitemap.xml');
        Cache::forget('redirects.map');
        settings()->flush();
        $this->toast('success', __('admin.settings.cache_cleared'));
    }

    public function render(): View
    {
        return view('livewire.admin.settings.index', [
            'redirects' => $this->tab === 'sitemap' ? Redirect::latest('id')->get() : collect(),
            'mailConfigured' => MailTester::configured(),
        ])->title(__('admin.nav.settings'));
    }
}
