<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'create permissions',
            'edit permissions',
            'delete permissions',
            'view permissions',
            'create users',
            'edit users',
            'delete users',
            'view users',
            'create roles',
            'edit roles',
            'delete roles',
            'view roles',
            'create editor',
            'edit editor',
            'delete editor',
            'view editor',
            'create viewer',
            'edit viewer',
            'delete viewer',
            'view viewer',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }
    }
}
