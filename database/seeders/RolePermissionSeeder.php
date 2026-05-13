<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo Roles
        $roles = [
            ['name' => 'admin',    'display_name' => 'Quản trị viên', 'description' => 'Toàn quyền hệ thống'],
            ['name' => 'manager',  'display_name' => 'Quản lý',       'description' => 'Quản lý sản phẩm và đơn hàng'],
            ['name' => 'customer', 'display_name' => 'Khách hàng',    'description' => 'Người mua hàng'],
        ];
        DB::table('roles')->insert(array_map(fn($r) => array_merge($r, ['created_at' => now(), 'updated_at' => now()]), $roles));

        // Tạo Permissions
        $groups = [
            'banners'    => ['view', 'create', 'edit', 'delete'],
            'categories' => ['view', 'create', 'edit', 'delete'],
            'brands'     => ['view', 'create', 'edit', 'delete'],
            'products'   => ['view', 'create', 'edit', 'delete'],
            'orders'     => ['view', 'update_status', 'delete'],
            'users'      => ['view', 'create', 'edit', 'delete'],
            'roles'      => ['view', 'assign'],
            'posts'      => ['view', 'create', 'edit', 'delete'],
            'promotions' => ['view', 'create', 'edit', 'delete'],
        ];

        $permissions = [];
        foreach ($groups as $group => $actions) {
            foreach ($actions as $action) {
                $permissions[] = [
                    'name'         => "{$group}.{$action}",
                    'display_name' => ucfirst($action) . ' ' . ucfirst($group),
                    'group'        => $group,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }
        }
        DB::table('permissions')->insert($permissions);

        // Gán tất cả quyền cho Admin
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $allPermissionIds = DB::table('permissions')->pluck('id');
        $adminRolePermissions = $allPermissionIds->map(fn($id) => [
            'role_id'       => $adminRoleId,
            'permission_id' => $id,
            'created_at'    => now(),
            'updated_at'    => now(),
        ])->toArray();
        DB::table('role_permissions')->insert($adminRolePermissions);

        // Gán quyền cho Manager: products, orders, categories, brands
        $managerRoleId = DB::table('roles')->where('name', 'manager')->value('id');
        $managerGroups = ['products', 'orders', 'categories', 'brands', 'banners', 'posts', 'promotions'];
        $managerPermissionIds = DB::table('permissions')
            ->whereIn('group', $managerGroups)
            ->pluck('id');
        $managerRolePermissions = $managerPermissionIds->map(fn($id) => [
            'role_id'       => $managerRoleId,
            'permission_id' => $id,
            'created_at'    => now(),
            'updated_at'    => now(),
        ])->toArray();
        DB::table('role_permissions')->insert($managerRolePermissions);
    }
}
