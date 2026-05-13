@extends('admin.layouts.app')
@section('title', 'Người Dùng')
@section('breadcrumb') <li class="breadcrumb-item active">Người Dùng</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>Quản Lý Người Dùng</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm User</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Tìm tên, email hoặc SĐT..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Khoá</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-filter me-1"></i>Lọc</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Tên</th><th>Email</th><th>SĐT</th><th>Roles</th><th class="text-center">Trạng Thái</th><th>Ngày tạo</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td class="small">{{ $user->email }}</td>
                    <td class="small text-muted">{{ $user->phone ?? '—' }}</td>
                    <td>
                        @forelse($user->roles as $role)
                            <span class="badge bg-primary me-1">{{ $role->display_name ?? $role->name }}</span>
                        @empty <span class="text-muted small">Khách hàng</span> @endforelse
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{ $user->status ? 'success' : 'danger' }}">{{ $user->status ? 'Active' : 'Khoá' }}</span>
                    </td>
                    <td class="small text-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        @if($user->id != auth()->id())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá user này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có user nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages()) <div class="p-3">{{ $users->links() }}</div> @endif
</div>
@endsection
