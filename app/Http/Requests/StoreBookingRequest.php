<?php

namespace App\Http\Requests;

use App\Models\Service;
use App\Support\Captcha;
use App\Support\Phone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    /** Without JavaScript, send the visitor back to the form on the page they came from. */
    protected function getRedirectUrl(): string
    {
        $page = in_array($this->input('source_page'), ['home', 'about', 'services', 'bride', 'contact'], true) ? $this->input('source_page') : 'contact';

        return \App\Support\Locale::route('site.'.$page, [], $this->input('locale') === 'en' ? 'en' : 'ar')
            .($this->input('type') === 'bride' ? '#bride-form' : '#booking');
    }

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $locale = in_array($this->input('locale'), ['ar', 'en'], true) ? $this->input('locale') : 'ar';
        app()->setLocale($locale); // validation messages in the visitor's language

        $this->merge([
            'locale' => $locale,
            'name' => trim((string) $this->input('name')),
            'phone_normalized' => Phone::normalize($this->input('phone')),
        ]);
    }

    /** Values allowed for an option list in either language. */
    protected function options(string $key): array
    {
        $value = settings('booking.'.$key, []);

        return array_values(array_merge((array) ($value['ar'] ?? []), (array) ($value['en'] ?? [])));
    }

    public function rules(): array
    {
        $bride = $this->input('type') === 'bride';

        return [
            'website' => ['prohibited'], // honeypot
            'type' => ['required', Rule::in(['general', 'bride'])],
            'locale' => ['required', Rule::in(['ar', 'en'])],
            'source_page' => ['nullable', Rule::in(['home', 'about', 'services', 'bride', 'contact'])],
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30'],
            'services' => [$bride ? 'nullable' : 'required', 'array', 'max:20'],
            'services.*' => ['integer', Rule::exists('services', 'id')->where('is_active', true)->where('in_booking_form', true)->whereNull('deleted_at')],
            'day' => ['nullable', 'string', Rule::in($this->options('days'))],
            'time' => ['nullable', 'string', Rule::in($this->options('times'))],
            'wedding_date' => [$bride ? 'required' : 'nullable', 'date', 'after_or_equal:today'],
            'guests' => ['nullable', 'string', Rule::in($this->options('guests'))],
            'extras' => ['nullable', 'array', 'max:10'],
            'extras.*' => ['string', Rule::in($this->options('bride_extras'))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'captcha_token' => ['nullable', 'string', 'max:4000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $v) {
                if ($this->filled('phone') && ! $this->input('phone_normalized')) {
                    $v->errors()->add('phone', __('site.booking.phone_invalid'));
                }
                if (Captcha::enabled() && ! Captcha::verify($this->input('captcha_token'), $this->ip())) {
                    $v->errors()->add('captcha_token', __('site.booking.failed'));
                }
            },
        ];
    }

    /** @return array<string, mixed> attributes ready for BookingRequest::create */
    public function toAttributes(): array
    {
        $ids = array_map('intval', (array) $this->input('services', []));
        $services = Service::whereIn('id', $ids)->get()
            ->sortBy(fn ($s) => array_search($s->id, $ids))
            ->map(fn ($s) => ['id' => $s->id, 'name' => $s->getTranslations('name')])
            ->values()->all();

        return [
            'type' => $this->input('type'),
            'name' => $this->input('name'),
            'phone' => $this->input('phone_normalized'),
            'services' => $services ?: null,
            'day' => $this->input('day'),
            'time' => $this->input('time'),
            'wedding_date' => $this->input('wedding_date'),
            'guests' => $this->input('guests'),
            'extras' => $this->input('extras') ?: null,
            'notes' => $this->input('notes'),
            'locale' => $this->input('locale'),
            'source_page' => $this->input('source_page'),
            'status' => 'new',
            'ip' => $this->ip(),
            'user_agent' => mb_substr((string) $this->userAgent(), 0, 255),
        ];
    }
}
