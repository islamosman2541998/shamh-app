<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Throwable;

/** Signs a user out everywhere (database session driver), optionally keeping the current session. */
class Sessions
{
    public static function endFor(int $userId, ?string $keep = null): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }
        try {
            DB::table(config('session.table', 'sessions'))->where('user_id', $userId)
                ->when($keep, fn ($q) => $q->where('id', '!=', $keep))->delete();
        } catch (Throwable) {
            // no sessions table: nothing to end
        }
    }
}
