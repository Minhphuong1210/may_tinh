@extends('frontend.layout.layout')

@section('title', 'Laptop World - Mua laptop, máy tính, linh kiện uy tín')

@section('content')

{{-- ===== BANNER SECTION ===== --}}
<div class="container" style="margin-top:15px; margin-bottom:25px;">
    <div class="banner-grid" style="display:grid; grid-template-columns: 8fr 3fr; gap:15px;">
        
        {{-- SLIDER CHÍNH --}}
        <div class="main-slider-wrap" style="position:relative;">
            <div class="ht-slider" id="main-slider" style="border-radius:10px; overflow:hidden; position:relative; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                @forelse($banners as $i => $banner)
                <div class="slide-item {{ $i === 0 ? 'active' : '' }}" style="{{ $i > 0 ? 'display:none;' : '' }}">
                    <a href="{{ $banner->link ?: '#' }}">
                        @php
                            $bImg = $banner->image;
                            if (str_starts_with($bImg, 'http')) {
                                $bPath = $bImg;
                            } elseif (str_contains($bImg, 'image/') || str_contains($bImg, 'image2/')) {
                                $bPath = asset($bImg);
                            } else {
                                $cleanPath = ltrim($bImg, '/');
                                // Nếu chưa có storage/ thì thêm vào
                                if (!str_starts_with($cleanPath, 'storage/')) {
                                    $bPath = asset('storage/' . $cleanPath);
                                } else {
                                    $bPath = asset($cleanPath);
                                }
                            }
                        @endphp
                        <img src="{{ $bPath }}" alt="{{ $banner->title }}"
                             style="width:100%; display:block; height:450px; object-fit:cover;">
                    </a>
                </div>
                @empty
                <div class="slide-item active" style="background:linear-gradient(135deg,var(--primary-color),#3182ce); height:450px; display:flex; align-items:center; justify-content:center; color:#fff; text-align:center; padding:40px;">
                    <div>
                        <h2 style="font-size:24px; font-weight:800; margin-bottom:10px;">KHUYẾN MẠI CỰC KHỦNG</h2>
                        <p>Mua ngay để nhận ưu đãi lên đến 50%</p>
                    </div>
                </div>
                @endforelse

                @if($banners->count() > 1)
                <button class="slide-prev" onclick="mainSlider.move(-1)" style="left:15px; opacity:0; transition:opacity 0.3s;">&#10094;</button>
                <button class="slide-next" onclick="mainSlider.move(1)" style="right:15px; opacity:0; transition:opacity 0.3s;">&#10095;</button>
                @endif
            </div>

            {{-- Bottom Navigation Bar for Main Slider --}}
            @if($banners->count() > 0)
            <div class="slider-bottom-nav" style="display:grid; grid-template-columns: repeat({{ $banners->count() }}, 1fr); gap:5px; margin-top:10px;">
                @foreach($banners as $i => $banner)
                <div class="nav-item {{ $i === 0 ? 'active' : '' }}" onclick="mainSlider.to({{ $i }})" 
                     style="background:#fff; border:1px solid #eee; border-radius:6px; padding:8px 5px; cursor:pointer; text-align:center; font-size:11px; font-weight:700; color:#555; transition:all 0.3s; line-height:1.3; min-height:45px; display:flex; align-items:center; justify-content:center;">
                    {{ strtoupper($banner->title) }}
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- SIDE BANNERS --}}
        <div class="side-banners-wrap" style="display:flex; flex-direction:column; gap:15px;">
            {{-- Side Top Slider --}}
            <div class="side-slider" id="side-top-slider" style="flex:1; border-radius:10px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); position:relative;">
                @forelse($sideTopBanners as $i => $banner)
                <div class="side-slide-item {{ $i === 0 ? 'active' : '' }}" style="{{ $i > 0 ? 'display:none;' : '' }}">
                    <a href="{{ $banner->link ?: '#' }}">
                        @php
                            $bImgTop = $banner->image;
                            if (str_starts_with($bImgTop, 'http')) {
                                $bPathTop = $bImgTop;
                            } elseif (str_starts_with($bImgTop, 'image/') || str_starts_with($bImgTop, 'image2/')) {
                                $bPathTop = asset($bImgTop);
                            } else {
                                $cleanPath = str_replace('storage/', '', $bImgTop);
                                $bPathTop = asset('storage/' . $cleanPath);
                            }
                        @endphp
                        <img src="{{ $bPathTop }}" alt="{{ $banner->title }}" style="width:100%; height:245px; object-fit:cover; display:block;">
                    </a>
                </div>
                @empty
                <div style="background:#eee; height:245px; display:flex; align-items:center; justify-content:center; font-size:12px; color:#999;">Banner Side Top</div>
                @endforelse
            </div>

            {{-- Side Bottom Slider --}}
            <div class="side-slider" id="side-bottom-slider" style="flex:1; border-radius:10px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); position:relative;">
                @forelse($sideBottomBanners as $i => $banner)
                <div class="side-slide-item {{ $i === 0 ? 'active' : '' }}" style="{{ $i > 0 ? 'display:none;' : '' }}">
                    <a href="{{ $banner->link ?: '#' }}">
                        @php
                            $bImgBot = $banner->image;
                            if (str_starts_with($bImgBot, 'http')) {
                                $bPathBot = $bImgBot;
                            } elseif (str_starts_with($bImgBot, 'image/') || str_starts_with($bImgBot, 'image2/')) {
                                $bPathBot = asset($bImgBot);
                            } else {
                                $cleanPath = str_replace('storage/', '', $bImgBot);
                                $bPathBot = asset('storage/' . $cleanPath);
                            }
                        @endphp
                        <img src="{{ $bPathBot }}" alt="{{ $banner->title }}" style="width:100%; height:245px; object-fit:cover; display:block;">
                    </a>
                </div>
                @empty
                <div style="background:#ddd; height:245px; display:flex; align-items:center; justify-content:center; font-size:12px; color:#999;">Banner Side Bottom</div>
                @endforelse
            </div>

        </div>
    </div>
