<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('order_code', 'like', '%' . $request->search . '%')
                ->orWhere('recipient_name', 'like', '%' . $request->search . '%')
                ->orWhere('recipient_phone', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'items.variant', 'user', 'promotion']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status'         => 'required|in:pending,confirmed,processing,shipping,delivered,cancelled,refunded',
            'payment_status' => 'nullable|in:unpaid,paid,refunded',
        ]);

        // Kiểm tra không cho cập nhật ngược trạng thái
        $statusHierarchy = [
            'pending'    => 0,
            'confirmed'  => 1,
            'processing' => 2,
            'shipping'   => 3,
            'delivered'  => 4,
            'cancelled'  => 5,
            'refunded'   => 5,
        ];

        $currentStatusLevel = $statusHierarchy[$order->status] ?? 0;
        $newStatusLevel     = $statusHierarchy[$data['status']] ?? 0;

        // Nếu đã là cancelled/refunded/delivered (trạng thái cuối) thì không cho đổi nữa (trừ trường hợp đặc biệt)
        if (in_array($order->status, ['delivered', 'cancelled', 'refunded'])) {
             return back()->with('error', 'Đơn hàng đã ở trạng thái kết thúc, không thể thay đổi thêm!');
        }

        if ($newStatusLevel < $currentStatusLevel) {
            return back()->with('error', 'Không thể cập nhật ngược trạng thái đơn hàng (từ ' . $order->status . ' về ' . $data['status'] . ')!');
        }

        $order->update($data);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Đã cập nhật trạng thái đơn hàng!');
    }

    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Đã xoá đơn hàng!');
    }
}
