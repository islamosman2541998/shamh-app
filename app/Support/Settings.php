<?php

namespace App\Support;

use App\Events\SiteContentChanged;
use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Key/value settings stored as JSON, addressed as "group.key".
 * All rows are cached forever under one key and flushed on every write.
 */
class Settings
{
    public const CACHE_KEY = 'settings.all';

    /** Stored encrypted (database and cache only ever hold the ciphertext). */
    public const ENCRYPTED = ['spam.secret_key'];

    /** @var array<string, mixed>|null */
    protected ?array $items = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $items = $this->all();

        if (array_key_exists($key, $items)) {
            return self::reveal($key, $items[$key]) ?? $default;
        }

        return $default;
    }

    public function set(string $key, mixed $value): void
    {
        $this->setMany([$key => $value]);
    }

    /** Store without telling the site its content changed (e.g. internal status like mail.last_error). */
    public function setQuietly(string $key, mixed $value): void
    {
        $this->setMany([$key => $value], false);
    }

    /** @param array<string, mixed> $values */
    public function setMany(array $values, bool $notify = true): void
    {
        foreach ($values as $key => $value) {
            [$group, $name] = $this->split($key);
            if (in_array($key, self::ENCRYPTED, true) && is_string($value) && $value !== '') {
                $value = ['enc' => \Illuminate\Support\Facades\Crypt::encryptString($value)];
            }
            Setting::updateOrCreate(['group' => $group, 'key' => $name], ['value' => $value]);
        }

        $this->flush();

        // Routes depend on these (login path, password reset): drop a cached route table.
        if (array_intersect(array_keys($values), ['login.path', 'login.forgot']) && app()->routesAreCached()) {
            \Illuminate\Support\Facades\Artisan::call('route:clear');
        }

        if ($notify) {
            SiteContentChanged::dispatch('settings');
        }
    }

    /** @return array<string, mixed> keys without the group prefix */
    public function group(string $group): array
    {
        $out = [];
        foreach ($this->all() as $key => $value) {
            if (str_starts_with($key, $group.'.')) {
                $out[substr($key, strlen($group) + 1)] = self::reveal($key, $value);
            }
        }

        return $out;
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        if ($this->items !== null) {
            return $this->items;
        }

        try {
            return $this->items = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()
                ->get(['group', 'key', 'value'])
                ->mapWithKeys(fn (Setting $s) => [$s->group.'.'.$s->key => $s->value])
                ->all());
        } catch (Throwable) {
            // Database not migrated yet (fresh install, artisan commands): behave as empty.
            return [];
        }
    }

    protected static function reveal(string $key, mixed $value): mixed
    {
        if (in_array($key, self::ENCRYPTED, true) && is_array($value) && isset($value['enc'])) {
            try {
                return \Illuminate\Support\Facades\Crypt::decryptString($value['enc']);
            } catch (Throwable) {
                return '';
            }
        }

        return $value;
    }

    public function flush(): void
    {
        $this->items = null;
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array{0:string,1:string} */
    protected function split(string $key): array
    {
        $parts = explode('.', $key, 2);
        if (count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
            throw new \InvalidArgumentException("Setting key must look like group.key, got [$key].");
        }

        return $parts;
    }
}
