@if($products->count() > 0)
    <div class="search-result-items">
        @foreach($products as $product)
            @php
                $thumbAttr = $product->thumbnail ?? ($product->images->first()?->image);
                if ($thumbAttr) {
                    if (str_starts_with($thumbAttr, 'image/') || str_starts_with($thumbAttr, 'image2/')) {
                        $thumb = asset($thumbAttr);
                    } else {
                        $thumb = asset('storage/' . $thumbAttr);
                    }
                } else {
                    $thumb = asset('laptopworld.vn/static/assets/default/images/no-image.png');
                }
                $price = $product->sale_price ?? $product->price;
            @endphp
            <a href="{{ route('products.show', $product->slug) }}" class="search-item">
                <div class="search-item-img">
                    <img src="{{ $thumb }}" alt="{{ $product->name }}">
                </div>
                <div class="search-item-info">
                    <div class="search-item-name">{{ $product->name }}</div>
                    <div class="search-item-price">
                        <span class="new">{{ number_format($price, 0, ',', '.') }}₫</span>
                        @if($product->sale_price)
                            <span class="old">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    <div class="search-view-all">
        <a href="{{ route('products.index', ['q' => request('q')]) }}">Xem tất cả kết quả</a>
    </div>
@else
    <div class="search-no-result">Không tìm thấy sản phẩm nào</div>
@endif

<style>
.search-result-items {
    max-height: 400px;
    overflow-y: auto;
}
.search-item {
    display: flex;
    align-items: center;
    padding: 10px;
    border-bottom: 1px solid #eee;
    text-decoration: none;
    color: #333;
    transition: background 0.2s;
}
.search-item:hover {
    background: #f9f9f9;
}
.search-item-img {
    width: 50px;
    height: 50px;
    margin-right: 12px;
    flex-shrink: 0;
}
.search-item-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.search-item-info {
    flex: 1;
}
.search-item-name {
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.search-item-price .new {
    color: #e62e04;
    font-weight: 700;
    font-size: 14px;
}
.search-item-price .old {
    color: #999;
    font-size: 11px;
    text-decoration: line-through;
    margin-left: 6px;
}
.search-view-all {
    padding: 10px;
    text-align: center;
    background: #f1f1f1;
}
.search-view-all a {
    color: #0c3483;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
}
.search-no-result {
    padding: 15px;
    text-align: center;
    color: #666;
    font-style: italic;
}
</style>
