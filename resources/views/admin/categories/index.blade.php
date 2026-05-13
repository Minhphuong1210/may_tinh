@extends('admin.layouts.app')
@section('title', 'Danh Mục')
@section('breadcrumb') <li class="breadcrumb-item active">Danh Mục</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-grid-3x3-gap me-2"></i>Quản Lý Danh Mục</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm Danh Mục</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="row g-3">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control" placeholder="Tìm tên danh mục..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i>Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Tên Danh Mục</th><th>Slug</th><th>Danh Mục Cha</th><th class="text-center">Thứ Tự</th><th class="text-center">Trạng Thái</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td>
                        @if($cat->parent_id) <span class="ms-3 text-muted">↳</span> @endif
                        <strong>{{ $cat->name }}</strong>
                    </td>
                    <td><code class="small">{{ $cat->slug }}</code></td>
                    <td class="text-muted small">{{ $cat->parent->name ?? '—' }}</td>
                    <td class="text-center">{{ $cat->sort_order }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $cat->status ? 'success' : 'danger' }}">{{ $cat->status ? 'Hiển thị' : 'Ẩn' }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá danh mục này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có danh mục nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages()) <div class="p-3">{{ $categories->links() }}</div> @endif
</div>
@endsection
