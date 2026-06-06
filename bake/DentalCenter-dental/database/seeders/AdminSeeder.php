<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //assignRole super-admin
        $role= Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'admin',
        ]);


        // default admin create
        $super_admin = Admin::create([
           'name' => 'Super Admin',
           'email' => 'admin@admin.com',
           'password' => bcrypt('123456'),
        ]);
        // Adding permissions via a role
        $super_admin->assignRole($role);

    }
}
