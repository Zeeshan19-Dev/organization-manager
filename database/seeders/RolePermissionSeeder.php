<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'manage_organizations',
            'manage_contacts',
            'view_contacts',
            'manage_notes',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::create(['name' => Organization::ROLE_ADMIN]);
        $memberRole = Role::create(['name' => Organization::ROLE_MEMBER]);

        // Assign permissions to Admin role
        $adminRole->givePermissionTo($permissions);

        // Assign permissions to Member role
        $memberRole->givePermissionTo(['view_contacts', 'manage_notes']);
    }
}
