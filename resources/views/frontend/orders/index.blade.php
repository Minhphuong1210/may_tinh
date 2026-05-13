@extends('frontend.layout.layout')

@section('title', 'Đơn hàng của tôi - Laptop World')

@section('content')
<div class="container" style="margin-top:15px; margin-bottom:30px;">

    <h1 style="font-size:22px; color:#e62e04; border-bottom:2px solid #e62e04; padding-bottom:8px; margin-bottom:20px;">
        <i class="fa fa-list"></i> ĐƠN HÀNG CỦA TÔI
    </h1>

    @if($orders->isEmpty())
        <div style="text-align:center; padding:60px 0; color:#999;">
            <i class="fa fa-inbox" style="font-size:50px; color:#ddd; margin-bottom:15px;"></i>
            <p>Bạn chưa có đơn hàng nào.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary" style="background:#e62e04; border-color:#e62e04;">Mua sắm ngay</a>
        </div>
    @else
        <div class="orders-table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Sản phẩm</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thanh toán</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                <tr>
                    <td><b style="color:#e62e04;">{{ $order->order_code }}</b></td>
                    <td style="font-size:13px; color:#666;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td style="font-size:13px;">{{ $order->items->count() }} sản phẩm</td>
                    <td style="font-weight:700; color:#e62e04;">{{ number_format($order->total, 0, ',', '.') }}₫</td>
                    <td>
                        @php
                            $statusMap = [
                                'pending'    => ['label' => 'Chờ xác nhận', 'class' => 'badge-warning'],
                                'confirmed'  => ['label' => 'Đã xác nhận',  'class' => 'badge-info'],
                                'processing' => ['label' => 'Đang xử lý',   'class' => 'badge-info'],
                                'shipping'   => ['label' => 'Đang giao',    'class' => 'badge-primary'],
                                'delivered'  => ['label' => 'Đã giao',      'class' => 'badge-success'],
                                'cancelled'  => ['label' => 'Đã hủy',       'class' => 'badge-danger'],
                                'refunded'   => ['label' => 'Đã hoàn tiền', 'class' => 'badge-secondary'],
                            ];
                            $st = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'badge-secondary'];
                        @endphp
                        <span class="order-badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                    </td>
                    <td>
                        @php
                            $payMap = ['unpaid' => 'Chưa TT', 'paid' => 'Đã TT', 'refunded' => 'Hoàn tiền'];
                        @endphp
                        <span style="font-size:13px; color:#555;">{{ $payMap[$order->payment_status] ?? $order->payment_status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('my-orders.show', $order->order_code) }}" class="btn btn-sm btn-default">
                            Chi tiết
                        </a>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:20px;">
            {{ $orders->links() }}
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
.orders-table-wrap        { overflow-x:auto; }
.orders-table             { width:100%; border-collapse:collapse; font-size:14px; }
.orders-table thead th    { background:#f5f5f5; padding:10px 12px; text-align:left; border-bottom:2px solid #e5e5e5; font-weight:700; }
.orders-table tbody td    { padding:12px; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
.orders-table tbody tr:hover td { background:#fafafa; }
.order-badge              { padding:3px 10px; border-radius:12px; font-size:12px; font-weight:600; }
.badge-warning            { background:#fff3cd; color:#856404; }
.badge-info               { background:#d1ecf1; color:#0c5460; }
.badge-primary            { background:#cce5ff; color:#004085; }
.badge-success            { background:#d4edda; color:#155724; }
.badge-danger             { background:#f8d7da; color:#721c24; }
.badge-secondary          { background:#e2e3e5; color:#383d41; }
</style>
@endpush
