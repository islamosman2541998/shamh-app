<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** First dashboard account, from ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD in .env. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD missing in .env — no admin user created.');

            return;
        }

        $user = User::withTrashed()->firstOrNew(['email' => $email]);
        $user->fill(['name' => env('ADMIN_NAME', 'Admin'), 'is_active' => true, 'locale' => 'ar']);
        if (! $user->exists) {
            $user->password = $password;
        }
        $user->deleted_at = null;
        $user->save();
        $user->syncRoles(['super-admin']);
    }
}
