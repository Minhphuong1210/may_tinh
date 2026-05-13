@extends('admin.layouts.app')
@section('title', 'Cài Đặt Website')
@section('breadcrumb')
    <li class="breadcrumb-item active">Cài Đặt</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color:#0f3460;">
            <i class="bi bi-gear-fill me-2" style="color:#e63946;"></i>Cài Đặt Website
        </h4>
        <p class="text-muted small mb-0">Quản lý thông tin cửa hàng, mạng xã hội và cấu hình hệ thống</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- NAV TABS --}}
    <ul class="nav nav-tabs mb-0" id="settingTabs" role="tablist" style="border-bottom:none;">
        <li class="nav-item">
            <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-store" type="button">
                <i class="bi bi-shop me-1"></i>Thông Tin Cửa Hàng
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-social" type="button">
                <i class="bi bi-share me-1"></i>Mạng Xã Hội
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-shipping" type="button">
                <i class="bi bi-truck me-1"></i>Cài đặt ảnh và logo
            </button>
        </li>
    </ul>

    <div class="tab-content">

        {{-- ===== TAB 1: THÔNG TIN CỬA HÀNG ===== --}}
        <div class="tab-pane fade show active" id="tab-store">
            <div class="card rounded-top-0" style="border-top:3px solid #0f3460;">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-building me-1 text-primary"></i>Tên Cửa Hàng
                                </label>
                                <input type="text" name="site_name" class="form-control"
                                       value="{{ $settings['site_name'] ?? '' }}"
                                       placeholder="Ví dụ: Laptop World">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-quote me-1 text-info"></i>Slogan
                                </label>
                                <input type="text" name="site_slogan" class="form-control"
                                       value="{{ $settings['site_slogan'] ?? '' }}"
                                       placeholder="Ví dụ: Uy tín - Chất lượng - Giá tốt">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-telephone me-1 text-success"></i>Số Điện Thoại
                                </label>
                                <input type="text" name="site_phone" class="form-control"
                                       value="{{ $settings['site_phone'] ?? '' }}"
                                       placeholder="0961.560.888">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-envelope me-1 text-warning"></i>Email Liên Hệ
                                </label>
                                <input type="email" name="site_email" class="form-control"
                                       value="{{ $settings['site_email'] ?? '' }}"
                                       placeholder="info@laptopworld.vn">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i>Địa Chỉ
                                </label>
                                <input type="text" name="site_address" class="form-control"
                                       value="{{ $settings['site_address'] ?? '' }}"
                                       placeholder="123 Đường Công Nghệ, Quận 1, TP.HCM">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-clock me-1 text-secondary"></i>Giờ Làm Việc
                                </label>
                                <input type="text" name="site_working_hours" class="form-control"
                                       value="{{ $settings['site_working_hours'] ?? '' }}"
                                       placeholder="T2 - T7: 8:00 - 20:00 | CN: 9:00 - 18:00">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== TAB 2: MẠNG XÃ HỘI ===== --}}
        <div class="tab-pane fade" id="tab-social">
            <div class="card rounded-top-0" style="border-top:3px solid #0f3460;">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-facebook me-1" style="color:#1877f2;"></i>Facebook URL
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:#e7f0fd; color:#1877f2; border-color:#c5d9f7;">fb.com/</span>
                                    <input type="url" name="social_facebook" class="form-control" style="border-color:#c5d9f7;"
                                           value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/yourpage">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-youtube me-1" style="color:#ff0000;"></i>YouTube URL
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:#fde7e7; color:#ff0000; border-color:#f7c5c5;">yt</span>
                                    <input type="url" name="social_youtube" class="form-control" style="border-color:#f7c5c5;"
                                           value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/@channel">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-chat-dots me-1" style="color:#0084ff;"></i>Zalo URL
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:#e7f4ff; color:#0084ff; border-color:#c5def7;">za</span>
                                    <input type="url" name="social_zalo" class="form-control" style="border-color:#c5def7;"
                                           value="{{ $settings['social_zalo'] ?? '' }}" placeholder="https://zalo.me/0xxxxxxxxx">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-telegram me-1" style="color:#0088cc;"></i>Telegram URL
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:#e7f5ff; color:#0088cc; border-color:#c5e5f7;">tg</span>
                                    <input type="url" name="social_telegram" class="form-control" style="border-color:#c5e5f7;"
                                           value="{{ $settings['social_telegram'] ?? '' }}" placeholder="https://t.me/username">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== TAB 3: VẬN CHUYỂN & THANH TOÁN ===== --}}
        <div class="tab-pane fade" id="tab-shipping">
            <div class="card rounded-top-0" style="border-top:3px solid #0f3460;">
                <div class="card-body p-4">
                    <div class="row g-4">
        
                        {{-- LOGO --}}
                        <div class="col-md-4">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    Logo Website
                                </label>
        
                                <input type="file" name="site_logo" class="form-control">
        
                                @if(!empty($settings['site_logo']))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$settings['site_logo']) }}" height="50">
                                    </div>
                                @endif
                            </div>
                        </div>
        
                        {{-- FAVICON --}}
                        <div class="col-md-4">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    Favicon
                                </label>
        
                                <input type="file" name="site_favicon" class="form-control">
        
                                @if(!empty($settings['site_favicon']))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'. $settings['site_favicon']) }}" height="40">
                                    </div>
                                @endif
                            </div>
                        </div>
        
                        {{-- FOOTER LOGO --}}
                        <div class="col-md-4">
                            <div class="setting-group">
                                <label class="form-label fw-semibold">
                                    Logo Footer
                                </label>
        
                                <input type="file" name="site_footer_logo" class="form-control">
        
                                @if(!empty($settings['site_footer_logo']))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'. $settings['site_footer_logo']) }}" height="50">
                                    </div>
                                @endif
                            </div>
                        </div>
        
                    </div>
                </div>
            </div>
        </div>
    </div>{{-- end tab-content --}}

    {{-- SAVE BUTTON --}}
    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="reset" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Đặt Lại
        </button>
        <button type="submit" class="btn btn-save-settings">
            <i class="bi bi-check-circle me-1"></i>Lưu Cài Đặt
        </button>
    </div>
