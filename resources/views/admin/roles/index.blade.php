{{-- resources/views/admin/roles/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Quản Lý Roles')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Roles & Phân Quyền</h1>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
            + Tạo Role Mới
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Tên Role</th>
                        <th>Hiển Thị</th>
                        <th>Mô Tả</th>
                        <th class="text-center">Số Quyền</th>
                        <th class="text-center">Số User</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                    <tr>
                        <td>
                            <code class="text-primary">{{ $role->name }}</code>
                        </td>
                        <td>
                            <strong>{{ $role->display_name }}</strong>
                        </td>
                        <td class="text-muted small">{{ $role->description }}</td>
                        <td class="text-center">
                            <span class="badge bg-info">{{ $role->permissions_count }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $role->users_count }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning">
                                Sửa & Phân Quyền
                            </a>
                            @if($role->name !== 'admin')
                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Xoá role này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Xoá</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Chưa có role nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
