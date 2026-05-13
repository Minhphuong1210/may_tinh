@extends('frontend.layout.layout')

@section('title', $product->name . ' - Laptop World')
@section('description', $product->description)

@section('content')
<div class="container" style="margin-top:15px; margin-bottom:30px;">

    {{-- Breadcrumb --}}
    <div style="font-size:13px; color:#666; margin-bottom:12px;">
        <a href="{{ route('home') }}">Trang chủ</a>
        @if($product->category)
        <span> › </span>
        <a href="{{ route('products.category', $product->category->slug) }}">{{ $product->category->name }}</a>
        @endif
        <span> › </span><span>{{ $product->name }}</span>
    </div>

    {{-- Thông tin sản phẩm --}}
    <div class="product-detail-wrap">

        {{-- Cột trái: Gallery ảnh --}}
        <div class="product-images">
            @php
                $imgSrc = $product->thumbnail ?: ($product->images->first()?->image);
                if ($imgSrc) {
                    if (str_starts_with($imgSrc, 'image/') || str_starts_with($imgSrc, 'image2/')) {
                        $mainImg = asset($imgSrc);
                    } else {
                        $mainImg = asset('storage/' . $imgSrc);
                    }
                } else {
                    $mainImg = asset('laptopworld.vn/static/assets/default/images/no-image.png');
                }
            @endphp

            <div class="main-image">
                <img id="main-product-img" src="{{ $mainImg }}" alt="{{ $product->name }}">
            </div>

            @if($product->images->count())
            <div class="thumb-list">
                @if($product->thumbnail)
                <div class="thumb-item active" onclick="switchImage(this, '{{ asset('storage/' . $product->thumbnail) }}')">
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}">
                </div>
                @endif
                @foreach($product->images as $img)
                <div class="thumb-item" onclick="switchImage(this, '{{ asset('storage/' . $img->image) }}')">
                    <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $product->name }}">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Cột phải: Thông tin + Thêm vào giỏ --}}
        <div class="product-info-detail">
            <h1 class="product-detail-name">{{ $product->name }}</h1>

            <div class="product-meta">
                @if($product->brand)
                <span>Thương hiệu: <b>{{ $product->brand->name }}</b></span>
                @endif
                @if($product->sku)
                <span style="margin-left:15px;">SKU: <b>{{ $product->sku }}</b></span>
                @endif
                <span style="margin-left:15px;">Đã xem: <b>{{ $product->views }}</b> lần</span>
            </div>

            {{-- Giá --}}
            <div class="product-price-detail">
                @php
                    $price    = $product->sale_price ?? $product->price;
                    $oldPrice = $product->sale_price ? $product->price : null;
                @endphp
                <span class="price-main">{{ number_format($price, 0, ',', '.') }}₫</span>
                @if($oldPrice)
                    <span class="price-crossed">{{ number_format($oldPrice, 0, ',', '.') }}₫</span>
                    <span class="price-saved">
                        Tiết kiệm: {{ number_format($oldPrice - $price, 0, ',', '.') }}₫
                        ({{ round(($oldPrice - $price) / $oldPrice * 100) }}%)
                    </span>
                @endif
            </div>

            {{-- Tình trạng kho --}}
            <div id="stock-status-box" style="margin:12px 0; font-size:14px;">
                @php
                    $initialStock = ($product->variants->count() > 0) ? $product->variants->first()->stock : $product->stock;
                @endphp
                @if($initialStock > 0)
                    <span style="color:#28a745;"><i class="fa fa-check-circle"></i> Còn hàng (<span id="stock-qty">{{ $initialStock }}</span> cái)</span>
                @else
                    <span style="color:#dc3545;"><i class="fa fa-times-circle"></i> Hết hàng</span>
                @endif
            </div>

            {{-- Mô tả ngắn --}}
            @if($product->description)
            <div class="product-short-desc">
                {!! nl2br(e($product->description)) !!}
            </div>
            @endif

            @if($product->variants->count() > 0)
            <div class="product-variants" style="margin: 20px 0;">
                <p class="fw-bold" style="margin-bottom: 12px; font-size: 15px; color: #222;"><i class="fa fa-cog"></i> Lựa chọn cấu hình:</p>
                <div class="variant-list d-flex flex-wrap" style="gap: 12px;">
                    @foreach($product->variants as $v)
                    <div class="variant-item {{ $loop->first ? 'active' : '' }}" 
                         data-id="{{ $v->id }}" 
                         data-price="{{ (int)$v->price }}"
                         data-sale-price="{{ $v->sale_price ? (int)$v->sale_price : '' }}"
                         data-stock="{{ $v->stock }}"
                         onclick="selectVariant(this)"
                         style="border: 2px solid #eee; padding: 12px 18px; border-radius: 10px; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: #fdfdfd; min-width: 120px; position: relative;">
                        <div class="v-name" style="font-weight: 700; font-size: 14px; color: #333;">{{ $v->variant_name }}</div>
                        <div class="v-price" style="font-size: 13px; color: #d0021c; margin-top: 5px; font-weight: 600;">{{ number_format($v->sale_price ?? $v->price, 0, ',', '.') }}₫</div>
                        @if($loop->first)
                        <div class="v-check" style="position:absolute; top:-8px; right:-8px; background:#0c3483; color:#fff; width:20px; height:20px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px;"><i class="fa fa-check"></i></div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            <input type="hidden" id="selected-variant-id" value="{{ $product->variants->first()->id }}">
            @else
            <input type="hidden" id="selected-variant-id" value="">
            @endif

            {{-- Thêm vào giỏ --}}
            @if($product->stock > 0)
            <div class="add-to-cart-box">
                <div class="qty-box">
                    <button type="button" onclick="changeQty(-1)">−</button>
                    <input type="number" id="qty-input" value="1" min="1" max="{{ $product->stock }}">
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
                <button class="btn-add-cart-detail" onclick="addToCart({{ $product->id }}, this, document.getElementById('qty-input').value, false, document.getElementById('selected-variant-id').value)">
                    <i class="fa fa-shopping-cart"></i> THÊM VÀO GIỎ HÀNG
                </button>
            </div>
            <a href="javascript:void(0)" class="btn-buy-now" onclick="addToCart({{ $product->id }}, this, 1, true, document.getElementById('selected-variant-id').value)" style="display:inline-block; margin-top:10px;">
                <i class="fa fa-bolt"></i> MUA NGAY
            </a>
            @endif

            {{-- Cam kết --}}
            <div class="product-policies">
                <div class="policy-item"><i class="fa fa-shield"></i> Bảo hành chính hãng</div>
                <div class="policy-item"><i class="fa fa-truck"></i> Miễn phí vận chuyển</div>
                <div class="policy-item"><i class="fa fa-refresh"></i> Đổi trả trong 7 ngày</div>
                <div class="policy-item"><i class="fa fa-phone"></i> Hỗ trợ 24/7</div>
            </div>
        </div>

    </div>{{-- /.product-detail-wrap --}}

    {{-- Tabs: Mô tả, Thông số kỹ thuật --}}
    <div class="product-tabs" style="margin-top:25px;">
        <div class="tab-header">
            <button class="tab-btn active" onclick="showTab('tab-desc', this)">Mô tả chi tiết</button>
            <button class="tab-btn" onclick="showTab('tab-specs', this)">Thông số kỹ thuật</button>
        </div>

        <div id="tab-desc" class="tab-content active">
            @if($product->content)
                <div class="product-content">{!! $product->content !!}</div>
            @else
                <p style="color:#999; padding:20px;">Chưa có mô tả chi tiết.</p>
            @endif
        </div>

        <div id="tab-specs" class="tab-content" style="display:none;">
            @if($product->specs->count())
                <table class="specs-table">
                    @foreach($product->specs as $spec)
                    <tr>
                        <td class="spec-name">{{ $spec->spec_name }}</td>
                        <td class="spec-value">{{ $spec->spec_value }}</td>
                    </tr>
                    @endforeach
                </table>
            @else
                <p style="color:#999; padding:20px;">Chưa có thông số kỹ thuật.</p>
            @endif
        </div>
    </div>

    {{-- Sản phẩm liên quan --}}
    @if($related->count())
    <div style="margin-top:30px;">
        <div class="box-title">
            <h2 class="title">SẢN PHẨM LIÊN QUAN</h2>
        </div>
        <div class="product-list product-list--4col">
            @foreach($related as $product)
                @include('frontend.products._product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif

</div>
    {{-- Đánh giá & Bình luận --}}
    <div class="container" style="margin-top:40px; margin-bottom:50px;">
        <div class="row">
            <div class="col-12">
                <div style="background:#fff; border-radius:12px; padding:30px; box-shadow:0 4px 20px rgba(0,0,0,0.06);">
                    <h3 style="font-size:20px; font-weight:800; border-bottom:2px solid #eee; padding-bottom:15px; margin-bottom:25px;">
                        ĐÁNH GIÁ SẢN PHẨM
                    </h3>

                    <div style="display:grid; grid-template-columns: 1fr 2fr; gap:40px;">
                        {{-- Form bình luận --}}
                        <div>
                            @if($canComment)
                                <h4 style="font-size:16px; font-weight:700; margin-bottom:15px;">Để lại đánh giá của bạn</h4>
                                <form action="{{ route('products.comment', $product->id) }}" method="POST">
                                    @csrf
                                    <div style="margin-bottom:15px;">
                                        <label style="display:block; font-size:13px; margin-bottom:5px;">Xếp hạng:</label>
                                        <select name="rating" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px;">
                                            <option value="5">5 Sao - Rất tốt</option>
                                            <option value="4">4 Sao - Tốt</option>
                                            <option value="3">3 Sao - Tạm ổn</option>
                                            <option value="2">2 Sao - Kém</option>
                                            <option value="1">1 Sao - Rất kém</option>
                                        </select>
                                    </div>
                                    <div style="margin-bottom:15px;">
                                        <label style="display:block; font-size:13px; margin-bottom:5px;">Nội dung:</label>
                                        <textarea name="content" rows="4" required placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..." 
                                                  style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px; resize:none;"></textarea>
                                    </div>
                                    <button type="submit" style="width:100%; padding:12px; background:var(--primary-color); color:#fff; border:none; border-radius:6px; font-weight:700; cursor:pointer;">GỬI ĐÁNH GIÁ</button>
                                </form>
                            @else
                                <div style="background:#fff5f5; border:1px solid #feb2b2; padding:20px; border-radius:8px; text-align:center;">
                                    <i class="fa fa-info-circle" style="font-size:24px; color:#c53030; margin-bottom:10px;"></i>
                                    <p style="font-size:14px; color:#c53030; margin:0;">
                                        @auth
                                            Bạn chỉ có thể bình luận sau khi đã mua sản phẩm này.
                                        @else
                                            Vui lòng <a href="{{ route('login') }}" style="color:#c53030; font-weight:700;">đăng nhập</a> và mua hàng để bình luận.
                                        @endauth
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Danh sách bình luận --}}
                        <div>
                            @if($product->comments->count())
                                @foreach($product->comments as $comment)
                                    <div style="margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid #eee;">
                                        <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                                            <strong style="font-size:14px; color:#333;">{{ $comment->user->name }}</strong>
                                            <span style="font-size:12px; color:#999;">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div style="color:#ffb400; font-size:12px; margin-bottom:8px;">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="fa {{ $i <= $comment->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                                            @endfor
                                        </div>
                                        <p style="font-size:14px; color:#555; line-height:1.6; margin:0;">{{ $comment->content }}</p>
                                    </div>
                                @endforeach
                            @else
                                <div style="text-align:center; padding:40px 0; color:#999;">
                                    <i class="fa fa-comments-o" style="font-size:40px; margin-bottom:15px; opacity:0.3;"></i>
                                    <p>Chưa có bình luận nào cho sản phẩm này.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('styles')
