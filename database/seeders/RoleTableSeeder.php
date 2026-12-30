<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'System Admin',
                'slug' => 'admin',
                'description' => 'Full system administration and access control.',
                'is_system' => true,
            ],
            [
                'name' => 'Support',
                'slug' => 'support',
                'description' => 'Technical support and operational assistance.',
                'is_system' => true,
            ],
            [
                'name' => 'Auditor',
                'slug' => 'auditor',
                'description' => 'Read-only access to operational and financial records.',
                'is_system' => true,
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'Daily property management, tenant invoicing and receipting.',
                'is_system' => true,
            ],
        ];

        foreach ($roles as $data) {
            $role = Role::where('slug', $data['slug'])->first();

            if (!$role && $data['slug'] === 'admin') {
                $role = Role::where('name', 'admin')->first();
            }

            if (!$role && $data['slug'] === 'staff') {
                $role = Role::where('name', 'agent')->first();
            }

            if (!$role && $data['slug'] === 'auditor') {
                $role = Role::where('name', 'buyer')->first();
            }

            $role = $role ?: new Role();

            $role->fill($data);
            $role->save();
        }
    }
}
