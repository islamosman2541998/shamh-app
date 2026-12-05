<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            RolesSeeder::class,
            AdminSeeder::class,
            ContentSeeder::class,
            ServicesExpansionSeeder::class,
        ]);
    }
}
