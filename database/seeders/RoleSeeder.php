<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seed các Role thực tế theo yêu cầu nghiệp vụ:
 *
 * - admin            : Toàn quyền
 * - quan_ly_kho      : Chỉ xem + sửa stock sản phẩm
 * - nhan_vien_don_hang: Chỉ xem + cập nhật trạng thái đơn hàng
 * - quan_ly_noi_dung : Quản lý bài viết, banner, khuyến mãi
 * - quan_ly_san_pham : Toàn quyền sản phẩm, danh mục, thương hiệu
 *
 * Chạy RIÊNG lẻ (sau RolePermissionSeeder đã tạo permissions):
 *   php artisan db:seed --class=RoleSeeder
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Xoá dữ liệu cũ để tránh trùng
        DB::table('role_permissions')->delete();
        DB::table('user_roles')->delete();
        DB::table('roles')->delete();

        // ---- Định nghĩa các role ----
        $roles = [
            [
                'name'         => 'admin',
                'display_name' => 'Quản Trị Viên',
                'description'  => 'Toàn quyền hệ thống. Bypass tất cả kiểm tra permission.',
            ],
            [
                'name'         => 'quan_ly_kho',
                'display_name' => 'Quản Lý Kho',
                'description'  => 'Xem danh sách sản phẩm và cập nhật số lượng tồn kho.',
            ],
            [
                'name'         => 'nhan_vien_don_hang',
                'display_name' => 'Nhân Viên Đơn Hàng',
                'description'  => 'Xem đơn hàng và cập nhật trạng thái giao hàng.',
            ],
            [
                'name'         => 'quan_ly_noi_dung',
                'display_name' => 'Quản Lý Nội Dung',
                'description'  => 'Quản lý bài viết, banner và mã khuyến mãi.',
            ],
            [
                'name'         => 'quan_ly_san_pham',
                'display_name' => 'Quản Lý Sản Phẩm',
                'description'  => 'Toàn quyền sản phẩm, danh mục, thương hiệu, thuộc tính.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->insert(array_merge($role, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ---- Lấy IDs ----
        $getId = fn(string $col, string $val, string $table) => DB::table($table)->where($col, $val)->value('id');

        $adminId         = $getId('name', 'admin',              'roles');
        $khoId           = $getId('name', 'quan_ly_kho',        'roles');
        $donHangId       = $getId('name', 'nhan_vien_don_hang', 'roles');
        $noiDungId       = $getId('name', 'quan_ly_noi_dung',  'roles');
        $sanPhamId       = $getId('name', 'quan_ly_san_pham',  'roles');

        $getPermId = fn(string $name) => $getId('name', $name, 'permissions');

        // ---- Gán quyền Admin: TẤT CẢ ----
        $allPerms = DB::table('permissions')->pluck('id');
        foreach ($allPerms as $pid) {
            DB::table('role_permissions')->insert([
                'role_id'       => $adminId,
                'permission_id' => $pid,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        // ---- Gán quyền Quản Lý Kho ----
        // Chỉ xem và sửa products (edit để cập nhật stock), xem categories
        $khoPerms = [
            'products.view',
            'products.edit',      // chỉ để cập nhật số lượng
            'categories.view',
            'brands.view',
        ];
        foreach ($khoPerms as $perm) {
            $pid = $getPermId($perm);
            if ($pid) {
                DB::table('role_permissions')->insert([
                    'role_id'       => $khoId,
                    'permission_id' => $pid,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }

        // ---- Gán quyền Nhân Viên Đơn Hàng ----
        // Chỉ xem + cập nhật trạng thái đơn hàng
        $donHangPerms = [
            'orders.view',
            'orders.update_status',
        ];
        foreach ($donHangPerms as $perm) {
            $pid = $getPermId($perm);
            if ($pid) {
                DB::table('role_permissions')->insert([
                    'role_id'       => $donHangId,
                    'permission_id' => $pid,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }

        // ---- Gán quyền Quản Lý Nội Dung ----
        $noiDungPerms = [
            'banners.view', 'banners.create', 'banners.edit', 'banners.delete',
            'posts.view',   'posts.create',   'posts.edit',   'posts.delete',
            'promotions.view', 'promotions.create', 'promotions.edit', 'promotions.delete',
        ];
        foreach ($noiDungPerms as $perm) {
            $pid = $getPermId($perm);
            if ($pid) {
                DB::table('role_permissions')->insert([
                    'role_id'       => $noiDungId,
                    'permission_id' => $pid,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }

        // ---- Gán quyền Quản Lý Sản Phẩm ----
        $sanPhamPerms = [
            'products.view',   'products.create',   'products.edit',   'products.delete',
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            'brands.view',     'brands.create',     'brands.edit',     'brands.delete',
        ];
        foreach ($sanPhamPerms as $perm) {
            $pid = $getPermId($perm);
            if ($pid) {
                DB::table('role_permissions')->insert([
                    'role_id'       => $sanPhamId,
                    'permission_id' => $pid,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }

        // ---- Gán role Admin cho user admin@webmaytinh.vn ----
        $adminUserId = DB::table('users')->where('email', 'admin@webmaytinh.vn')->value('id');
        if ($adminUserId) {
            DB::table('user_roles')->insert([
                'user_id'    => $adminUserId,
                'role_id'    => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info(' Đã seed các roles thực tế:');
        $this->command->table(
            ['Role', 'Quyền'],
            [
                ['admin',                'Toàn quyền'],
                ['quan_ly_kho',          'products.view, products.edit, categories.view, brands.view'],
                ['nhan_vien_don_hang',   'orders.view, orders.update_status'],
                ['quan_ly_noi_dung',     'banners, posts, promotions (CRUD)'],
                ['quan_ly_san_pham',     'products, categories, brands (CRUD)'],
            ]
        );
    }
}
