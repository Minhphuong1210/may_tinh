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

    $price     = $product->sale_price ?? $product->price;
    $oldPrice  = $product->sale_price ? $product->price : null;
    $discount  = $oldPrice ? round((($oldPrice - $price) / $oldPrice) * 100) : 0;
@endphp

<div class="product-item">
    <a href="{{ route('products.show', $product->slug) }}" class="product-img">
        @if($discount > 0)
            <span class="badge-sale">-{{ $discount }}%</span>
        @endif
        @if($product->is_featured)
            <span class="badge-hot">HOT</span>
        @endif
        <img src="{{ $thumb }}" alt="{{ $product->name }}" loading="lazy">
    </a>
    <div class="product-info">
        <a href="{{ route('products.show', $product->slug) }}" class="product-name">{{ $product->name }}</a>
        <div class="product-price">
            <span class="price-new">{{ number_format($price, 0, ',', '.') }}₫</span>
            @if($oldPrice)
                <span class="price-old">{{ number_format($oldPrice, 0, ',', '.') }}₫</span>
            @endif
        </div>
        <button class="btn-add-cart" onclick="addToCart({{ $product->id }}, this)">
            <i class="fa fa-shopping-cart"></i> THÊM VÀO GIỎ
        </button>

    </div>
</div>
