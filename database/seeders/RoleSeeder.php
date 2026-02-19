<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        Permission::firstOrCreate(['name' => 'player-notes.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'roles.manage', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'players.manage', 'guard_name' => 'web']);

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $support = Role::firstOrCreate(['name' => 'support', 'guard_name' => 'web']);
        $player = Role::firstOrCreate(['name' => 'player', 'guard_name' => 'web']);

        // Admin: assign roles + create notes + manage players (CRUD)
        $admin->syncPermissions(['player-notes.create', 'roles.manage', 'players.manage']);

        // Support: create notes only (view players but no CRUD)
        $support->syncPermissions(['player-notes.create']);

        // Player: no permissions (view only)
        $player->syncPermissions([]);
    }
}
