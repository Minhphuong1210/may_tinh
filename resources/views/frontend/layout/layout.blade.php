<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="robots" content="index,follow" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $settings['site_name'] ?? config('app.name', 'Laptop World'))</title>
    <meta name="description" content="@yield('description', $settings['site_slogan'] ?? 'Website bán máy tính, laptop, linh kiện uy tín')">

    <link rel="shortcut icon" href="{{ asset($settings['site_favicon'] ?? 'laptopworld.vn/static/assets/default/images/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('laptopworld.vn/static/assets/default/script/libbrary8caa.css') }}?v=02-01-2025">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:700|Roboto:400,500,700&display=swap&subset=vietnamese" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('laptopworld.vn/static/assets/default/script/style8caa.css') }}?v=02-01-2025">
    <link rel="stylesheet" href="{{ asset('laptopworld.vn/static/assets/default/script/style_update17042021dafe.css') }}?v=07-05-2025-1">

    <style>
        .flash-message { padding: 10px 15px; margin: 10px 0; border-radius: 4px; font-size: 14px; }
        .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .flash-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .flash-info    { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }

        /* ======= Product Card ======= */
        .product-list   { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        @media(max-width:992px){ .product-list { grid-template-columns: repeat(3,1fr); } }
        @media(max-width:600px){ .product-list { grid-template-columns: repeat(2,1fr); } }

        .product-item   { background: #fff; border: 1px solid #e5e5e5; border-radius: 6px; overflow: hidden; transition: box-shadow .2s; position: relative; }
        .product-item:hover { box-shadow: 0 4px 16px rgba(0,0,0,.12); }

        .product-img    { display: block; overflow: hidden; position: relative; aspect-ratio: 4/3; }
        .product-img img { width: 100%; height: 100%; object-fit: contain; padding: 8px; transition: transform .3s; }
        .product-item:hover .product-img img { transform: scale(1.05); }

        .badge-sale, .badge-hot { position: absolute; top: 8px; left: 8px; padding: 2px 7px; border-radius: 3px; font-size: 11px; font-weight: 700; z-index: 1; }
        .badge-sale { background: #e62e04; color: #fff; }
        .badge-hot  { background: #ff8c00; color: #fff; top: 30px; }

        .product-info   { padding: 10px 12px 14px; }
        .product-name   { display: block; font-size: 13px; font-weight: 600; color: #333; text-decoration: none; margin-bottom: 6px; line-height: 1.4; min-height: 36px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .product-name:hover { color: #e62e04; }

        .product-price  { margin-bottom: 8px; }
        .price-new      { color: #e62e04; font-size: 16px; font-weight: 700; }
        .price-old      { color: #999; font-size: 12px; text-decoration: line-through; margin-left: 6px; }

        .btn-add-cart   { width: 100%; background: #e62e04; color: #fff; border: none; padding: 7px 0; font-size: 13px; font-weight: 600; border-radius: 4px; cursor: pointer; transition: background .2s; }
        .btn-add-cart:hover { background: #c0250d; }
        .btn-add-cart.loading { background: #999; cursor: not-allowed; }

/* ===== MENU DANH MỤC ===== */

/* Cha */
#main-menu {
    position: relative;
}

/* Title */
#main-menu .title {
    background: #e62e04;
    color: #fff;
   
    font-weight: 700;
    cursor: pointer;
}

/* Ẩn menu mặc định */
#main-menu .list {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 260px;
    background: #fff;
    border: 1px solid #e5e5e5;
    box-shadow: 0 4px 12px rgba(0,0,0,.15);
    z-index: 9999;
}

/* Hover hiện menu */
#main-menu:hover .list {
    display: block;
}

/* Item */
#main-menu .list .item a {
    display: block;
    padding: 10px 15px;
    font-size: 13px;
    color: #333;
    text-decoration: none;
}

/* Hover item */
#main-menu .list .item:hover {
    background: #fff5f5;
}

/* ===== SUB MENU ===== */

.sub-menu {
    display: none;
    position: absolute;
    left: 100%;
    top: 0;
    min-width: 220px;
    background: #fff;
    border: 1px solid #e5e5e5;
    box-shadow: 2px 4px 12px rgba(0,0,0,.15);
    z-index: 9999;
}

/* Hover hiện submenu */
#main-menu .list .item:hover > .sub-menu {
    display: block;
}

/* Link submenu */
.sub-menu a {
    display: block;
    padding: 8px 15px;
    font-size: 13px;
    color: #333;
}

/* Hover submenu */
.sub-menu a:hover {
    background: #f8f9fa;
    color: #1a202c;
}

/* ===== HORIZONTAL MENU ===== */
nav .container { display: flex; align-items: center; }
.horizontal-menu { display: flex; margin-left: 20px; }
.horizontal-menu a {
    color: #fff;
    text-decoration: none;
    padding: 0 15px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    transition: color .2s;
    line-height: 44px;
}
.horizontal-menu a:hover, .horizontal-menu a.active {
    color: #ffd700;
}

@media (max-width: 768px) {
    .horizontal-menu { display: none; }
}

/* ===== PREMIUM COLOR REFINEMENT ===== */
:root {
    --primary-color: #0c3483; /* Deep Navy */
    --accent-color: #1a202c;
    --hover-color: #1e3a8a;
    --text-dark: #2d3748;
    --bg-light: #f7fafc;
}đổi 

body { color: var(--text-dark); background: var(--bg-light); }
nav { background: var(--primary-color) !important; height: 44px; }
#main-menu .title { 
    background: #062a6b !important; /* Slightly darker for contrast */
    padding: 0 20px; 
    line-height: 44px; 
    height: 44px;
    display: block;
}
.horizontal-menu a { height: 44px; line-height: 44px; }
.product-name:hover { color: var(--primary-color); }
.price-new { color: #c53030; }
.btn-add-cart { background: var(--primary-color); }
.btn-add-cart:hover { background: var(--hover-color); }
.badge-sale { background: #c53030; }
.section-title-line { background: var(--primary-color); }
.section-viewall { color: var(--primary-color); }
#cart-fixed { background: var(--primary-color) !important; }
.login a, .login form button { color: #fff !important; }
#top { background: #1a202c; color: #fff; }
#top .red { color: #fff !important; }
.services-top a i { color: #ffd700; }
header #header-right .item b { color: var(--primary-color); }
header #header-right .item i { color: var(--primary-color); }
.search-btn { background: var(--primary-color) !important; color: #fff; }
#main-menu .list { border-top: 2px solid var(--primary-color); }
#mobile-menu-btn { background: var(--primary-color) !important; border:none; color:#fff; }

/* Custom Pagination Styling */
.pagination { margin: 25px 0; justify-content: center; gap: 5px; }
.pagination .page-item .page-link { 
    color: var(--primary-color); 
    border-radius: 6px; 
    border: 1px solid #dee2e6;
    padding: 8px 16px;
    font-weight: 600;
}
.pagination .page-item.active .page-link { 
    background-color: var(--primary-color); 
    border-color: var(--primary-color); 
    color: #fff; 
}
.pagination .page-item .page-link:hover { 
    background-color: var(--bg-light); 
    color: var(--hover-color); 
}

.login form button { color: var(--primary-color) !important; font-weight: 700; }

        /* AJAX Search Styles */
        .main-search { position: relative; }
        .autocomplete-suggestions { 
            position: absolute; 
            top: 100%; 
            left: 0; 
            width: 100%; 
            background: #fff; 
            border: 1px solid #ddd; 
            border-radius: 0 0 6px 6px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            z-index: 10001; 
            display: none; 
            margin-top: 2px;
            overflow: hidden;
        }
    </style>
    @stack('styles')
</head>
<body>

<div id="tooltip"></div>

{{-- Danh mục fixed bên trái --}}
@include('frontend.layout.partials.category-fixed')

{{-- Social fixed --}}
@include('frontend.layout.partials.social-fixed')

{{-- Popups --}}
@include('frontend.layout.partials.popups')

<div class="global-container">

    {{-- Banner fix left/right --}}
    @include('frontend.layout.partials.side-banners')

    {{-- Cart fixed --}}
    <div id="cart-fixed" onclick="location.href='{{ route('cart.index') }}'">
        <i class="fa fa-shopping-cart"></i>
        <p>Giỏ hàng của bạn <br><b>Có <span class="shopping-cart-item">{{ session('cart') ? count(session('cart')) : 0 }}</span> sản phẩm</b></p>
    </div>

    {{-- Top bar --}}
    <section id="top">
        <div class="container">
            <div class="services-top">
                <a href="#"><i class="icon icon-service-1"></i> Cam kết giá tốt nhất</a>
                <a href="#"><i class="icon icon-service-2"></i> Miễn phí vận chuyển</a>
                <a href="#"><i class="icon icon-service-3"></i> Thanh toán khi nhận hàng</a>
                <a href="#"><i class="icon icon-service-4"></i> Đổi trả trong 7 ngày</a>
                <a href="#"><i class="icon icon-service-5"></i> Bảo hành tận nơi</a>
            </div>
            <a href="{{ route('cart.index') }}" class="cart float-right ml-3">
                <i class="fa fa-shopping-cart red"></i>
                Giỏ hàng (<b class="shopping-cart-item red">{{ session('cart') ? count(session('cart')) : 0 }}</b>)
            </a>
            <div class="login float-right">
                <i class="fa fa-user red"></i>
                @auth
                    <a href="{{ route('profile.index') }}" title="Hồ sơ cá nhân"><b>{{ auth()->user()->name }}</b></a> /
                    <a href="{{ route('my-orders.index') }}">Đơn hàng</a> /
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" style="background:none;border:none;color:#e62e04;cursor:pointer;padding:0;font-size:13px;">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Đăng nhập</a> /
                    <a href="{{ route('register') }}">Đăng ký</a>
                @endauth
            </div>
        </div>
    </section>


{{-- {{ dd($settings) }} --}}

    {{-- Header --}}
    <header id="header">
        <div class="container">
            <a href="{{ route('home') }}" class="logo" style="margin-top:15px">
                <img src="{{ asset('storage/'. $settings['site_logo'] ?? 'laptopworld.vn/static/assets/default/images/logo.png') }}" alt="{{ $settings['site_name'] ?? 'Laptop World' }}" style="height:60px;">
            </a>
            <div class="main-search">
                <form name="search" action="{{ route('products.index') }}" method="GET">
                    <div class="form-search">
                        <input type="text" name="q" id="text-search" placeholder="Nhập từ khóa tìm kiếm"
                               value="{{ request('q') }}" autocomplete="off">
                        <button type="submit" class="search-btn fa fa-search"></button>
                    </div>
                </form>
                <div class="autocomplete-suggestions" id="js-seach-holder"></div>
            </div>
            <div id="header-right">
                <a class="item hotline" href="tel:{{ str_replace(['.', ' '], '', $settings['site_phone'] ?? '0961560888') }}">
                    <i class="icon fa fa-volume-control-phone"></i>
                    <span>Mua hàng online</span><b>{{ $settings['site_phone'] ?? '0961560888' }}</b>
                </a>
                <a href="{{ route('cart.index') }}" class="item buildpc">
                    <i class="fa fa-shopping-cart"></i>
                    <b>Giỏ hàng (<span class="shopping-cart-item">{{ session('cart') ? count(session('cart')) : 0 }}</span>)</b>
                </a>
            </div>
        </div>
    </header>

    {{-- Navigation --}}
    <nav>
        <div class="container">
            <div id="main-menu">
                <div class="title">DANH MỤC SẢN PHẨM &nbsp;<i class="fa fa-caret-down"></i></div>
                <div class="list">



                    @foreach($globalCategories ?? [] as $cat)
                    <div class="item" style="position:relative;">
                        <a href="{{ route('products.category', $cat->slug) }}">
                            @if($cat->image)
                                <img src="{{ asset('storage/' . $cat->image) }}" width="15px">
                            @endif
                            <span>{{ $cat->name }}</span>
                        </a>
            
                        @if($cat->children->count())
                        <i class="fa fa-angle-right" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);"></i>
            
                        <div class="sub-menu">
                            @foreach($cat->children as $child)
                                <a href="{{ route('products.category', $child->slug) }}" class="cat2">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="horizontal-menu">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.index') ? 'active' : '' }}">Tất cả sản phẩm</a>
                <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.index') ? 'active' : '' }}">Tin tức</a>
                <a href="{{ route('promotions.index') }}" class="{{ request()->routeIs('promotions.index') ? 'active' : '' }}">Khuyến mại</a>
                <a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.index') ? 'active' : '' }}">Liên hệ</a>
            </div>
            <!-- <div id="mobile-menu-btn" class="mobile-menu-btn">
                <i class="fa fa-bars"></i> Menu
            </div> -->
        </div>
    </nav>

    <style>
    #main-menu .list .item:hover > .sub-menu { display:block !important; }
    #main-menu .list .item > .sub-menu a:hover { background:#fff5f5; color:#e62e04 !important; }
    </style>

    {{-- Flash messages --}}
    <div class="container" style="margin-top:8px;">
        @if(session('success'))
            <div class="flash-message flash-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-message flash-error">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="flash-message flash-info">{{ session('info') }}</div>
        @endif
    </div>

    {{-- Main content --}}
    @yield('content')

    {{-- Footer --}}
    @include('frontend.layout.footer')

</div>{{-- /.global-container --}}

<script>
const _csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function updateCartCount(count) {
    document.querySelectorAll('.shopping-cart-item').forEach(el => el.textContent = count);
}

/**
 * Thêm vào giỏ hàng (dùng chung cho product card và detail page)
 * @param {number} productId
 * @param {HTMLElement|null} btn  - nút bấm (để hiện loading)
 * @param {number} qty            - số lượng (mặc định 1)
 * @param {boolean} redirect      - chuyển thẳng đến checkout hay không
 * @param {number|null} variantId - ID biến thể (nếu có)
 */
function addToCart(productId, btn, qty = 1, redirect = false, variantId = null) {
    if (btn) { btn.classList.add('loading'); btn.disabled = true; }

    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': _csrfToken
        },
        body: JSON.stringify({ 
            product_id: productId, 
            qty: parseInt(qty),
            variant_id: variantId 
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.cart_count);
            if (redirect) {
                window.location.href = '{{ route("checkout.index") }}';
            } else {
                showToast(data.message || 'Đã thêm vào giỏ hàng!', 'success');
            }
        } else {
            showToast('Có lỗi xảy ra!', 'error');
        }
    })
    .catch(() => showToast('Lỗi kết nối!', 'error'))
    .finally(() => {
        if (btn) { btn.classList.remove('loading'); btn.disabled = false; }
    });
}

function showToast(msg, type) {
    const toast = document.createElement('div');
    toast.textContent = msg;
    toast.style.cssText = `position:fixed;bottom:20px;right:20px;z-index:9999;padding:12px 20px;border-radius:6px;font-size:14px;font-weight:600;box-shadow:0 4px 12px rgba(0,0,0,.2);transition:opacity .4s;
        background:${type === 'success' ? '#28a745' : '#dc3545'};color:#fff;`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 400); }, 2500);
}

