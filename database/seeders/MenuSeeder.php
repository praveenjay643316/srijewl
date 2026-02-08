<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // User Management main menu
        $userManagement = Menu::create([
            'title' => 'User Management',
            'route' => '#',
            'module' => null,
            'action' => null,
            'order' => 1
        ]);

        // Submenus under User Management
        Menu::create([
            'title' => 'Users',
            'route' => 'users.index',
            'module' => 'User',
            'action' => 'read',
            'parent_id' => $userManagement->id,
            'order' => 1
        ]);

        Menu::create([
            'title' => 'Roles & Permissions',
            'route' => 'roles.index',
            'module' => 'Role',
            'action' => 'read',
            'parent_id' => $userManagement->id,
            'order' => 2
        ]);

        // Categories as a separate main menu
        Menu::create([
            'title' => 'Categories',
            'route' => 'categories.index',
            'module' => 'Category',
            'action' => 'read',
            'parent_id' => null,
            'order' => 2
        ]);
    }
}