<style>
.product-detail-wrap   { display:flex; gap:25px; flex-wrap:wrap; }
.product-images        { flex:0 0 420px; max-width:420px; }
.product-info-detail   { flex:1; min-width:280px; }
.main-image img        { width:100%; border:1px solid #e5e5e5; border-radius:4px; }
.thumb-list            { display:flex; gap:8px; margin-top:10px; flex-wrap:wrap; }
.thumb-item            { border:2px solid #e5e5e5; border-radius:4px; cursor:pointer; width:70px; }
.thumb-item:hover,.thumb-item.active { border-color:var(--primary-color); }
.thumb-item img        { width:100%; display:block; }
.product-detail-name   { font-size:22px; font-weight:700; color:#222; margin:0 0 10px; }
.product-meta          { font-size:13px; color:#666; margin-bottom:12px; }
.product-price-detail  { margin:12px 0; }
.price-main            { font-size:28px; font-weight:700; color:#c53030; }
.price-crossed         { font-size:16px; color:#999; text-decoration:line-through; margin-left:10px; }
.price-saved           { font-size:13px; color:#28a745; margin-left:8px; }
.product-short-desc    { font-size:14px; color:#555; line-height:1.7; margin:12px 0; border-left:3px solid var(--primary-color); padding-left:12px; }
.qty-box               { display:inline-flex; align-items:center; border:1px solid #ddd; border-radius:4px; overflow:hidden; }
.qty-box button        { width:34px; height:38px; border:none; background:#f5f5f5; font-size:18px; cursor:pointer; }
.qty-box input         { width:55px; height:38px; border:none; border-left:1px solid #ddd; border-right:1px solid #ddd; text-align:center; font-size:15px; }
.add-to-cart-box       { display:flex; gap:12px; align-items:center; margin:15px 0; flex-wrap:wrap; }
.btn-add-cart-detail   { background:var(--primary-color); color:#fff; border:none; padding:10px 22px; font-size:15px; font-weight:700; border-radius:4px; cursor:pointer; }
.btn-add-cart-detail:hover { background:var(--hover-color); }
.btn-buy-now           { background:#ff8c00; color:#fff; padding:10px 22px; font-size:15px; font-weight:700; border-radius:4px; text-decoration:none; box-shadow:0 4px 12px rgba(255,140,0,0.3); }
.btn-buy-now:hover     { background:#e67e00; box-shadow:0 6px 18px rgba(255,140,0,0.4); }
.product-policies      { display:flex; flex-wrap:wrap; gap:10px; margin-top:15px; }
.policy-item           { font-size:13px; color:#555; background:#f8f8f8; padding:6px 12px; border-radius:20px; }
.policy-item i         { color:var(--primary-color); margin-right:4px; }
.tab-header            { border-bottom:2px solid var(--primary-color); display:flex; gap:0; }
.tab-btn               { padding:10px 20px; border:none; background:#f5f5f5; cursor:pointer; font-size:14px; font-weight:600; color:#555; }
.tab-btn.active        { background:var(--primary-color); color:#fff; }
.tab-content           { background:#fff; border:1px solid #e5e5e5; border-top:none; padding:20px; }
.specs-table           { width:100%; border-collapse:collapse; font-size:14px; }
.specs-table tr:nth-child(even) td { background:#f8f8f8; }
.spec-name             { padding:9px 12px; width:35%; color:#555; font-weight:600; border:1px solid #e5e5e5; }
.spec-value            { padding:9px 12px; color:#333; border:1px solid #e5e5e5; }
.product-list--4col    { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; }
.box-title             { display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; border-bottom:2px solid var(--primary-color); padding-bottom:8px; }
.box-title .title      { font-size:18px; color:var(--primary-color); margin:0; }
@media(max-width:768px){
    .product-images { flex:0 0 100%; max-width:100%; }
    .product-list--4col { grid-template-columns:repeat(2,1fr); }
}
.variant-item.active { border-color:#0c3483 !important; background:#f0f7ff !important; box-shadow:0 4px 15px rgba(12,52,131,0.1); }
.variant-item:hover { border-color:#0c3483 !important; }
.variant-item.active .v-name { color:#0c3483 !important; }
.variant-item.active .v-check { display:flex !important; }
.variant-item .v-check { display:none; }
</style>
@endpush

@push('scripts')
<script>
function switchImage(el, src) {
    document.getElementById('main-product-img').src = src;
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

function changeQty(delta) {
    const input = document.getElementById('qty-input');
    let val  = parseInt(input.value) + delta;
    const max = parseInt(input.max) || 99;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}

function showTab(id, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).style.display = 'block';
    btn.classList.add('active');
}
function selectVariant(el) {
    // UI selection
    document.querySelectorAll('.variant-item').forEach(item => {
        item.classList.remove('active');
        const check = item.querySelector('.v-check');
        if (check) check.style.display = 'none';
    });
    el.classList.add('active');
    
    // Check mark
    let check = el.querySelector('.v-check');
    if (!check) {
        check = document.createElement('div');
        check.className = 'v-check';
        check.style.cssText = 'position:absolute; top:-8px; right:-8px; background:#0c3483; color:#fff; width:20px; height:20px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px;';
        check.innerHTML = '<i class="fa fa-check"></i>';
        el.appendChild(check);
    }
    check.style.display = 'flex';
    
    // Update hidden input
    const vId = el.getAttribute('data-id');
    document.getElementById('selected-variant-id').value = vId;
    
    // Update main price display
    const price = parseInt(el.getAttribute('data-price'));
    const salePrice = el.getAttribute('data-sale-price');
    const displayPrice = salePrice ? parseInt(salePrice) : price;
    
    document.querySelector('.price-main').textContent = new Intl.NumberFormat('vi-VN').format(displayPrice) + '₫';
    
    const crossedEl = document.querySelector('.price-crossed');
    const savedEl = document.querySelector('.price-saved');
    
    if (salePrice) {
        if (crossedEl) {
            crossedEl.textContent = new Intl.NumberFormat('vi-VN').format(price) + '₫';
            crossedEl.style.display = 'inline';
        }
        if (savedEl) {
            const saved = price - parseInt(salePrice);
            const percent = Math.round((saved / price) * 100);
            savedEl.innerHTML = `Tiết kiệm: ${new Intl.NumberFormat('vi-VN').format(saved)}₫ (${percent}%)`;
            savedEl.style.display = 'inline-block';
        }
    } else {
        if (crossedEl) crossedEl.style.display = 'none';
        if (savedEl) savedEl.style.display = 'none';
    }

    // Update stock display
    const stock = parseInt(el.getAttribute('data-stock'));
    const stockBox = document.getElementById('stock-status-box');
    if (stock > 0) {
        stockBox.innerHTML = `<span style="color:#28a745;"><i class="fa fa-check-circle"></i> Còn hàng (<span id="stock-qty">${stock}</span> cái)</span>`;
        // Update max attribute of qty-input
        const qtyInput = document.getElementById('qty-input');
        if (qtyInput) {
            qtyInput.max = stock;
            if (parseInt(qtyInput.value) > stock) qtyInput.value = stock;
        }
    } else {
        stockBox.innerHTML = `<span style="color:#dc3545;"><i class="fa fa-times-circle"></i> Hết hàng</span>`;
    }
}
</script>
@endpush
