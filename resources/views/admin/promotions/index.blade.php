@extends('admin.layouts.app')
@section('title', 'Khuyến Mãi')
@section('breadcrumb') <li class="breadcrumb-item active">Khuyến Mãi</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-tag me-2"></i>Quản Lý Khuyến Mãi</h4>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm Mã KM</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Tên</th><th>Mã</th><th>Loại</th><th class="text-end">Giá Trị</th><th class="text-center">Đã Dùng</th><th>Hết Hạn</th><th class="text-center">Trạng Thái</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($promotions as $promo)
                @php $isValid = $promo->isValid(); @endphp
                <tr>
                    <td class="fw-semibold">{{ $promo->name }}</td>
                    <td><code class="bg-light px-2 py-1 rounded">{{ $promo->code }}</code></td>
                    <td><span class="badge bg-{{ $promo->type=='percent' ? 'info' : 'warning' }}">{{ $promo->type=='percent' ? 'Phần trăm' : 'Cố định' }}</span></td>
                    <td class="text-end fw-semibold">
                        {{ $promo->type=='percent' ? $promo->value.'%' : number_format($promo->value).'đ' }}
                    </td>
                    <td class="text-center">
                        <span class="badge bg-secondary">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</span>
                    </td>
                    <td class="small text-muted">{{ $promo->expires_at ? $promo->expires_at->format('d/m/Y') : 'Không giới hạn' }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $isValid ? 'success' : 'danger' }}">{{ $isValid ? 'Hiệu lực' : 'Hết hạn/Tắt' }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.promotions.destroy', $promo) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá mã khuyến mãi này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Chưa có mã khuyến mãi nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($promotions->hasPages()) <div class="p-3">{{ $promotions->links() }}</div> @endif
</div>
@endsection
