<footer id="footer" style="background:#1a1a1a; color:#ccc; margin-top:30px;">


<style>
    .footer-link {
    color: #aaa;
    font-size: 13px;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
}

.footer-link i {
    color: var(--primary-color);
}

.footer-link:hover {
    color: #fff;
    transform: translateX(3px);
}
</style>

    {{-- Support bar --}}
    <div style="background:var(--primary-color); padding:12px 0;">
        <div class="container" style="display:flex; flex-wrap:wrap; gap:0; justify-content:space-between; align-items:center;">
            <div style="flex:1; min-width:160px; display:flex; align-items:center; gap:8px; padding:5px 0; border-right:1px solid rgba(255,255,255,0.2);">
                <i class="fa fa-shield" style="color:#fff; font-size:18px;"></i>
                <span style="color:#fff; font-size:13px; font-weight:600;">Bảo hành chính hãng</span>
            </div>
            <div style="flex:1; min-width:160px; display:flex; align-items:center; gap:8px; padding:5px 15px; border-right:1px solid rgba(255,255,255,0.2);">
                <i class="fa fa-truck" style="color:#fff; font-size:18px;"></i>
                <span style="color:#fff; font-size:13px; font-weight:600;">Miễn phí vận chuyển</span>
            </div>
            <div style="flex:1; min-width:160px; display:flex; align-items:center; gap:8px; padding:5px 15px; border-right:1px solid rgba(255,255,255,0.2);">
                <i class="fa fa-money" style="color:#fff; font-size:18px;"></i>
                <span style="color:#fff; font-size:13px; font-weight:600;">Thanh toán khi nhận hàng</span>
            </div>
            <div style="flex:1; min-width:160px; display:flex; align-items:center; gap:8px; padding:5px 15px;">
                <i class="fa fa-refresh" style="color:#fff; font-size:18px;"></i>
                <span style="color:#fff; font-size:13px; font-weight:600;">Đổi trả trong 7 ngày</span>
            </div>
        </div>
    </div>

    {{-- Main footer --}}
    <div style="padding: 40px 0 20px;">
        <div class="container">
            <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:30px; flex-wrap:wrap;">

                {{-- Cột 1: Giới thiệu --}}
                <div>
                    <div style="margin-bottom:16px;">
                        <img src="{{  asset('storage/'. $settings['site_footer_logo'] ?? $settings['site_logo'] ?? 'laptopworld.vn/static/assets/default/images/logo.png') }}" alt="{{ $settings['site_name'] ?? 'Laptop World' }}" style="height:45px; filter:brightness(0) invert(1);">
                    </div>
                    <p style="font-size:13px; color:#888; line-height:1.8; margin-bottom:16px;">
                        {{ $settings['site_slogan'] ?? 'Website bán máy tính, laptop, linh kiện và phụ kiện công nghệ uy tín. Cam kết sản phẩm chính hãng, giá tốt nhất thị trường.' }}
                    </p>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <div style="display:flex; align-items:flex-start; gap:10px; font-size:13px;">
                            <i class="fa fa-map-marker" style="color:var(--primary-color); margin-top:3px; min-width:14px;"></i>
                            <span style="color:#aaa;">{{ $settings['site_address'] ?? '123 Đường Công Nghệ, Quận 1, TP.HCM' }}</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; font-size:13px;">
                            <i class="fa fa-phone" style="color:var(--primary-color); min-width:14px;"></i>
                            <a href="tel:{{ str_replace(['.', ' '], '', $settings['site_phone'] ?? '0961560888') }}" style="color:#aaa; text-decoration:none;">{{ $settings['site_phone'] ?? '0961.560.888' }}</a>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; font-size:13px;">
                            <i class="fa fa-envelope" style="color:var(--primary-color); min-width:14px;"></i>
                            <a href="mailto:{{ $settings['site_email'] ?? 'info@laptopworld.vn' }}" style="color:#aaa; text-decoration:none;">{{ $settings['site_email'] ?? 'info@laptopworld.vn' }}</a>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; font-size:13px;">
                            <i class="fa fa-clock-o" style="color:var(--primary-color); min-width:14px;"></i>
                            <span style="color:#aaa;">{{ $settings['site_working_hours'] ?? 'T2 - T7: 8:00 - 20:00 | CN: 9:00 - 18:00' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Cột 2: Chính sách --}}
                <div>
                    <div style="font-size:15px; font-weight:700; color:#fff; margin-bottom:18px; padding-bottom:10px; border-bottom:2px solid var(--primary-color);">CHÍNH SÁCH</div>
                    <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px;">
                        <li>
                            <a href="{{ route('policy.baohanh') }}" class="footer-link">
                                <i class="fa fa-angle-right"></i> Chính sách bảo hành
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.doitra') }}" class="footer-link">
                                <i class="fa fa-angle-right"></i> Chính sách đổi trả
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.vanchuyen') }}" class="footer-link">
                                <i class="fa fa-angle-right"></i> Chính sách vận chuyển
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.thanhtoan') }}" class="footer-link">
                                <i class="fa fa-angle-right"></i> Phương thức thanh toán
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.huongdan') }}" class="footer-link">
                                <i class="fa fa-angle-right"></i> Hướng dẫn mua hàng
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.baomat') }}" class="footer-link">
                                <i class="fa fa-angle-right"></i> Bảo mật thông tin
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Cột 3: Tài khoản --}}
                <div>
                    <div style="font-size:15px; font-weight:700; color:#fff; margin-bottom:18px; padding-bottom:10px; border-bottom:2px solid var(--primary-color);">TÀI KHOẢN</div>
                    <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px;">
                        @auth
                        <li><a href="{{ route('my-orders.index') }}" style="color:#aaa; font-size:13px; text-decoration:none; display:flex; align-items:center; gap:6px;"><i class="fa fa-angle-right" style="color:var(--primary-color);"></i> Đơn hàng của tôi</a></li>
                        @else
                        <li><a href="{{ route('login') }}" style="color:#aaa; font-size:13px; text-decoration:none; display:flex; align-items:center; gap:6px;"><i class="fa fa-angle-right" style="color:var(--primary-color);"></i> Đăng nhập</a></li>
                        @endauth
                        <li><a href="{{ route('cart.index') }}" style="color:#aaa; font-size:13px; text-decoration:none; display:flex; align-items:center; gap:6px;"><i class="fa fa-angle-right" style="color:var(--primary-color);"></i> Giỏ hàng</a></li>
                        <li><a href="{{ route('checkout.index') }}" style="color:#aaa; font-size:13px; text-decoration:none; display:flex; align-items:center; gap:6px;"><i class="fa fa-angle-right" style="color:var(--primary-color);"></i> Thanh toán</a></li>
                        <li><a href="{{ route('products.index') }}" style="color:#aaa; font-size:13px; text-decoration:none; display:flex; align-items:center; gap:6px;"><i class="fa fa-angle-right" style="color:var(--primary-color);"></i> Danh sách sản phẩm</a></li>
                    </ul>
                </div>

                {{-- Cột 4: Kết nối --}}
                <div>
                    <div style="font-size:15px; font-weight:700; color:#fff; margin-bottom:18px; padding-bottom:10px; border-bottom:2px solid var(--primary-color);">KẾT NỐI</div>
                    <div style="display:flex; gap:10px; margin-bottom:20px;">
                        <a href="{{ $settings['social_facebook'] ?? '#' }}" style="width:38px; height:38px; background:#3b5998; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none;">
                            <i class="fa fa-facebook"></i>
                        </a>
                        <a href="{{ $settings['social_youtube'] ?? '#' }}" style="width:38px; height:38px; background:#ff0000; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none;">
                            <i class="fa fa-youtube-play"></i>
                        </a>
                        <a href="{{ $settings['social_telegram'] ?? '#' }}" style="width:38px; height:38px; background:#0088cc; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none;">
                            <i class="fa fa-telegram"></i>
                        </a>
                    </div>
                    <div style="font-size:13px; font-weight:600; color:#ddd; margin-bottom:10px;">Hotline hỗ trợ:</div>
                    <a href="tel:{{ str_replace(['.', ' '], '', $settings['site_phone'] ?? '0961560888') }}" style="font-size:22px; font-weight:700; color:var(--primary-color); text-decoration:none; display:block; margin-bottom:5px;">{{ $settings['site_phone'] ?? '0961.560.888' }}</a>
                    <div style="font-size:12px; color:#888;">{{ explode('|', $settings['site_working_hours'] ?? 'T2 - T7: 8:00 - 20:00 | CN: 9:00 - 18:00')[0] ?? '' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Copyright --}}
    <div style="border-top:1px solid #2a2a2a; padding:14px 0;">
        <div class="container" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
            <p style="font-size:13px; color:#555; margin:0;">© {{ date('Y') }} <strong style="color:var(--primary-color);">{{ $settings['site_name'] ?? 'Laptop World' }}</strong>. Tất cả quyền được bảo lưu.</p>
            <div style="display:flex; gap:15px;">
                <a href="#" style="font-size:12px; color:#555; text-decoration:none;">Về chúng tôi</a>
                <a href="#" style="font-size:12px; color:#555; text-decoration:none;">Điều khoản</a>
                <a href="#" style="font-size:12px; color:#555; text-decoration:none;">Bảo mật</a>
            </div>
        </div>
    </div>

</footer>

<style>
@media(max-width:768px) {
    #footer .container > div { grid-template-columns: 1fr 1fr !important; }
}
@media(max-width:480px) {
    #footer .container > div { grid-template-columns: 1fr !important; }
}
</style>
