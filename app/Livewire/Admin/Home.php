<?php

namespace App\Livewire\Admin;

use App\Models\BookingRequest;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Home extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $canRequests = $user->can('requests.view');

        $stats = $series = $latest = null;
        if ($canRequests) {
            $stats = [
                'new' => BookingRequest::where('status', 'new')->count(),
                'today' => BookingRequest::whereDate('created_at', today())->count(),
                'week' => BookingRequest::where('created_at', '>=', now()->subDays(7))->count(),
                'month' => BookingRequest::where('created_at', '>=', now()->subDays(30))->count(),
            ];
            $byDay = BookingRequest::where('created_at', '>=', today()->subDays(29))
                ->get(['created_at'])->groupBy(fn ($r) => $r->created_at->toDateString())->map->count();
            $series = collect(range(29, 0))->map(fn ($d) => [
                'date' => $day = today()->subDays($d),
                'count' => $byDay[$day->toDateString()] ?? 0,
            ]);
            $latest = BookingRequest::latest('id')->limit(5)->get();
        }

        return view('livewire.admin.home', [
            'canRequests' => $canRequests,
            'stats' => $stats,
            'series' => $series,
            'latest' => $latest,
            'alerts' => $this->alerts($user),
        ])->title(__('admin.nav.home'));
    }

    /** @return list<array{tone:string,text:string,url:?string}> */
    protected function alerts($user): array
    {
        $alerts = [];
        if ($user->can('settings.manage')) {
            if (settings('mail.enabled', true) && ! \App\Support\MailTester::configured()) {
                $alerts[] = ['tone' => 'warn', 'text' => __('admin.mail.env_missing'), 'url' => \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings', ['tab' => 'mail']) : null];
            }
            if (! array_filter((array) settings('mail.recipients', []))) {
                $alerts[] = ['tone' => 'warn', 'text' => __('admin.home.alert_no_recipients'), 'url' => \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings', ['tab' => 'mail']) : null];
            }
            $err = settings('mail.last_error');
            if ($err && Carbon::parse($err['at'] ?? now())->gt(now()->subDays(7))) {
                $alerts[] = ['tone' => 'bad', 'text' => __('admin.home.alert_mail_failed', ['error' => mb_substr($err['message'] ?? '', 0, 140)]), 'url' => \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings', ['tab' => 'mail']) : null];
            }
        }
        if ($user->can('services.manage') || $user->can('pages.edit')) {
            $missing = Service::get(['name'])->filter(fn ($s) => trim((string) $s->getTranslation('name', 'en', false)) === '')->count()
                + Faq::get(['question'])->filter(fn ($f) => trim((string) $f->getTranslation('question', 'en', false)) === '')->count();
            if ($missing && settings('general.english_enabled', true)) {
                $alerts[] = ['tone' => 'info', 'text' => trans_choice('admin.home.alert_missing_en', $missing, ['count' => $missing]), 'url' => null];
            }
        }

        return $alerts;
    }
}
