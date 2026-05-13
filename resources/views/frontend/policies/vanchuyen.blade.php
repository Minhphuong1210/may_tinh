@extends('frontend.layout.layout')

@section('title', 'Chính sách vận chuyển')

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
    <h1>Chính sách vận chuyển</h1>

    <ul>
        <li>Miễn phí giao hàng nội thành.</li>
        <li>Toàn quốc: 2 - 5 ngày.</li>
        <li>Được kiểm tra hàng trước khi thanh toán.</li>
    </ul>

    <p>Đơn vị vận chuyển: GHTK, Viettel Post, J&T.</p>
</div>
@endsection