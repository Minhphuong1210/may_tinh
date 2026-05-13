@extends('frontend.layout.layout')

@section('title', 'Khuyến mại - Laptop World')

@section('content')
<div class="container" style="margin-top:20px; margin-bottom:40px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title">CHƯƠNG TRÌNH KHUYẾN MẠI</h2>
        <div class="section-title-line"></div>
    </div>

    @if($promotions->count())
        <div class="promo-list" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; margin-top:20px;">
            @foreach($promotions as $promo)
                <div class="promo-card" style="background:#fff; border:2px dashed var(--primary-color); border-radius:12px; padding:20px; position:relative; overflow:hidden;">
                    <div style="position:absolute; top:10px; right:10px; background:var(--primary-color); color:#fff; padding:4px 10px; border-radius:4px; font-size:12px; font-weight:700;">
                        {{ $promo->type === 'percent' ? $promo->value.'%' : number_format($promo->value).'đ' }}
                    </div>
                    <h3 style="font-size:18px; font-weight:800; color:var(--primary-color); margin-bottom:10px;">{{ $promo->name }}</h3>
                    <div style="background:#f8f9fa; border:1px solid #eee; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center;">
                        <span style="font-size:12px; color:#777; display:block; margin-bottom:5px;">Mã giảm giá:</span>
                        <strong style="font-size:20px; color:#333; letter-spacing:2px;">{{ $promo->code }}</strong>
                    </div>
                    <ul style="font-size:13px; color:#555; list-style:none; padding:0; margin:0 0 15px 0;">
                        <li><i class="fa fa-check-circle" style="color:var(--primary-color);"></i> Hạn dùng: {{ $promo->expires_at ? $promo->expires_at->format('d/m/Y') : 'Không thời hạn' }}</li>
                        @if($promo->min_order_value)
                        <li><i class="fa fa-check-circle" style="color:var(--primary-color);"></i> Đơn từ: {{ number_format($promo->min_order_value) }}đ</li>
                        @endif
                    </ul>
                    <button onclick="copyPromo('{{ $promo->code }}')" style="width:100%; padding:10px; background:var(--primary-color); color:#fff; border:none; border-radius:6px; font-weight:700; cursor:pointer;">SAO CHÉP MÃ</button>
                </div>
            @endforeach
        </div>
        <div style="margin-top:30px;">
            {{ $promotions->links() }}
        </div>
    @else
        <div style="text-align:center; padding:50px 0;">
            <p>Hiện chưa có chương trình khuyến mại nào.</p>
        </div>
    @endif
</div>

<script>
function copyPromo(code) {
    navigator.clipboard.writeText(code).then(() => {
        showToast('Đã sao chép mã: ' + code, 'success');
    });
}
</script>
@endsection
