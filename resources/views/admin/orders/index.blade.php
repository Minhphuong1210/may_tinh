@extends('admin.layouts.app')
@section('title', 'Đơn Hàng')
@section('breadcrumb') <li class="breadcrumb-item active">Đơn Hàng</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cart3 me-2"></i>Quản Lý Đơn Hàng</h4>
</div>

{{-- Bộ lọc --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Mã ĐH, tên, SĐT..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">— Tất cả trạng thái —</option>
                    @foreach(['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã huỷ','refunded'=>'Đã hoàn tiền'] as $val=>$label)
                    <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Lọc</button>
            </div>
            @if(request()->hasAny(['search','status']))
            <div class="col-md-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">Xoá lọc</a>
            </div>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Mã ĐH</th><th>Khách Hàng</th><th>SĐT</th><th class="text-end">Tổng Tiền</th><th class="text-center">Thanh Toán</th><th class="text-center">Trạng Thái</th><th>Ngày Tạo</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                @php
                    $statusColors = ['pending'=>'warning','confirmed'=>'info','processing'=>'primary','shipping'=>'info','delivered'=>'success','cancelled'=>'danger','refunded'=>'secondary'];
                    $statusLabels = ['pending'=>'Chờ XN','confirmed'=>'Đã XN','processing'=>'Xử lý','shipping'=>'Giao hàng','delivered'=>'Đã giao','cancelled'=>'Huỷ','refunded'=>'Hoàn tiền'];
                    $payColors = ['unpaid'=>'danger','paid'=>'success','refunded'=>'secondary'];
                @endphp
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->order_code }}</a></td>
                    <td>{{ $order->recipient_name }}</td>
                    <td class="small text-muted">{{ $order->recipient_phone }}</td>
                    <td class="text-end fw-semibold">{{ number_format($order->total) }}đ</td>
                    <td class="text-center"><span class="badge bg-{{ $payColors[$order->payment_status] }}">{{ ucfirst($order->payment_status) }}</span></td>
                    <td class="text-center"><span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                    <td class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá đơn hàng này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Chưa có đơn hàng nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages()) <div class="p-3">{{ $orders->links() }}</div> @endif
</div>
@endsection
