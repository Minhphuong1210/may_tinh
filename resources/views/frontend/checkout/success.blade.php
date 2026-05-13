@extends('frontend.layout.layout')

@section('title', 'Đặt hàng thành công - Laptop World')

@section('content')
<div class="container" style="margin-top:30px; margin-bottom:50px; text-align:center;">

    <div style="max-width:500px; margin:0 auto; background:#fff; border:1px solid #e5e5e5; border-radius:8px; padding:40px 30px;">
        <div style="color:#28a745; font-size:64px; margin-bottom:16px;">
            <i class="fa fa-check-circle"></i>
        </div>
        <h1 style="font-size:22px; color:#28a745; margin:0 0 8px;">Đặt hàng thành công!</h1>
        <p style="color:#666; font-size:14px; margin-bottom:20px;">
            Cảm ơn bạn đã đặt hàng tại Laptop World.<br>
            Chúng tôi sẽ liên hệ xác nhận trong thời gian sớm nhất.
        </p>

        <div style="background:#f8f9fa; border-radius:6px; padding:16px; text-align:left; margin-bottom:24px;">
            <div style="font-size:13px; color:#555; margin-bottom:6px;">
                <b>Mã đơn hàng:</b>
                <span style="color:#e62e04; font-weight:700; font-size:16px;">{{ $order->order_code }}</span>
            </div>
            <div style="font-size:13px; color:#555; margin-bottom:6px;">
                <b>Người nhận:</b> {{ $order->recipient_name }}
            </div>
            <div style="font-size:13px; color:#555; margin-bottom:6px;">
                <b>Điện thoại:</b> {{ $order->recipient_phone }}
            </div>
            <div style="font-size:13px; color:#555; margin-bottom:6px;">
                <b>Địa chỉ:</b> {{ $order->recipient_address }}
            </div>
            <div style="font-size:13px; color:#555; margin-bottom:6px;">
                <b>Tổng tiền:</b>
                <span style="color:#e62e04; font-weight:700;">{{ number_format($order->total, 0, ',', '.') }}₫</span>
            </div>
            <div style="font-size:13px; color:#555;">
                <b>Trạng thái:</b>
                <span style="background:#fff3cd; color:#856404; padding:2px 8px; border-radius:10px; font-size:12px;">Chờ xác nhận</span>
            </div>
        </div>

        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
            @auth
            <a href="{{ route('my-orders.index') }}" class="btn btn-default">
                <i class="fa fa-list"></i> Xem đơn hàng của tôi
            </a>
            @endauth
            <a href="{{ route('home') }}" class="btn btn-primary" style="background:#e62e04; border-color:#e62e04;">
                <i class="fa fa-home"></i> Về trang chủ
            </a>
        </div>
    </div>

</div>
@endsection
