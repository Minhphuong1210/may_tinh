<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function getGlobalCategories()
    {
        return Category::where('status', 1)
            ->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->where('status', 1)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Trang checkout
     */
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('info', 'Giỏ hàng đang trống!');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
        $globalCategories = $this->getGlobalCategories();

        return view('frontend.checkout.index', compact('cart', 'total', 'globalCategories'));
    }

    /**
     * Lưu đơn hàng
     */
    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_email' => 'nullable|email|max:255',
            'recipient_address' => 'required|string|max:500',
            'payment_method' => 'required|in:cod,bank_transfer,vnpay',
            'note' => 'nullable|string|max:1000',
        ]);

// dd($request->all());

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống!');
        }

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

        // Kiểm tra mã giảm giá
        $discountAmount = 0;
        $promotion = null;
        if ($request->filled('coupon_code')) {
            $promotion = Promotion::where('code', $request->coupon_code)
                ->where('status', 1)
                ->where(function ($q) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })
                ->first();

            if ($promotion) {
                $discountAmount = $promotion->type === 'percent'
                ? $subtotal * $promotion->value / 100
                : $promotion->value;
            }
        }

        $total = $subtotal - $discountAmount;

        $order = Order::create([
            'order_code' => 'ORD-' . strtoupper(Str::random(8)),
            'user_id' => auth()->id(),
            'promotion_id' => $promotion?->id,
            'recipient_name' => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'recipient_email' => $request->recipient_email,
            'recipient_address' => $request->recipient_address,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'shipping_fee' => 0,
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_status' => 'unpaid',
            'note' => $request->note,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_variant_id' => $item['variant_id'] ?? null,
                'product_name' => $item['name'],
                'variant_name' => $item['variant_name'] ?? null,
                'product_sku' => $item['sku'] ?? null,
                'product_image' => str_replace(asset('storage/'), '', $item['thumbnail']),
                'unit_price' => $item['price'],
                'quantity' => $item['qty'],
                'total_price' => $item['price'] * $item['qty'],
            ]);
        }

        session()->forget('cart');

        if ($request->payment_method == 'vnpay') {

            return $this->vnpayCreate($order->id);
        }

        if ($request->payment_method !== 'vnpay') {
            \App\Jobs\SendOrderConfirmationJob::dispatch($order);
        }

        return redirect()->route('checkout.success', $order->order_code);
    }

    /**
     * Tạo URL thanh toán VNPay và redirect
     */
    public function vnpayCreate($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Chỉ cho phép đơn đang chờ thanh toán
        if ($order->payment_status !== 'unpaid') {
            return redirect()->route('my-orders.show', $order->order_code)
                ->with('info', 'Đơn hàng này đã được xử lý.');
        }

        $vnpTmnCode = config('vnpay.tmn_code');
        $vnpHashSecret = config('vnpay.hash_secret');
        $vnpUrl = config('vnpay.url');

        $returnUrl = config('vnpay.return_url')
        ?: url(route('checkout.vnpay.return', [], false));

        $vnpTxnRef = $order->order_code . '-' . time();
        $vnpAmount = (int) ($order->total * 100); // VNPay tính theo đơn vị: VND * 100
        $vnpOrderInfo = 'Thanh toan don hang ' . $order->order_code;
        $vnpLocale = config('vnpay.locale', 'vn');
        $createDate = date('YmdHis');
        $ipAddr = request()->ip();

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnpTmnCode,
            'vnp_Amount' => $vnpAmount,
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => $createDate,
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => $ipAddr,
            'vnp_Locale' => $vnpLocale,
            'vnp_OrderInfo' => $vnpOrderInfo,
            'vnp_OrderType' => 'other',
            'vnp_ReturnUrl' => $returnUrl,
            'vnp_TxnRef' => $vnpTxnRef,
        ];

        // Lưu txn_ref vào session để đối chiếu khi về
        session(['vnpay_txn_ref' => $vnpTxnRef, 'vnpay_order_id' => $order->id]);

        ksort($inputData);
        $query = '';
        $i = 0;
        $hashdata = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode($value) . '&';
        }

        $vnpUrl = $vnpUrl . '?' . $query;
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnpHashSecret);
        $vnpUrl .= 'vnp_SecureHash=' . $vnpSecureHash;

// dd($vnpUrl);

        return redirect()->away($vnpUrl);
    }

    /**
     * Nhận kết quả trả về từ VNPay
     */
    public function vnpayReturn(Request $request)
    {
        $vnpHashSecret = config('vnpay.hash_secret');

        // Lấy dữ liệu từ VNPay
        $inputData = $request->except(['vnp_SecureHash', 'vnp_SecureHashType']);
        $vnpSecureHash = $request->input('vnp_SecureHash');

        // Validate dữ liệu cơ bản
        if (!$vnpSecureHash || empty($inputData)) {
            return redirect()->route('home')
                ->with('error', 'Thiếu dữ liệu VNPay');
        }

        // Sort dữ liệu
        ksort($inputData);

        // Build chuỗi hash
        $hashData = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        // Tạo hash local
        $secureHash = hash_hmac('sha512', $hashData, $vnpHashSecret);

        // Lấy dữ liệu cần thiết
        $vnpTxnRef = $request->input('vnp_TxnRef');
        $vnpResponseCode = $request->input('vnp_ResponseCode');

        if (!$vnpTxnRef) {
            return redirect()->route('home')
                ->with('error', 'Thiếu mã giao dịch');
        }

        $parts = explode('-', $vnpTxnRef);
        $orderCode = implode('-', array_slice($parts, 0, 2));

        $order = Order::where('order_code', $orderCode)->first();

// dd($vnpTxnRef);

        if ($secureHash !== $vnpSecureHash ) {
            return redirect()->route('home')
                ->with('error', 'Giao dịch không hợp lệ. Vui lòng liên hệ hỗ trợ.');
        }

        if ($vnpResponseCode === '00') {
            $order->update([
                'payment_status' => 'paid',
                'payment_method' => 'vnpay',
            ]);

            // Gửi mail
            if ($order->recipient_email) {
                \App\Jobs\SendOrderConfirmationJob::dispatch($order);
            }

            return redirect()->route('checkout.success', $order->order_code)
                ->with('success', 'Thanh toán VNPay thành công!');
        }

        return redirect()->route('my-orders.show', $order->order_code)
            ->with('error', 'Thanh toán VNPay không thành công (Mã: ' . $vnpResponseCode . ')');
    }

    /**
     * AJAX Kiểm tra mã giảm giá
     */
    public function checkCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $cart = session('cart', []);
        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng đang trống!']);
        }

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

        $promotion = Promotion::where('code', $request->code)
            ->where('status', 1)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->first();

        if (!$promotion) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn!']);
        }

        $discountAmount = $promotion->type === 'percent'
        ? $subtotal * $promotion->value / 100
        : $promotion->value;

        if ($discountAmount > $subtotal) {
            $discountAmount = $subtotal;
        }

        $total = $subtotal - $discountAmount;

        return response()->json([
            'success' => true,
            'discount_amount' => number_format($discountAmount, 0, ',', '.'),
            'total' => number_format($total, 0, ',', '.'),
            'message' => 'Áp dụng mã giảm giá thành công!',
        ]);
    }

    /**
     * Trang cảm ơn
     */
    public function success($code)
    {
        $order = Order::where('order_code', $code)->with(['items'])->firstOrFail();
        $globalCategories = $this->getGlobalCategories();

        return view('frontend.checkout.success', compact('order', 'globalCategories'));
    }
}
