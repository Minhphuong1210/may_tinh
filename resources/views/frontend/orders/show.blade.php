@extends('frontend.layout.layout')

@section('title', 'Đơn hàng #' . $order->order_code . ' - Laptop World')

@section('content')
<div class="container" style="margin-top:15px; margin-bottom:30px;">

    <div style="margin-bottom:15px;">
        <a href="{{ route('my-orders.index') }}" style="color:#e62e04; font-size:14px;">
            <i class="fa fa-arrow-left"></i> Quay lại danh sách đơn hàng
        </a>
    </div>

    <h1 style="font-size:20px; color:#e62e04; border-bottom:2px solid #e62e04; padding-bottom:8px; margin-bottom:20px;">
        Chi tiết đơn hàng #{{ $order->order_code }}
    </h1>

    <div class="order-detail-wrap">

        {{-- Thông tin đơn --}}
        <div class="order-detail-info">
            <div class="info-card">
                <div class="info-card-title"><i class="fa fa-user"></i> Thông tin nhận hàng</div>
                <table class="info-table">
                    <tr><td>Người nhận:</td><td><b>{{ $order->recipient_name }}</b></td></tr>
                    <tr><td>Điện thoại:</td><td>{{ $order->recipient_phone }}</td></tr>
                    @if($order->recipient_email)
                    <tr><td>Email:</td><td>{{ $order->recipient_email }}</td></tr>
                    @endif
                    <tr><td>Địa chỉ:</td><td>{{ $order->recipient_address }}</td></tr>
                    @if($order->note)
                    <tr><td>Ghi chú:</td><td><i>{{ $order->note }}</i></td></tr>
                    @endif
                </table>
            </div>

            <div class="info-card" style="margin-top:15px;">
                <div class="info-card-title"><i class="fa fa-info-circle"></i> Thông tin đơn hàng</div>
                <table class="info-table">
                    <tr><td>Ngày đặt:</td><td>{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
                    <tr><td>Thanh toán:</td><td>
                        {{ $order->payment_method === 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản ngân hàng' }}
                    </td></tr>
                    <tr><td>Tình trạng TT:</td><td>
                        @php $payMap = ['unpaid' => 'Chưa thanh toán', 'paid' => 'Đã thanh toán', 'refunded' => 'Đã hoàn tiền']; @endphp
                        {{ $payMap[$order->payment_status] ?? $order->payment_status }}
                    </td></tr>
                    <tr><td>Trạng thái:</td><td>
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
                    </td></tr>
                </table>
            </div>
        </div>

        {{-- Chi tiết sản phẩm --}}
        <div class="order-items-box">
            <div class="info-card">
                <div class="info-card-title"><i class="fa fa-shopping-bag"></i> Sản phẩm đặt hàng</div>
                <table class="orders-table" style="margin-top:0;">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th style="text-align:center;">SL</th>
                            <th style="text-align:right;">Đơn giá</th>
                            <th style="text-align:right;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            @if($item->product)
                            <a href="{{ route('products.show', $item->product->slug) }}" style="color:#333; font-size:13px;">
                                {{ $item->product_name }}
                            </a>
                            @else
                                <span style="font-size:13px; color:#999;">{{ $item->product_name }}</span>
                            @endif
                        </td>
                        <td style="text-align:center; font-size:14px;">{{ $item->quantity }}</td>
                        <td style="text-align:right; font-size:13px;">{{ number_format($item->unit_price, 0, ',', '.') }}₫</td>
                        <td style="text-align:right; font-weight:700; color:#e62e04;">{{ number_format($item->total_price, 0, ',', '.') }}₫</td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" style="text-align:right; padding:8px 12px; color:#555;">Tạm tính:</td><td style="text-align:right; padding:8px 12px; font-weight:700;">{{ number_format($order->subtotal, 0, ',', '.') }}₫</td></tr>
                        @if($order->discount_amount > 0)
                        <tr><td colspan="3" style="text-align:right; padding:8px 12px; color:#555;">Giảm giá:</td><td style="text-align:right; padding:8px 12px; color:#28a745; font-weight:700;">-{{ number_format($order->discount_amount, 0, ',', '.') }}₫</td></tr>
                        @endif
                        <tr><td colspan="3" style="text-align:right; padding:8px 12px; color:#555;">Phí ship:</td><td style="text-align:right; padding:8px 12px; color:#28a745;">Miễn phí</td></tr>
                        <tr style="border-top:2px solid #e62e04;">
                            <td colspan="3" style="text-align:right; padding:10px 12px; font-size:16px; font-weight:700;">Tổng cộng:</td>
                            <td style="text-align:right; padding:10px 12px; font-size:18px; font-weight:700; color:#e62e04;">{{ number_format($order->total, 0, ',', '.') }}₫</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
.order-detail-wrap  { display:flex; gap:20px; align-items:flex-start; flex-wrap:wrap; }
.order-detail-info  { width:300px; flex:0 0 300px; }
.order-items-box    { flex:1; min-width:280px; }
.info-card          { background:#fff; border:1px solid #e5e5e5; border-radius:4px; overflow:hidden; }
.info-card-title    { background:#f5f5f5; padding:10px 15px; font-weight:700; font-size:14px; border-bottom:1px solid #e5e5e5; }
.info-table         { width:100%; border-collapse:collapse; font-size:13px; padding:12px; }
.info-table td      { padding:7px 15px; vertical-align:top; }
.info-table td:first-child { color:#777; width:110px; white-space:nowrap; }
.orders-table       { width:100%; border-collapse:collapse; font-size:14px; }
.orders-table thead th { background:#f5f5f5; padding:10px 12px; text-align:left; border-bottom:2px solid #e5e5e5; font-weight:700; }
.orders-table tbody td { padding:10px 12px; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
.order-badge        { padding:3px 10px; border-radius:12px; font-size:12px; font-weight:600; }
.badge-warning      { background:#fff3cd; color:#856404; }
.badge-info         { background:#d1ecf1; color:#0c5460; }
.badge-primary      { background:#cce5ff; color:#004085; }
.badge-success      { background:#d4edda; color:#155724; }
.badge-danger       { background:#f8d7da; color:#721c24; }
@media(max-width:768px){ .order-detail-info { width:100%; flex:0 0 100%; } }
</style>
@endpush
