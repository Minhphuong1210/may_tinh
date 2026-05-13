@extends('frontend.layout.layout')

@section('title', 'Chính sách bảo hành')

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
    <h1>Chính sách bảo hành</h1>

    <p>Chúng tôi cam kết cung cấp sản phẩm chính hãng với chế độ bảo hành rõ ràng:</p>

    <ul>
        <li>Bảo hành từ 12 - 36 tháng tùy sản phẩm.</li>
        <li>Áp dụng bảo hành theo hãng (ASUS, Dell, HP...).</li>
        <li>1 đổi 1 trong 7 ngày nếu lỗi do nhà sản xuất.</li>
        <li>Hỗ trợ kiểm tra và vệ sinh miễn phí trong thời gian bảo hành.</li>
    </ul>

    <p><strong>Không áp dụng bảo hành:</strong></p>
    <ul>
        <li>Rơi vỡ, vào nước, cháy nổ.</li>
        <li>Tự ý sửa chữa bên ngoài.</li>
    </ul>
</div>
@endsection