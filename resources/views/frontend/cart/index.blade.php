@extends('frontend.layout.layout')

@section('title', 'Giỏ hàng của bạn - Laptop World')

@section('content')
<div class="container" style="margin-top:15px; margin-bottom:30px;">

    <h1 style="font-size:22px; color:var(--primary-color); border-bottom:2px solid var(--primary-color); padding-bottom:8px; margin-bottom:20px;">
        <i class="fa fa-shopping-cart"></i> GIỎ HÀNG CỦA BẠN
    </h1>

    @if(empty($cart))
        <div style="text-align:center; padding:60px 0; color:#999;">
            <i class="fa fa-shopping-cart" style="font-size:60px; color:#ddd; margin-bottom:20px;"></i>
            <h3 style="color:#999;">Giỏ hàng đang trống</h3>
            <p>Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary" style="background:var(--primary-color); border-color:var(--primary-color);">
                Mua sắm ngay
            </a>
        </div>
    @else
        <div class="cart-wrap">
            <div class="cart-table-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th style="width:130px;">Số lượng</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cart-body">
                    @foreach($cart as $key => $item)
                        <tr id="row-{{ $key }}" data-key="{{ $key }}">
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <img src="{{ $item['thumbnail'] }}" alt="{{ $item['name'] }}"
                                         style="width:70px; height:56px; object-fit:contain; border:1px solid #eee; border-radius:4px;">
                                    <a href="{{ route('products.show', $item['slug']) }}" style="color:#333; font-size:14px; font-weight:600;">
                                        {{ $item['name'] }}
                                    </a>
                                </div>
                            </td>
                            <td style="color:#e62e04; font-weight:700;">
                                {{ number_format($item['price'], 0, ',', '.') }}₫
                            </td>
                            <td>
                                <div class="qty-box-cart">
                                    <button onclick="updateCartQty('{{ $key }}', -1)">−</button>
                                    <input type="number" id="qty-{{ $key }}" value="{{ $item['qty'] }}" min="1"
                                           onkeydown="if(event.key==='-' || event.key==='e' || event.key==='.') event.preventDefault();"
                                           onchange="updateCartQtyDirect('{{ $key }}', this.value)">
                                    <button onclick="updateCartQty('{{ $key }}', 1)">+</button>
                                </div>
                            </td>
                            <td style="color:#e62e04; font-weight:700;" id="subtotal-{{ $key }}">
                                {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}₫
                            </td>
                            <td>
                                <button onclick="removeCartItem('{{ $key }}')" style="background:none; border:none; color:#ccc; font-size:18px; cursor:pointer;" title="Xóa">✕</button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div style="margin-top:10px; display:flex; gap:10px;">
                    <a href="{{ route('products.index') }}" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                    <a href="{{ route('cart.clear') }}" class="btn btn-default" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">
                        <i class="fa fa-trash"></i> Xóa tất cả
                    </a>
                </div>
            </div>

            {{-- Tổng đơn hàng --}}
            <div class="cart-summary">
                <h3 style="font-size:16px; font-weight:700; margin-top:0; border-bottom:1px solid #e5e5e5; padding-bottom:10px;">
                    THÔNG TIN ĐƠN HÀNG
                </h3>
                <table style="width:100%; font-size:14px;">
                    <tr>
                        <td style="padding:6px 0; color:#555;">Tạm tính:</td>
                        <td style="text-align:right; font-weight:700;" id="cart-total">{{ number_format($total, 0, ',', '.') }}₫</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0; color:#555;">Phí vận chuyển:</td>
                        <td style="text-align:right; color:#28a745;">Miễn phí</td>
                    </tr>
                    <tr style="border-top:2px solid #e5e5e5;">
                        <td style="padding:10px 0; font-size:16px; font-weight:700;">Tổng cộng:</td>
                        <td style="text-align:right; font-size:20px; font-weight:700; color:#e62e04;" id="cart-grand-total">
                            {{ number_format($total, 0, ',', '.') }}₫
                        </td>
                    </tr>
                </table>
                <a href="{{ route('checkout.index') }}" class="btn-checkout">
                    <i class="fa fa-credit-card"></i> THANH TOÁN NGAY
                </a>
            </div>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
.cart-wrap         { display:flex; gap:20px; align-items:flex-start; flex-wrap:wrap; }
.cart-table-wrap   { flex:1; min-width:280px; }
.cart-summary      { width:280px; background:#fff; border:1px solid #e5e5e5; border-radius:4px; padding:20px; }
.cart-table        { width:100%; border-collapse:collapse; font-size:14px; }
.cart-table thead th { background:#f5f5f5; padding:10px 12px; text-align:left; font-weight:700; border-bottom:2px solid #e5e5e5; }
.cart-table tbody td { padding:12px; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
.qty-box-cart      { display:flex; align-items:center; border:1px solid #ddd; border-radius:4px; overflow:hidden; width:110px; }
.qty-box-cart button { width:28px; height:32px; border:none; background:#f5f5f5; cursor:pointer; font-size:16px; }
.qty-box-cart input  { width:50px; height:32px; border:none; border-left:1px solid #ddd; border-right:1px solid #ddd; text-align:center; font-size:14px; }
.btn-checkout      { display:block; background:var(--primary-color); color:#fff; text-align:center; padding:14px; border-radius:4px; font-size:16px; font-weight:700; text-decoration:none; margin-top:15px; }
.btn-checkout:hover { background:var(--hover-color); color:#fff; }
@media(max-width:768px){ .cart-summary { width:100%; } }
</style>
@endpush

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function updateCartQty(key, delta) {
    const input = document.getElementById('qty-' + key);
    let qty = parseInt(input.value) + delta;
    if (qty < 1) qty = 1;
    input.value = qty;
    updateCartQtyDirect(key, qty);
}

function updateCartQtyDirect(key, qty) {
    let q = parseInt(qty);
    if (isNaN(q) || q < 1) {
        q = 1;
        document.getElementById('qty-' + key).value = 1;
    }

    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ key: key, qty: q })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('subtotal-' + key).textContent = data.item_total + '₫';
            document.getElementById('cart-total').textContent = data.total + '₫';
            document.getElementById('cart-grand-total').textContent = data.total + '₫';
            updateCartCount(data.cart_count);
        }
    });
}

function removeCartItem(key) {
    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ key: key })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('row-' + key).remove();
            document.getElementById('cart-total').textContent = data.total + '₫';
            document.getElementById('cart-grand-total').textContent = data.total + '₫';
            updateCartCount(data.cart_count);
            if (data.cart_count === 0) location.reload();
        }
    });
}
</script>
@endpush
