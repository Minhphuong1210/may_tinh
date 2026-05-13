@extends('admin.layouts.app')
@section('title', 'Banners')
@section('breadcrumb') <li class="breadcrumb-item active">Banners</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-image me-2"></i>Quản Lý Banners</h4>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm Banner</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th style="width:80px">Ảnh</th><th>Tiêu Đề</th><th>Vị Trí</th><th>Link</th><th class="text-center">Thứ Tự</th><th class="text-center">Trạng Thái</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    <td><img src="{{ Storage::url($banner->image) }}" alt="{{ $banner->title }}" style="width:70px;height:42px;object-fit:cover;border-radius:6px" ></td>
                    <td class="fw-semibold">{{ $banner->title }}</td>
                    <td><span class="badge bg-secondary">{{ $banner->position }}</span></td>
                    <td class="text-muted small">{{ Str::limit($banner->link, 30) ?? '—' }}</td>
                    <td class="text-center">{{ $banner->sort_order }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $banner->status ? 'success' : 'danger' }}">{{ $banner->status ? 'Hiển thị' : 'Ẩn' }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá banner này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có banner nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($banners->hasPages()) <div class="p-3">{{ $banners->links() }}</div> @endif
</div>
@endsection
