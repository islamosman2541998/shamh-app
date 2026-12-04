<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesSeeder extends Seeder
{
    /** Permission groups shown in the roles screen. */
    public const PERMISSIONS = [
        'dashboard' => ['dashboard.view'],
        'requests' => ['requests.view', 'requests.update', 'requests.delete', 'requests.export'],
        'content' => ['pages.edit', 'services.manage', 'faqs.manage', 'gallery.manage', 'menus.manage'],
        'system' => ['settings.manage', 'users.manage', 'roles.manage', 'logs.view', 'trash.manage'],
    ];

    public const ROLES = [
        'super-admin' => '*',
        'editor' => ['dashboard.view', 'pages.edit', 'services.manage', 'faqs.manage', 'gallery.manage', 'menus.manage'],
        'reception' => ['dashboard.view', 'requests.view', 'requests.update', 'requests.export'],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $all = collect(self::PERMISSIONS)->flatten()->each(fn ($p) => Permission::findOrCreate($p, 'web'));

        foreach (self::ROLES as $name => $perms) {
            Role::findOrCreate($name, 'web')->syncPermissions($perms === '*' ? $all->all() : $perms);
        }
    }
}
