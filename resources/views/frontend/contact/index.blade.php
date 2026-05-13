@extends('frontend.layout.layout')

@section('title', 'Liên hệ - Laptop World')

@section('content')
<div class="container" style="margin-top:20px; margin-bottom:40px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title">LIÊN HỆ VỚI CHÚNG TÔI</h2>
        <div class="section-title-line"></div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:40px; margin-top:20px;">
        <div class="contact-info">
            <h3 style="font-size:20px; font-weight:800; color:#333; margin-bottom:20px;">THÔNG TIN LIÊN HỆ</h3>
            <div style="margin-bottom:20px; display:flex; gap:15px; align-items:flex-start;">
                <div style="width:40px; height:40px; background:var(--primary-color); color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%; flex-shrink:0;">
                    <i class="fa fa-map-marker"></i>
                </div>
                <div>
                    <h4 style="margin:0 0 5px 0; font-size:15px; font-weight:700;">Địa chỉ</h4>
                    <p style="margin:0; font-size:14px; color:#555;">Số 10, Ngõ 1, Đường Cầu Giấy, Hà Nội</p>
                </div>
            </div>
            <div style="margin-bottom:20px; display:flex; gap:15px; align-items:flex-start;">
                <div style="width:40px; height:40px; background:var(--primary-color); color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%; flex-shrink:0;">
                    <i class="fa fa-phone"></i>
                </div>
                <div>
                    <h4 style="margin:0 0 5px 0; font-size:15px; font-weight:700;">Điện thoại</h4>
                    <p style="margin:0; font-size:14px; color:#555;">0961 560 888</p>
                </div>
            </div>
            <div style="margin-bottom:20px; display:flex; gap:15px; align-items:flex-start;">
                <div style="width:40px; height:40px; background:var(--primary-color); color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%; flex-shrink:0;">
                    <i class="fa fa-envelope"></i>
                </div>
                <div>
                    <h4 style="margin:0 0 5px 0; font-size:15px; font-weight:700;">Email</h4>
                    <p style="margin:0; font-size:14px; color:#555;">info@laptopworld.vn</p>
                </div>
            </div>

            <div style="margin-top:30px; border-radius:8px; overflow:hidden; height:250px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3723.924403981832!2d105.8164541!3d21.0357106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab145bfef19b%3A0xc3c948e3e4a3ab75!2zQ-G6p3UgR2nhuqV5LCBIw6AgTuG7mWksIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1711468800000!5m2!1svi!2s" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <div class="contact-form" style="background:#fff; border-radius:12px; padding:30px; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            <h3 style="font-size:20px; font-weight:800; color:#333; margin-bottom:20px;">GỬI TIN NHẮN</h3>
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:15px;">
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:5px;">Họ tên *</label>
                    <input type="text" name="name" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px;">
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:5px;">Email *</label>
                        <input type="email" name="email" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px;">
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:5px;">Số điện thoại *</label>
                        <input type="text" name="phone" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px;">
                    </div>
                </div>
                <div style="margin-bottom:15px;">
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:5px;">Tiêu đề *</label>
                    <input type="text" name="subject" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px;">
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:5px;">Nội dung *</label>
                    <textarea name="message" required rows="5" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px; resize:none;"></textarea>
                </div>
                <button type="submit" style="width:100%; padding:12px; background:var(--primary-color); color:#fff; border:none; border-radius:6px; font-weight:700; cursor:pointer;">GỬI YÊU CẦU</button>
            </form>
        </div>
    </div>
</div>
@endsection