</div>

<style>
.main-slider-wrap:hover .slide-prev, .main-slider-wrap:hover .slide-next { opacity:1 !important; }
.slider-bottom-nav .nav-item.active { background: #e53e3e !important; color:#fff !important; border-color:#e53e3e !important; }
.slider-bottom-nav .nav-item:hover:not(.active) { background:#f7fafc; border-color:var(--primary-color); }

@media (max-width: 992px) {
    .banner-grid { grid-template-columns: 1fr !important; }
    .side-banners-wrap { display:none !important; }
}
</style>


{{-- ===== SẢN PHẨM NỔI BẬT ===== --}}
@if($featuredProducts->count())
<div class="container" style="margin-bottom:25px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title"><i class="fa fa-fire" style="color:#ff8c00;"></i> &nbsp;SẢN PHẨM NỔI BẬT</h2>
        <div class="section-title-line"></div>
        <a href="{{ route('products.index') }}" class="section-viewall">Xem tất cả →</a>
    </div>
    <div class="product-list">
        @foreach($featuredProducts as $product)
            @include('frontend.products._product-card', ['product' => $product])
        @endforeach
    </div>
</div>
@endif

{{-- ===== SẢN PHẨM MỚI NHẤT ===== --}}
@if($newProducts->count())
<div class="container" style="margin-bottom:30px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title"><i class="fa fa-bolt" style="color:#e62e04;"></i> &nbsp;SẢN PHẨM MỚI NHẤT</h2>
        <div class="section-title-line"></div>
        <a href="{{ route('products.index') }}" class="section-viewall">Xem tất cả →</a>
    </div>
    <div class="product-list">
        @foreach($newProducts as $product)
            @include('frontend.products._product-card', ['product' => $product])
        @endforeach
    </div>
</div>
@endif

{{-- ===== SẢN PHẨM THEO TỪNG DANH MỤC ===== --}}
@foreach($categoryProducts as $cat)
<div class="container cat-section" style="margin-bottom:32px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title">
            @if($cat->image)
                <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" style="height:22px;width:22px;object-fit:cover;border-radius:3px;vertical-align:middle;margin-right:6px;">
            @else
                <i class="fa fa-th-large" style="color:#e62e04;"></i>&nbsp;
            @endif
            {{ strtoupper($cat->name) }}
        </h2>
        <div class="section-title-line"></div>
        <a href="{{ route('products.category', $cat->slug) }}" class="section-viewall">Xem tất cả →</a>
    </div>
    <div class="product-list">
        @foreach($cat->products as $product)
            @include('frontend.products._product-card', ['product' => $product])
        @endforeach
    </div>
</div>
@endforeach

{{-- ===== THƯƠNG HIỆU NỔI BẬT ===== --}}
@if($brands->count())
<div class="container" style="margin-bottom:30px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title"><i class="fa fa-certificate" style="color:var(--primary-color);"></i> &nbsp;THƯƠNG HIỆU NỔI BẬT</h2>
        <div class="section-title-line"></div>
    </div>
    <div class="brand-grid">
        @foreach($brands as $brand)
        <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" class="brand-item" title="{{ $brand->name }}">
            @if($brand->logo)
                <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" loading="lazy">
            @else
                <span class="brand-text">{{ $brand->name }}</span>
            @endif
        </a>
        @endforeach
    </div>
</div>
@endif

{{-- ===== TẠI SAO CHỌN CHÚNG TÔI ===== --}}
<div class="why-us-section">
    <div class="container">
        <div class="section-title-wrap" style="justify-content:center; margin-bottom:24px;">
            <div class="section-title-line"></div>
            <h2 class="section-title"><i class="fa fa-star" style="color:#ff8c00;"></i> &nbsp;TẠI SAO CHỌN CHÚNG TÔI</h2>
            <div class="section-title-line"></div>
        </div>
        <div class="why-us-grid">
            <div class="why-us-card">
                <div class="why-us-icon" style="background:#f0f7ff;">
                    <i class="fa fa-shield" style="color:var(--primary-color);"></i>
                </div>
                <h3>Bảo Hành Chính Hãng</h3>
                <p>100% sản phẩm chính hãng, bảo hành theo tiêu chuẩn nhà sản xuất, hỗ trợ bảo hành tận nơi.</p>
            </div>
            <div class="why-us-card">
                <div class="why-us-icon" style="background:#f0f8ff;">
                    <i class="fa fa-truck" style="color:#1a6fdf;"></i>
                </div>
                <h3>Miễn Phí Vận Chuyển</h3>
                <p>Giao hàng toàn quốc, miễn phí ship cho đơn từ 500.000đ, nhận hàng trong 1–3 ngày.</p>
            </div>
            <div class="why-us-card">
                <div class="why-us-icon" style="background:#f0fff4;">
                    <i class="fa fa-money" style="color:#28a745;"></i>
                </div>
                <h3>Thanh Toán Linh Hoạt</h3>
                <p>Thanh toán COD, chuyển khoản, thẻ ATM hoặc trả góp 0% lãi suất qua thẻ tín dụng.</p>
            </div>
            <div class="why-us-card">
                <div class="why-us-icon" style="background:#fffbf0;">
                    <i class="fa fa-refresh" style="color:#ff8c00;"></i>
                </div>
                <h3>Đổi Trả Dễ Dàng</h3>
                <p>Đổi trả trong 7 ngày nếu lỗi nhà sản xuất, quy trình đơn giản, không phát sinh phí.</p>
            </div>
        </div>
    </div>
</div>

{{-- ===== DANH MỤC NỔI BẬT ===== --}}
@if(isset($globalCategories) && $globalCategories->count())
<div class="container" style="margin-bottom:30px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title"><i class="fa fa-th-large" style="color:var(--primary-color);"></i> &nbsp;DANH MỤC SẢN PHẨM</h2>
        <div class="section-title-line"></div>
    </div>
    <div class="cat-grid">
        @foreach($globalCategories->take(8) as $cat)
        <a href="{{ route('products.category', $cat->slug) }}" class="cat-card">
            <div class="cat-img-wrap">
                @if($cat->image)
                    <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" loading="lazy">
                @else
                    <i class="fa fa-folder-open cat-placeholder-icon"></i>
                @endif
            </div>
            <span class="cat-name">{{ $cat->name }}</span>
        </a>
        @endforeach
    </div>
</div>
@endif

@endsection

@push('styles')
<style>
/* ===== Slider ===== */
.ht-slider { position:relative; border-radius:6px; overflow:hidden; }
.slide-prev, .slide-next {
    position:absolute; top:50%; transform:translateY(-50%);
    background:rgba(0,0,0,.45); color:#fff; border:none;
    width:36px; height:36px; border-radius:50%; font-size:16px;
    cursor:pointer; z-index:10; line-height:1;
    transition: background .2s;
}
.slide-prev { left:10px; }
.slide-next { right:10px; }
.slide-prev:hover, .slide-next:hover { background:rgba(230,46,4,.85); }
.slide-dots { position:absolute; bottom:12px; left:50%; transform:translateX(-50%); display:flex; gap:6px; z-index:10; }
.dot { width:9px; height:9px; border-radius:50%; background:rgba(255,255,255,.5); cursor:pointer; transition:background .3s; }
.dot.active { background:#e62e04; }

/* ===== Section Title ===== */
.section-title-wrap {
    display:flex; align-items:center; gap:12px;
    margin-bottom:16px;
}
.section-title-line {
    flex:0 0 30px; height:3px; background:#e62e04; border-radius:2px;
}
.section-title {
    font-size:19px; font-weight:800; color:#222; margin:0;
    white-space:nowrap; text-transform:uppercase; letter-spacing:.3px;
}
.section-viewall {
    margin-left:auto; font-size:13px; color:#e62e04;
    text-decoration:none; font-weight:600; white-space:nowrap;
}
.section-viewall:hover { text-decoration:underline; }

/* ===== Brand Grid ===== */
.brand-grid {
    display:grid;
    grid-template-columns: repeat(6, 1fr);
    gap:12px;
}
@media(max-width:992px){ .brand-grid { grid-template-columns: repeat(4,1fr); } }
@media(max-width:600px){ .brand-grid { grid-template-columns: repeat(3,1fr); } }

.brand-item {
    display:flex; align-items:center; justify-content:center;
    background:#fff; border:1px solid #eee; border-radius:8px;
    padding:14px 10px; text-decoration:none;
    transition: box-shadow .2s, border-color .2s;
    aspect-ratio: 2/1;
}
.brand-item:hover { box-shadow:0 4px 14px rgba(0,0,0,.1); border-color:var(--primary-color); }
.brand-item img { max-width:100%; max-height:50px; object-fit:contain; filter:grayscale(30%); transition:filter .3s; }
.brand-item:hover img { filter:grayscale(0); }
.brand-text { font-size:14px; font-weight:700; color:#555; text-align:center; }

/* ===== Why Us ===== */
.why-us-section {
    background:linear-gradient(135deg,#f8f9ff 0%,#f0f7ff 100%);
    padding:40px 0; margin-bottom:30px;
    border-top:3px solid var(--primary-color);
}
.why-us-grid {
    display:grid; grid-template-columns:repeat(4,1fr); gap:20px;
}
@media(max-width:992px){ .why-us-grid { grid-template-columns:repeat(2,1fr); } }
@media(max-width:480px){ .why-us-grid { grid-template-columns:1fr; } }

.why-us-card {
    background:#fff; border-radius:12px; padding:24px 20px;
    text-align:center; box-shadow:0 2px 12px rgba(0,0,0,.07);
    transition: transform .25s, box-shadow .25s;
}
.why-us-card:hover { transform:translateY(-4px); box-shadow:0 8px 24px rgba(0,0,0,.12); }
.why-us-icon {
    width:64px; height:64px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 16px; font-size:26px;
}
.why-us-card h3 { font-size:15px; font-weight:700; color:#222; margin-bottom:10px; }
.why-us-card p  { font-size:13px; color:#777; line-height:1.7; margin:0; }

/* ===== Category Grid ===== */
.cat-grid {
    display:grid; grid-template-columns:repeat(4,1fr); gap:14px;
}
@media(max-width:992px){ .cat-grid { grid-template-columns:repeat(3,1fr); } }
@media(max-width:600px){ .cat-grid { grid-template-columns:repeat(2,1fr); } }

.cat-card {
    display:flex; flex-direction:column; align-items:center;
    background:#fff; border:1px solid #eee; border-radius:10px;
    padding:16px 10px 12px; text-decoration:none;
    transition:box-shadow .2s, border-color .2s;
}
.cat-card:hover { box-shadow:0 4px 16px rgba(0,0,0,.1); border-color:var(--primary-color); }
.cat-img-wrap {
    width:70px; height:70px; border-radius:50%;
    background:#f0f7ff; display:flex; align-items:center; justify-content:center;
    margin-bottom:10px; overflow:hidden;
}
.cat-img-wrap img { width:100%; height:100%; object-fit:cover; }
.cat-placeholder-icon { font-size:28px; color:var(--primary-color); }
.cat-name { font-size:13px; font-weight:600; color:#333; text-align:center; }

/* ===== Cat Section header bg accent ===== */
.cat-section .section-title-wrap {
    background:#fafafa; padding:10px 14px;
    border-radius:6px; border-left:4px solid var(--primary-color);
}
</style>
@endpush

@push('scripts')
<script>
class SimpleSlider {
    constructor(containerId, itemClass, navItemClass = null, interval = 3000) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;
        this.items = this.container.querySelectorAll('.' + itemClass);
        this.navItems = navItemClass ? document.querySelectorAll('.' + navItemClass) : null;
        this.cur = 0;
        this.interval = interval;
        this.timer = null;

        if (this.items.length <= 1) return;
        this.start();
    }

    go(n) {
        if (!this.items[this.cur]) return;
        this.items[this.cur].style.display = 'none';
        if (this.navItems) this.navItems[this.cur]?.classList.remove('active');
        
        this.cur = (n + this.items.length) % this.items.length;
        
        this.items[this.cur].style.display = 'block';
        if (this.navItems) this.navItems[this.cur]?.classList.add('active');
    }

    move(dir) { this.stop(); this.go(this.cur + dir); this.start(); }
    to(n) { this.stop(); this.go(n); this.start(); }

    start() {
        if (this.timer) return;
        this.timer = setInterval(() => this.go(this.cur + 1), this.interval);
    }
    stop() { clearInterval(this.timer); this.timer = null; }
}

const mainSlider = new SimpleSlider('main-slider', 'slide-item', 'nav-item', 3000);
const topSlider  = new SimpleSlider('side-top-slider', 'side-slide-item', null, 3000);
const bottomSlider = new SimpleSlider('side-bottom-slider', 'side-slide-item', null, 3000);
</script>
@endpush