// AJAX Search Script
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById('text-search');
    const searchHolder = document.getElementById('js-seach-holder');
    let timeout = null;

    if (searchInput && searchHolder) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim();
            clearTimeout(timeout);

            if (q.length < 2) {
                searchHolder.innerHTML = '';
                searchHolder.style.display = 'none';
                return;
            }

            timeout = setTimeout(() => {
                fetch(`{{ route('products.search-ajax') }}?q=${encodeURIComponent(q)}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.html) {
                            searchHolder.innerHTML = data.html;
                            searchHolder.style.display = 'block';
                        } else {
                            searchHolder.style.display = 'none';
                        }
                    })
                    .catch(err => console.error('Search error:', err));
            }, 300);
        });

        // Close when clicking outside
        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !searchHolder.contains(e.target)) {
                searchHolder.style.display = 'none';
            }
        });

        // Re-open when focusing if there's content
        searchInput.addEventListener('focus', function () {
            if (searchHolder.innerHTML.trim() !== '') {
                searchHolder.style.display = 'block';
            }
        });
    }
});
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const title = document.querySelector("#main-menu .title");
        const menu = document.querySelector("#main-menu .list");
    
        title.addEventListener("click", function (e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
            }
        });
    });
    </script>
    {{-- Chatbot --}}
    @include('frontend.layout.partials.chatbot')

    @stack('scripts')
</body>
</html>
