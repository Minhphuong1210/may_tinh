@extends('frontend.layout.layout')

@section('title', 'Đặt hàng - Laptop World')

@section('content')
<div class="container" style="margin-top:15px; margin-bottom:30px;">

    <h1 style="font-size:22px; color:var(--primary-color); border-bottom:2px solid var(--primary-color); padding-bottom:8px; margin-bottom:20px;">
        <i class="fa fa-credit-card"></i> THÔNG TIN ĐẶT HÀNG
    </h1>

    <div class="checkout-wrap">

        {{-- Form thông tin --}}
        <div class="checkout-form-box">
            <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
                @csrf

                <h3 style="font-size:16px; margin-top:0;">Thông tin nhận hàng</h3>

                <div class="form-group">
                    <label>Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" name="recipient_name" class="form-control"
                           value="{{ old('recipient_name', auth()->user()?->name) }}"
                           placeholder="Nhập họ và tên" required>
                    @error('recipient_name')<span class="text-danger" style="font-size:12px;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Số điện thoại <span class="text-danger">*</span></label>
                    <input type="tel" name="recipient_phone" class="form-control"
                           value="{{ old('recipient_phone') }}"
                           placeholder="Nhập số điện thoại" required>
                    @error('recipient_phone')<span class="text-danger" style="font-size:12px;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="recipient_email" class="form-control"
                           value="{{ old('recipient_email', auth()->user()?->email) }}"
                           placeholder="Nhập email (không bắt buộc)">
                </div>

                <div class="form-group">
                    <label>Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                    <input type="text" name="recipient_address" class="form-control"
                           value="{{ old('recipient_address') }}"
                           placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành" required>
                    @error('recipient_address')<span class="text-danger" style="font-size:12px;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Ghi chú</label>
                    <textarea name="note" class="form-control" rows="3"
                              placeholder="Ghi chú về đơn hàng (không bắt buộc)">{{ old('note') }}</textarea>
                </div>

                <h3 style="font-size:16px; margin-top:20px;">Phương thức thanh toán</h3>

                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" {{ old('payment_method','cod')=='cod' ? 'checked' : '' }}>
                        <span><i class="fa fa-money"></i> Thanh toán khi nhận hàng (COD)</span>
                    </label>
                    <!-- <label class="payment-option">
                        <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method')=='bank_transfer' ? 'checked' : '' }}>
                        <span><i class="fa fa-university"></i> Chuyển khoản ngân hàng</span>
                    </label> -->
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="vnpay" {{ old('payment_method')=='vnpay' ? 'checked' : '' }}>
                        <span><i class="fa fa-credit-card"></i> Thanh toán online qua <strong style="color:#0066cc;">VNPay</strong> <small style="color:#888;">(ATM, Visa, MasterCard, QR)</small></span>
                    </label>
                </div>

                <button type="submit" class="btn-place-order">
                    <i class="fa fa-check-circle"></i> XÁC NHẬN ĐẶT HÀNG
                </button>
            </form>
        </div>

        {{-- Tóm tắt đơn hàng --}}
        <div class="checkout-summary-box">
            <h3 style="font-size:16px; margin-top:0; border-bottom:1px solid #e5e5e5; padding-bottom:10px;">
                ĐƠN HÀNG CỦA BẠN
            </h3>

            @php $grandTotal = 0; @endphp
            @foreach($cart as $key => $item)
            @php
                $itemTotal   = $item['price'] * $item['qty'];
                $grandTotal += $itemTotal;
            @endphp
            <div class="order-item-row">
                <img src="{{ $item['thumbnail'] }}" alt="{{ $item['name'] }}"
                     style="width:55px; height:44px; object-fit:contain; border:1px solid #eee; border-radius:3px;">
                <div style="flex:1;">
                    <div style="font-size:13px; font-weight:600; color:#333;">{{ $item['name'] }}</div>
                    <div style="font-size:12px; color:#888;">SL: {{ $item['qty'] }} × {{ number_format($item['price'],0,',','.') }}₫</div>
                </div>
                <div style="font-size:13px; font-weight:700; color:#c53030; white-space:nowrap;">
                    {{ number_format($itemTotal,0,',','.') }}₫
                </div>
            </div>
            @endforeach

            {{-- Mã giảm giá --}}
            <div class="form-group" style="margin-top:12px;">
                <div style="display:flex; gap:8px;">
                    <input type="text" id="coupon-code-input" name="coupon_code" form="checkout-form" class="form-control"
                           placeholder="Mã giảm giá" value="{{ old('coupon_code') }}">
                    <button type="button" id="apply-coupon-btn" class="btn btn-secondary" style="white-space:nowrap; padding:8px 15px; font-size:13px; font-weight:600;">Áp dụng</button>
                </div>
                <div id="coupon-message" style="font-size:12px; margin-top:5px; display:none;"></div>
            </div>

            <table style="width:100%; font-size:14px; margin-top:10px;">
                <tr>
                    <td style="padding:5px 0; color:#555;">Tạm tính:</td>
                    <td style="text-align:right; font-weight:600;">{{ number_format($total,0,',','.') }}₫</td>
                </tr>
                <tr id="discount-row" style="display:none;">
                    <td style="padding:5px 0; color:#c53030;">Giảm giá:</td>
                    <td style="text-align:right; font-weight:600; color:#c53030;">-<span id="discount-amount">0</span>₫</td>
                </tr>
                <tr>
                    <td style="padding:5px 0; color:#555;">Phí ship:</td>
                    <td style="text-align:right; color:#28a745;">Miễn phí</td>
                </tr>
                <tr style="border-top:2px solid var(--primary-color);">
                    <td style="padding:10px 0; font-size:16px; font-weight:700;">Tổng cộng:</td>
                    <td style="text-align:right; font-size:20px; font-weight:700; color:#c53030;">
                        <span id="grand-total-display">{{ number_format($total,0,',','.') }}</span>₫
                    </td>
                </tr>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('apply-coupon-btn').addEventListener('click', function() {
    const code = document.getElementById('coupon-code-input').value;
    const msgEl = document.getElementById('coupon-message');
    
    if (!code) {
        msgEl.textContent = 'Vui lòng nhập mã giảm giá';
        msgEl.style.color = 'red';
        msgEl.style.display = 'block';
        return;
    }

    fetch('{{ route("checkout.coupon.check") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ code: code })
    })
    .then(response => response.json())
    .then(data => {
        msgEl.style.display = 'block';
        if (data.success) {
            msgEl.textContent = data.message;
            msgEl.style.color = 'green';
            
            document.getElementById('discount-row').style.display = 'table-row';
            document.getElementById('discount-amount').textContent = data.discount_amount;
            document.getElementById('grand-total-display').textContent = data.total;
        } else {
            msgEl.textContent = data.message;
            msgEl.style.color = 'red';
            
            document.getElementById('discount-row').style.display = 'none';
            document.getElementById('grand-total-display').textContent = '{{ number_format($total,0,',','.') }}';
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
</script>
@endpush

@push('styles')
<style>
.checkout-wrap         { display:flex; gap:25px; align-items:flex-start; flex-wrap:wrap; }
.checkout-form-box     { flex:1; min-width:280px; }
.checkout-summary-box  { width:340px; background:#fff; border:1px solid #e5e5e5; border-radius:4px; padding:20px; }
.form-group            { margin-bottom:14px; }
.form-group label      { display:block; font-size:14px; font-weight:600; margin-bottom:5px; color:#444; }
.form-control          { width:100%; padding:9px 12px; border:1px solid #ddd; border-radius:4px; font-size:14px; box-sizing:border-box; }
.form-control:focus    { border-color:var(--primary-color); outline:none; }
.payment-options       { display:flex; flex-direction:column; gap:10px; margin-bottom:20px; }
.payment-option        { display:flex; align-items:center; gap:10px; cursor:pointer; padding:12px; border:1px solid #e5e5e5; border-radius:4px; font-size:14px; }
.payment-option:has(input:checked) { border-color:var(--primary-color); background:#f0f7ff; }
.btn-place-order       { width:100%; background:var(--primary-color); color:#fff; border:none; padding:14px; font-size:16px; font-weight:700; border-radius:4px; cursor:pointer; }
.btn-place-order:hover { background:var(--hover-color); }
.order-item-row        { display:flex; gap:10px; align-items:center; padding:8px 0; border-bottom:1px solid #f0f0f0; }
@media(max-width:768px){ .checkout-summary-box { width:100%; } }
</style>
@endpush
