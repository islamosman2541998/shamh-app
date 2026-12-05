<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** A user switched off in the dashboard loses access immediately, even mid-session. */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            // Livewire action requests (/livewire/update) get a plain 403, not a redirect.
            if ($request->hasHeader('X-Livewire') || \Livewire\Livewire::isLivewireRequest()) {
                abort(403);
            }
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => __('admin.auth.inactive')]);
        }

        return $next($request);
    }
}
