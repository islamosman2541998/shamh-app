<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/** Writes "who did what, when" rows shown in the dashboard's activity log. */
class ActivityLogger
{
    public static function log(string $action, ?Model $subject = null, array $changes = []): ?ActivityLog
    {
        try {
            return ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'subject_label' => $subject ? self::label($subject) : null,
                'changes' => $changes ?: null,
                'ip' => request()?->ip(),
            ]);
        } catch (Throwable) {
            return null; // logging must never break the action being logged
        }
    }

    public static function label(Model $m): string
    {
        foreach (['name', 'title', 'question', 'key', 'email', 'from'] as $attr) {
            $v = $m->getAttribute($attr);
            if ($v !== null && $v !== '') {
                return mb_substr(is_array($v) ? t_field($v) : (string) $v, 0, 190);
            }
        }

        return class_basename($m).' #'.$m->getKey();
    }
}
