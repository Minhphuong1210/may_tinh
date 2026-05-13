<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Admin',
                'email'    => 'admin@webmaytinh.vn',
                'phone'    => '0901234567',
                'password' => Hash::make('password'),
                'status'   => 1,
            ],
            [
                'name'     => 'Manager',
                'email'    => 'manager@webmaytinh.vn',
                'phone'    => '0901234568',
                'password' => Hash::make('password'),
                'status'   => 1,
            ],
            [
                'name'     => 'Nguyễn Văn A',
                'email'    => 'customer1@gmail.com',
                'phone'    => '0912345678',
                'password' => Hash::make('password'),
                'status'   => 1,
            ],
            [
                'name'     => 'Trần Thị B',
                'email'    => 'customer2@gmail.com',
                'phone'    => '0923456789',
                'password' => Hash::make('password'),
                'status'   => 1,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert(array_merge($user, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Gán role
        $adminId   = DB::table('users')->where('email', 'admin@webmaytinh.vn')->value('id');
        $managerId = DB::table('users')->where('email', 'manager@webmaytinh.vn')->value('id');

        $adminRoleId   = DB::table('roles')->where('name', 'admin')->value('id');
        $managerRoleId = DB::table('roles')->where('name', 'manager')->value('id');
        $customerRoleId = DB::table('roles')->where('name', 'customer')->value('id');

        $customerIds = DB::table('users')
            ->whereIn('email', ['customer1@gmail.com', 'customer2@gmail.com'])
            ->pluck('id');

        DB::table('user_roles')->insert([
            ['user_id' => $adminId,   'role_id' => $adminRoleId,   'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $managerId, 'role_id' => $managerRoleId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        foreach ($customerIds as $cId) {
            DB::table('user_roles')->insert([
                'user_id'    => $cId,
                'role_id'    => $customerRoleId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
