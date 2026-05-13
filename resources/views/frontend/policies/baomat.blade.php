@extends('frontend.layout.layout')

@section('title', 'Chính sách bảo mật')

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
    <h1>Chính sách bảo mật</h1>

    <p>Chúng tôi cam kết bảo mật thông tin khách hàng:</p>

    <ul>
        <li>Không chia sẻ thông tin cho bên thứ 3.</li>
        <li>Chỉ sử dụng cho mục đích xử lý đơn hàng.</li>
        <li>Bảo mật bằng hệ thống mã hóa an toàn.</li>
    </ul>

    <p>Khách hàng có quyền yêu cầu xóa dữ liệu bất cứ lúc nào.</p>
</div>
@endsection