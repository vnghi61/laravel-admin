<?php

namespace database\seeders;

use Illuminate\Support\Facades\DB;
use Encore\Admin\Auth\Database\Administrator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create default Supper Admin
        Administrator::query()->truncate();
        $admin = new Administrator;
        $admin->username = config('admin.admin_default.username');

        $password = config('admin.admin_default.password');
        if (! str_starts_with($password, '$2y$')) {
            $password = Hash::make(config('admin.admin_default.password'));
        }
        $admin->password = $password;

        $admin->name = config('admin.admin_default.name');
        $admin->save();
        // Add role Admin to Super Admin
        DB::table('admin_role_users')->truncate();
        DB::table('admin_role_users')->insert(
            [
                [
                    'role_id' => 1,
                    'user_id' => 1,
                ],
            ]
        );
    }
}
