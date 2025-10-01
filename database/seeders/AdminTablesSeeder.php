<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Encore\Admin\Auth\Database\Menu;
use Encore\Admin\Auth\Database\Permission;
use Encore\Admin\Auth\Database\Role;
use Illuminate\Support\Facades\DB;

class AdminTablesSeeder extends Seeder
{
    public function run()
    {
        // Xóa menu cũ
        Menu::truncate();
        
        Menu::create([
            'parent_id' => 0,
            'order' => 1,
            'title' => 'Dashboard',
            'icon' => 'fa-bar-chart',
            'uri' => '/',
            'permission' => null,
        ]);
        
        $adminMenu = Menu::create([
            'parent_id' => 0,
            'order' => 2,
            'title' => 'Admin',
            'icon' => 'fa-tasks',
            'uri' => '',
            'permission' => null,
        ]);
        
        Menu::create([
            'parent_id' => $adminMenu->id,
            'order' => 3,
            'title' => 'Users',
            'icon' => 'fa-users',
            'uri' => 'auth/users',
            'permission' => null,
        ]);
        
        Menu::create([
            'parent_id' => $adminMenu->id,
            'order' => 4,
            'title' => 'Roles',
            'icon' => 'fa-user',
            'uri' => 'auth/roles',
            'permission' => null,
        ]);
        
        Menu::create([
            'parent_id' => $adminMenu->id,
            'order' => 5,
            'title' => 'Permission',
            'icon' => 'fa-ban',
            'uri' => 'auth/permissions',
            'permission' => null,
        ]);
        
        Menu::create([
            'parent_id' => $adminMenu->id,
            'order' => 6,
            'title' => 'Menu',
            'icon' => 'fa-bars',
            'uri' => 'auth/menu',
            'permission' => null,
        ]);
        
        Menu::create([
            'parent_id' => $adminMenu->id,
            'order' => 7,
            'title' => 'Operation log',
            'icon' => 'fa-history',
            'uri' => 'auth/logs',
            'permission' => null,
        ]);

        // ===== SERVICE GROUP =====
        $serviceMenu = Menu::create([
            'parent_id' => 0,
            'order'     => 2,
            'title'     => 'Services',
            'icon'      => 'fa-scissors',
            'uri'       => '',
        ]);

        Menu::create([
            'parent_id' => $serviceMenu->id,
            'order'     => 1,
            'title'     => 'Service Categories',
            'icon'      => 'fa-folder',
            'uri'       => 'service-categories',
        ]);

        Menu::create([
            'parent_id' => $serviceMenu->id,
            'order'     => 2,
            'title'     => 'Services',
            'icon'      => 'fa-scissors',
            'uri'       => 'services',
        ]);

        // ===== BOOKING GROUP =====
        $bookingMenu = Menu::create([
            'parent_id' => 0,
            'order'     => 3,
            'title'     => 'Bookings',
            'icon'      => 'fa-calendar',
            'uri'       => '',
        ]);

        Menu::create([
            'parent_id' => $bookingMenu->id,
            'order'     => 1,
            'title'     => 'Bookings',
            'icon'      => 'fa-calendar-check-o',
            'uri'       => 'bookings',
        ]);

        Menu::create([
            'parent_id' => $bookingMenu->id,
            'order'     => 2,
            'title'     => 'Invoices',
            'icon'      => 'fa-institution',
            'uri'       => 'invoices',
        ]);

        // ===== PROMOTION GROUP =====
        $promotionMenu = Menu::create([
            'parent_id' => 0,
            'order'     => 4,
            'title'     => 'Promotions Manager',
            'icon'      => 'fa-gift',
            'uri'       => '',
        ]);

        Menu::create([
            'parent_id' => $promotionMenu->id,
            'order'     => 1,
            'title'     => 'Promotions',
            'icon'      => 'fa-tags',
            'uri'       => 'promotions',
        ]);

        Menu::create([
            'parent_id' => $promotionMenu->id,
            'order'     => 1,
            'title'     => 'Promotion User',
            'icon'      => 'fa-dedent',
            'uri'       => 'promotion-user',
        ]);

        // ===== NEWS GROUP =====
        $newsMenu = Menu::create([
            'parent_id' => 0,
            'order'     => 5,
            'title'     => 'News',
            'icon'      => 'fa-newspaper-o',
            'uri'       => '',
        ]);

        Menu::create([
            'parent_id' => $newsMenu->id,
            'order'     => 1,
            'title'     => 'News Categories',
            'icon'      => 'fa-folder-open',
            'uri'       => 'news-categories',
        ]);

        Menu::create([
            'parent_id' => $newsMenu->id,
            'order'     => 2,
            'title'     => 'News',
            'icon'      => 'fa-file-text',
            'uri'       => 'news',
        ]);

        Permission::truncate();
        Permission::insert(
            [
                [
                    'name' => 'All permission',
                    'slug' => '*',
                    'http_method' => '',
                    'http_path' => '*',
                ],
                [
                    'name' => 'Dashboard',
                    'slug' => 'dashboard',
                    'http_method' => 'GET',
                    'http_path' => '/',
                ],
                [
                    'name' => 'Login',
                    'slug' => 'auth.login',
                    'http_method' => '',
                    'http_path' => "/auth/login\r\n/auth/logout",
                ],
                [
                    'name' => 'User setting',
                    'slug' => 'auth.setting',
                    'http_method' => 'GET,PUT',
                    'http_path' => '/auth/setting',
                ],
                [
                    'name' => 'Auth management',
                    'slug' => 'auth.management',
                    'http_method' => '',
                    'http_path' => "/auth/roles\r\n/auth/permissions\r\n/auth/menu\r\n/auth/logs",
                ],
            ]
        );

        Role::truncate();
        Role::insert(
            [
                [
                    'name' => 'Administrator',
                    'slug' => 'administrator',
                ],
                [
                    'name' => 'Audit',
                    'slug' => 'audit',
                ],
                [
                    'name' => 'Finance',
                    'slug' => 'finance',
                ],
                [
                    'name' => 'Sale',
                    'slug' => 'sale',
                ],
                [
                    'name' => 'Support',
                    'slug' => 'support',
                ],
                [
                    'name' => 'Tech',
                    'slug' => 'tech',
                ],
                [
                    'name' => 'CEO',
                    'slug' => 'ceo',
                ],
            ]
        );

        // pivot tables
        DB::table('admin_role_menu')->truncate();
        DB::table('admin_role_menu')->insert(
            [
                [
                    'role_id' => 1,
                    'menu_id' => 2,
                ],
            ]
        );

        DB::table('admin_role_permissions')->truncate();
        DB::table('admin_role_permissions')->insert(
            [
                [
                    'role_id' => 1,
                    'permission_id' => 1,
                ],
                [
                    'role_id' => 3,
                    'permission_id' => 6,
                ],
                [
                    'role_id' => 3,
                    'permission_id' => 8,
                ],
                [
                    'role_id' => 5,
                    'permission_id' => 6,
                ],
                [
                    'role_id' => 5,
                    'permission_id' => 7,
                ],
                [
                    'role_id' => 7,
                    'permission_id' => 9,
                ],
            ]
        );
    }
}