</form>
@endsection

@push('styles')
<style>
/* ===== Settings Theme ===== */
.setting-group .form-label { color: #1a2a4a; font-size: .875rem; margin-bottom: .4rem; }
.setting-group .form-control, .setting-group .form-select {
    border-radius: 8px; font-size: .9rem;
    border-color: #dde3f0; background: #fafbff;
    transition: border-color .2s, box-shadow .2s;
}
.setting-group .form-control:focus {
    border-color: #0f3460;
    box-shadow: 0 0 0 3px rgba(15,52,96,.12);
    background: #fff;
}

/* Nav tabs */
.nav-tabs .nav-link {
    color: #6c757d; border-radius: 8px 8px 0 0;
    padding: .65rem 1.2rem; border: 1px solid #dee2e6;
    border-bottom: none; background: #f8f9fa;
    transition: all .2s;
}
.nav-tabs .nav-link.active {
    color: #0f3460; background: #fff;
    border-top: 3px solid #0f3460;
    font-weight: 700;
}
.nav-tabs .nav-link:hover:not(.active) {
    background: #e9ecef; color: #495057;
}

/* Card inside tab */
.tab-pane .card { border-radius: 0 8px 8px 8px; }

/* Save button */
.btn-save-settings {
    background: linear-gradient(135deg, #0f3460, #16213e);
    color: #fff; border: none; border-radius: 8px;
    padding: .55rem 2rem; font-weight: 600;
    transition: opacity .2s, transform .15s;
}
.btn-save-settings:hover { opacity: .88; transform: translateY(-1px); color: #fff; }
</style>
@endpush
