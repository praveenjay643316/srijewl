<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Define modules based on MenuSeeder
        $modules = ['User', 'Role', 'Category'];
        $actions = ['read', 'write', 'create', 'delete', 'import', 'export'];

        // Create permissions for each module & action
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'module' => $module,
                    'action' => $action
                ]);
            }
        }

        // Create Admin role and assign all permissions
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $allPermissions = Permission::all();
        foreach ($allPermissions as $p) {
            $admin->permissions()->syncWithoutDetaching([$p->id => ['allowed' => true]]);
        }

        // Create User role (limited permissions can be assigned later)
        $userRole = Role::firstOrCreate(['name' => 'User']);
    }
}
