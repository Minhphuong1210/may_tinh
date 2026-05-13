@extends('admin.layouts.app')
@section('title', 'Chi Tiết Đơn Hàng '.$order->order_code)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Đơn Hàng</a></li>
    <li class="breadcrumb-item active">{{ $order->order_code }}</li>
@endsection
@section('content')
@php
    $statusColors = ['pending'=>'warning','confirmed'=>'info','processing'=>'primary','shipping'=>'info','delivered'=>'success','cancelled'=>'danger','refunded'=>'secondary'];
    $statusLabels = ['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã huỷ','refunded'=>'Đã hoàn tiền'];
@endphp
<div class="row g-4">
    <div class="col-lg-8">
        {{-- Thông tin sản phẩm trong đơn --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart me-2"></i>Sản Phẩm Đã Đặt</span>
                <span class="badge bg-{{ $statusColors[$order->status] }} fs-6">{{ $statusLabels[$order->status] }}</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Sản Phẩm</th><th class="text-center">SL</th><th class="text-end">Đơn Giá</th><th class="text-end">Thành Tiền</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                @if($item->product_image)
                                <img src="{{ Storage::url($item->product_image) }}" style="width:50px;height:38px;object-fit:cover;border-radius:4px;margin-right:10px" >
                                @endif
                                <div class="d-inline-block">
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    @if($item->variant_name) <div class="text-muted small">{{ $item->variant_name }}</div> @endif
                                </div>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price) }}đ</td>
                            <td class="text-end fw-semibold">{{ number_format($item->total_price) }}đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end">Tạm tính:</td><td class="text-end">{{ number_format($order->subtotal) }}đ</td></tr>
                        @if($order->discount_amount > 0)
                        <tr><td colspan="3" class="text-end text-success">Giảm giá:</td><td class="text-end text-success">- {{ number_format($order->discount_amount) }}đ</td></tr>
                        @endif
                        <tr><td colspan="3" class="text-end">Phí vận chuyển:</td><td class="text-end">{{ number_format($order->shipping_fee) }}đ</td></tr>
                        <tr class="table-active fw-bold"><td colspan="3" class="text-end fs-6">Tổng thanh toán:</td><td class="text-end fs-6 text-danger">{{ number_format($order->total) }}đ</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Cập nhật trạng thái --}}
        <div class="card mb-4">
            <div class="card-header fw-semibold">Cập Nhật Trạng Thái</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Trạng thái đơn hàng</label>
                        <select name="status" class="form-select">
                            @foreach($statusLabels as $val => $label)
                            <option value="{{ $val }}" {{ $order->status == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái thanh toán</label>
                        <select name="payment_status" class="form-select">
                            <option value="unpaid" {{ $order->payment_status=='unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                            <option value="paid" {{ $order->payment_status=='paid' ? 'selected' : '' }}>Đã thanh toán</option>
                            <option value="refunded" {{ $order->payment_status=='refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Cập Nhật</button>
                </form>
            </div>
        </div>

        {{-- Thông tin người nhận --}}
        <div class="card mb-4">
            <div class="card-header fw-semibold">Thông Tin Người Nhận</div>
            <div class="card-body small">
                <p class="mb-1"><strong>Họ tên:</strong> {{ $order->recipient_name }}</p>
                <p class="mb-1"><strong>SĐT:</strong> {{ $order->recipient_phone }}</p>
                @if($order->recipient_email) <p class="mb-1"><strong>Email:</strong> {{ $order->recipient_email }}</p> @endif
                <p class="mb-1"><strong>Địa chỉ:</strong> {{ $order->recipient_address }}</p>
                @if($order->note) <p class="mb-0 mt-2 text-muted"><strong>Ghi chú:</strong> {{ $order->note }}</p> @endif
            </div>
        </div>

        {{-- Thông tin đơn hàng --}}
        <div class="card">
            <div class="card-header fw-semibold">Chi Tiết Đơn Hàng</div>
            <div class="card-body small">
                <p class="mb-1"><strong>Mã ĐH:</strong> <code>{{ $order->order_code }}</code></p>
                <p class="mb-1"><strong>Thanh toán:</strong> {{ strtoupper($order->payment_method) }}</p>
                @if($order->promotion) <p class="mb-1"><strong>Mã giảm giá:</strong> {{ $order->promotion->code }}</p> @endif
                <p class="mb-0"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
