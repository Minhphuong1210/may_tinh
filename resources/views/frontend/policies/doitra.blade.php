@extends('frontend.layout.layout')

@section('title', 'Chính sách đổi trả')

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
    <h1>Chính sách đổi trả</h1>

    <p>Chúng tôi hỗ trợ đổi trả linh hoạt:</p>

    <ul>
        <li>Đổi trả trong 7 ngày nếu lỗi kỹ thuật.</li>
        <li>Sản phẩm phải còn nguyên tem, hộp, phụ kiện.</li>
        <li>Không áp dụng với lỗi do người dùng.</li>
    </ul>

    <p>Hoàn tiền trong vòng 3-5 ngày làm việc.</p>
</div>
@endsection