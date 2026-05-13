<x-mail::message>
#  Cảm ơn bạn đã đặt hàng!

Chào **{{ $order->recipient_name }}**,  

Đơn hàng **#{{ $order->order_code }}** của bạn đã được tiếp nhận 🎉

---

##  Thông tin đơn hàng

<table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; border:1px solid #eee;">
    <thead>
        <tr style="background-color:#f8f8f8;">
            <th align="left">Sản phẩm</th>
            <th align="center">SL</th>
            <th align="right">Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr style="border-top:1px solid #eee;">
            <td>{{ $item->product_name }}</td>
            <td align="center">{{ $item->quantity }}</td>
            <td align="right">{{ number_format($item->total_price) }}đ</td>
        </tr>
        @endforeach
    </tbody>
</table>

---

##  Tổng thanh toán

<table width="100%" cellpadding="6">
    <tr>
        <td><strong>Tổng cộng:</strong></td>
        <td align="right"><strong style="color:#e53935; font-size:16px;">
            {{ number_format($order->total) }}đ
        </strong></td>
    </tr>
</table>

---

##  Thông tin giao hàng

- **Phương thức thanh toán:** {{ strtoupper($order->payment_method) }}  
- **Địa chỉ:** {{ $order->recipient_address }}

---

<x-mail::button :url="route('my-orders.show', $order->order_code)">
 Xem chi tiết đơn hàng
</x-mail::button>

---

Nếu bạn có bất kỳ câu hỏi nào, hãy liên hệ với chúng tôi bất cứ lúc nào  

Trân trọng,  
**{{ env('MAIL_FROM_NAME') }}**
</x-mail::message>