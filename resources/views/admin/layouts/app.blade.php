<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Web Máy Tính</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { background: #f0f2f5; }
        #sidebar {
            width: var(--sidebar-width); min-height: 100vh;
            background: linear-gradient(160deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            position: fixed; top: 0; left: 0; z-index: 1000; overflow-y: auto;
            transition: transform .3s;
        }
        #sidebar .brand { padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        #sidebar .brand a { color: #fff; text-decoration: none; font-size: 1.2rem; font-weight: 700; }
        #sidebar .nav-label { color: rgba(255,255,255,.4); font-size: .7rem; text-transform: uppercase;
            letter-spacing: .1rem; padding: .75rem 1.25rem .25rem; }
        #sidebar .nav-link { color: rgba(255,255,255,.75); padding: .6rem 1.25rem;
            border-radius: .5rem; margin: .1rem .75rem; display: flex; align-items: center; gap: .6rem;
            transition: all .2s; font-size: .9rem; }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,.12); color: #fff; }
        #sidebar .nav-link i { font-size: 1rem; width: 20px; text-align: center; }
        #main { margin-left: var(--sidebar-width); }
        #topbar { background: #fff; padding: .75rem 1.5rem; border-bottom: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 999; }
        .content-area { padding: 1.5rem; }
        .card { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .card-header { background: transparent; border-bottom: 1px solid #f0f0f0; font-weight: 600; padding: 1rem 1.25rem; }
        .table thead th { background: #f8f9fa; font-size: .8rem; text-transform: uppercase;
            letter-spacing: .05rem; color: #6c757d; border-bottom: 2px solid #dee2e6; }
        .badge { font-size: .75rem; }
        .btn-action { padding: .25rem .6rem; font-size: .8rem; }
        @media(max-width:768px) { #sidebar { transform: translateX(-100%); } #main { margin-left: 0; } }

        #sidebar {
    height: 100vh;
    display: flex;
    flex-direction: column;
}

/* phần header */
#sidebar .brand {
    flex-shrink: 0;
}

/* phần menu scroll */
#sidebar nav {
    flex: 1;
    overflow-y: auto;
}

    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<div id="sidebar">
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-pc-display-horizontal me-2"></i>Web Máy Tính
        </a>
        <div class="text-white-50 small mt-1">Admin Panel</div>
    </div>

    <nav class="py-2">
        <div class="nav-label">Tổng Quan</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-label">Danh Mục</div>
        <a href="{{ route('admin.banners.index') }}" class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
            <i class="bi bi-image"></i> Banners
        </a>
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap"></i> Danh Mục
        </a>
        <a href="{{ route('admin.brands.index') }}" class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
            <i class="bi bi-award"></i> Thương Hiệu
        </a>

        <div class="nav-label">Sản Phẩm</div>
        <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Sản Phẩm
        </a>

        <div class="nav-label">Bán Hàng</div>
        <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i> Đơn Hàng
        </a>
        <a href="{{ route('admin.promotions.index') }}" class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> Khuyến Mãi
        </a>

        <div class="nav-label">Nội Dung</div>
        <a href="{{ route('admin.posts.index') }}" class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
            <i class="bi bi-file-text"></i> Bài Viết
        </a>

        <div class="nav-label">Quản Trị</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Người Dùng
        </a>
        <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Roles & Quyền
        </a>
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Cài Đặt
        </a>
    </nav>
</div>

{{-- MAIN --}}
<div id="main">
    {{-- TOPBAR --}}
    <div id="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-md-none" onclick="document.getElementById('sidebar').style.transform='translateX(0)'">
                <i class="bi bi-list"></i>
            </button>
            <nav aria-label="breadcrumb" class="mb-0">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ auth()->user()->name ?? 'Admin' }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </button>
            </form>
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')
</body>
</html>
