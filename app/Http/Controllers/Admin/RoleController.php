<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

/**
 * Quản lý Roles & Permissions
 * Admin có thể tạo role mới, chọn permissions, sau đó gán user vào role đó.
 */
class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        // Lấy tất cả permissions gom nhóm theo group
        $permissions = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100|unique:roles,name',
            'display_name' => 'nullable|string|max:255',
            'description'  => 'nullable|string|max:500',
            'permissions'  => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name'         => $data['name'],
            'display_name' => $data['display_name'] ?? null,
            'description'  => $data['description'] ?? null,
        ]);

        if (!empty($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return redirect()->route('admin.roles.index')->with('success', "Đã tạo role \"{$role->display_name}\" thành công!");
    }

    public function edit(Role $role)
    {
        $permissions    = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        $rolePermIds    = $role->permissions->pluck('id')->toArray();
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermIds'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100|unique:roles,name,' . $role->id,
            'display_name' => 'nullable|string|max:255',
            'description'  => 'nullable|string|max:500',
            'permissions'  => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name'         => $data['name'],
            'display_name' => $data['display_name'] ?? null,
            'description'  => $data['description'] ?? null,
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);

        return redirect()->route('admin.roles.index')->with('success', "Đã cập nhật role \"{$role->display_name}\"!");
    }

    public function destroy(Role $role)
    {
        // Không cho xoá role admin
        if ($role->name === 'admin') {
            return redirect()->route('admin.roles.index')->with('error', 'Không thể xoá role Admin!');
        }

        $role->permissions()->detach();
        $role->users()->detach();
        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Đã xoá role!');
    }
}
