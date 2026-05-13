@extends('frontend.layout.layout')

@section('title', 'Phương thức thanh toán')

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
    <h1>Phương thức thanh toán</h1>

    <ul>
        <li>Thanh toán khi nhận hàng (COD).</li>
        <li>Chuyển khoản ngân hàng.</li>
        <li>Thanh toán qua ví điện tử (Momo, ZaloPay).</li>
    </ul>

    <p>Thông tin tài khoản sẽ được cung cấp khi đặt hàng.</p>
</div>
@endsection