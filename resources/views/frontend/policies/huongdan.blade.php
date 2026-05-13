@extends('frontend.layout.layout')

@section('title', 'Hướng dẫn mua hàng')

@section('content')

<style>
    .container h1 {
    margin-bottom: 15px;
}

.container ul, .container ol {
    padding-left: 20px;
    margin-bottom: 15px;
}

.container li {
    margin-bottom: 8px;
}

.container p {
    line-height: 1.6;
    color: #444;
}
</style>

<div class="container" style="padding:30px 0;">
    <h1>Hướng dẫn mua hàng</h1>

    <ol>
        <li>Chọn sản phẩm bạn muốn mua.</li>
        <li>Nhấn "Thêm vào giỏ hàng".</li>
        <li>Điền thông tin nhận hàng.</li>
        <li>Chọn phương thức thanh toán.</li>
        <li>Xác nhận đơn hàng.</li>
    </ol>

    <p>Hotline hỗ trợ: 0123 456 789</p>
</div>
@endsection