<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = [
            'create todolist',
            'read todolist',
            'update todolist',
            'delete todolist'
        ];

        foreach ($permissions as $permission) {
            Role::firstOrCreate(['name' => $permission]);
        }
    }
}
