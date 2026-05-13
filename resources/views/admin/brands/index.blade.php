@extends('admin.layouts.app')
@section('title', 'Thương Hiệu')
@section('breadcrumb') <li class="breadcrumb-item active">Thương Hiệu</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-award me-2"></i>Quản Lý Thương Hiệu</h4>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm Thương Hiệu</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.brands.index') }}" method="GET" class="row g-3">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control" placeholder="Tìm tên thương hiệu..." value="{{ request('search') }}">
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
            <thead><tr><th style="width:70px">Logo</th><th>Tên</th><th>Slug</th><th>Mô Tả</th><th class="text-center">Sản Phẩm</th><th class="text-center">Trạng Thái</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($brands as $brand)
                <tr>
                    <td>
                        @if($brand->logo)
                        <img src="{{ Storage::url($brand->logo) }}" style="width:50px;height:50px;object-fit:contain;border-radius:6px;background:#f8f9fa;padding:4px">
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    <td class="fw-semibold">{{ $brand->name }}</td>
                    <td><code class="small">{{ $brand->slug }}</code></td>
                    <td class="text-muted small">{{ Str::limit($brand->description, 40) ?? '—' }}</td>
                    <td class="text-center"><span class="badge bg-info">{{ $brand->products_count }}</span></td>
                    <td class="text-center">
                        <span class="badge bg-{{ $brand->status ? 'success' : 'danger' }}">{{ $brand->status ? 'Hiện' : 'Ẩn' }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá thương hiệu này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có thương hiệu nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($brands->hasPages()) <div class="p-3">{{ $brands->links() }}</div> @endif
</div>
@endsection
