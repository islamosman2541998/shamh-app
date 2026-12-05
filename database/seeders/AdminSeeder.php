<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** First dashboard account, from ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD in .env (via config/shamh.php). */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('shamh.admin.email');
        $password = config('shamh.admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD missing in .env — no admin user created.');

            return;
        }

        $user = User::withTrashed()->firstOrNew(['email' => $email]);
        $user->fill(['name' => config('shamh.admin.name') ?: 'Admin', 'is_active' => true, 'locale' => 'ar']);
        if (! $user->exists) {
            $user->password = $password;
        }
        $user->deleted_at = null;
        $user->save();
        $user->syncRoles(['super-admin']);
    }
}
