<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Admin',
                'slug'        => 'admin',
                'permissions' => ['approve_passes', 'user_management', 'roles_management', 'visitor_pass'],
            ],
            [
                'name'        => 'Security',
                'slug'        => 'security',
                'permissions' => ['approve_passes', 'visitor_pass'],
            ],
            [
                'name'        => 'Resident',
                'slug'        => 'resident',
                'permissions' => ['visitor_pass'],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
