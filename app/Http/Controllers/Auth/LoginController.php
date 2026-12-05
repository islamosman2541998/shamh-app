<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('admin.home');
        }

        return view('auth.login');
    }

    public function attempt(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'max:190'],
        ]);

        $key = Str::lower($data['email']).'|'.$request->ip();
        $ipKey = 'login-ip|'.$request->ip();
        $max = max(1, (int) settings('login.max_attempts', 5));

        // Per email+IP, and per IP across all emails (stops password spraying).
        foreach ([[$key, $max], [$ipKey, $max * 4]] as [$k, $limit]) {
            if (RateLimiter::tooManyAttempts($k, $limit)) {
                throw ValidationException::withMessages([
                    'email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($k)]),
                ]);
            }
        }

        $remember = settings('login.remember', true) && $request->boolean('remember');

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $remember)) {
            $decay = max(1, (int) settings('login.lockout_minutes', 15)) * 60;
            RateLimiter::hit($key, $decay);
            RateLimiter::hit($ipKey, $decay);

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        /** @var User $user */
        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();

            throw ValidationException::withMessages(['email' => __('admin.auth.inactive')]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();
        ActivityLogger::log('auth.login', $user);

        return redirect()->intended(route('admin.home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLogger::log('auth.logout', $request->user());
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Language switch on the login page. */
    public function language(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, ['ar', 'en'], true), 404);
        $request->session()->put('admin_locale', $locale);
        $request->user()?->update(['locale' => $locale]);

        return back();
    }
}
