@extends('frontend.layout.layout')

@section('title', 'Thông tin cá nhân - Laptop World')

@section('content')
<div class="container" style="margin-top:20px; margin-bottom:40px;">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="profile-sidebar">
                <div class="user-brief">
                    <div class="avatar-circle">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <div class="name">{{ $user->name }}</div>
                        <div class="email text-muted">{{ $user->email }}</div>
                    </div>
                </div>
                
                <ul class="profile-menu">
                    <li>
                        <a href="{{ route('profile.index') }}" class="active">
                            <i class="fa fa-user-circle"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('my-orders.index') }}">
                            <i class="fa fa-shopping-bag"></i> Đơn hàng của tôi
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fa fa-sign-out"></i> Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-lg-9 col-md-8">
            <div class="profile-content-card">
                <h2 class="card-title">Cập nhật thông tin cá nhân</h2>
                <p class="card-subtitle">Quản lý các thông tin cá nhân để bảo mật tài khoản tốt hơn</p>

                @if(session('success'))
                    <div class="alert alert-success mt-3 shadow-sm border-0">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" class="mt-4">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Địa chỉ Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled style="background:#f8f9fa;">
                            <small class="text-muted">Không thể thay đổi email đã đăng ký.</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Địa chỉ nhận hàng</label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" 
                                   value="{{ old('address', $user->address) }}">
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4" style="opacity: 0.1;">
                    <h5 class="mb-3" style="font-weight: 700; color: #334155;"><i class="fa fa-lock"></i> Đổi mật khẩu (Nếu có)</h5>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Mật khẩu mới</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Để trống nếu không đổi">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Xác nhận mật khẩu mới</label>
                            <input type="password" name="password_confirmation" class="form-control" 
                                   placeholder="Nhập lại mật khẩu mới">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-save-profile">
                        <i class="fa fa-save"></i> LƯU THAY ĐỔI
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* CSS Sidebar */
.profile-sidebar {
    background: #fff; border-radius: 12px; overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;
}
.user-brief {
    padding: 24px; border-bottom: 1px solid #f0f0f0; background: #fcfcfc;
    display: flex; align-items: center; gap: 15px;
}
.avatar-circle {
    width: 60px; height: 60px; border-radius: 50%;
    background: var(--primary-color); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; font-weight: 700;
}
.user-meta .name { font-weight: 700; color: #333; font-size: 16px; margin-bottom: 2px; }
.user-meta .email { font-size: 13px; word-break: break-all; }

.profile-menu { list-style: none; padding: 10px 0; margin: 0; }
.profile-menu li a, .profile-menu li .logout-btn {
    display: flex; align-items: center; gap: 12px; padding: 12px 24px;
    font-size: 14px; font-weight: 600; color: #555; text-decoration: none;
    transition: all 0.2s; background: none; border: none; width: 100%; text-align: left;
}
.profile-menu li a:hover, .profile-menu li .logout-btn:hover { background: #f0f7ff; color: var(--primary-color); }
.profile-menu li a.active { background: #f0f7ff; color: var(--primary-color); border-right: 3px solid var(--primary-color); }
.profile-menu li a i, .profile-menu li .logout-btn i { font-size: 18px; width: 22px; text-align: center; color: #94a3b8; }
.profile-menu li a.active i { color: var(--primary-color); }

/* CSS Content Card */
.profile-content-card {
    background: #fff; border-radius: 12px; padding: 32px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;
}
.card-title { font-size: 20px; font-weight: 800; color: #1e293b; margin-bottom: 6px; }
.card-subtitle { font-size: 14px; color: #64748b; margin-bottom: 20px; }

.form-control {
    border-radius: 10px; padding: 11px 15px; border: 1.5px solid #e2e8f0;
    transition: all 0.2s; font-size: 14px;
}
.form-control:focus {
    border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(12, 52, 131, 0.1); outline: none;
}
.btn-save-profile {
    background: var(--primary-color); color: #fff; border: none;
    padding: 12px 30px; border-radius: 10px; font-weight: 700;
    font-size: 15px; cursor: pointer; transition: all 0.25s;
    box-shadow: 0 4px 12px rgba(12, 52, 131, 0.2);
}
.btn-save-profile:hover {
    background: var(--hover-color); transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(12, 52, 131, 0.3); color: #fff;
}
</style>
@endpush
