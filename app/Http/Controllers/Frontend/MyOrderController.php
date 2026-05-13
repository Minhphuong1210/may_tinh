<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class MyOrderController extends Controller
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
     * Danh sách đơn hàng của user đang đăng nhập
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items'])
            ->latest()
            ->paginate(10);

        $globalCategories = $this->getGlobalCategories();

        return view('frontend.orders.index', compact('orders', 'globalCategories'));
    }

    /**
     * Chi tiết 1 đơn hàng
     */
    public function show($code)
    {
        $order = Order::where('order_code', $code)
            ->where('user_id', auth()->id())
            ->with(['items.product'])
            ->firstOrFail();

        $globalCategories = $this->getGlobalCategories();

        // Lấy danh sách product_id đã bình luận trong đơn này
        $commentedProductIds = Comment::where('user_id', auth()->id())
            ->whereIn('product_id', $order->items->pluck('product_id'))
            ->pluck('product_id')
            ->toArray();

        return view('frontend.orders.show', compact('order', 'globalCategories', 'commentedProductIds'));
    }

    /**
     * Gửi bình luận cho sản phẩm trong đơn hàng
     */
    public function storeComment(Request $request, $code)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'content'    => 'required|string|min:5|max:2000',
        ]);

        $order = Order::where('order_code', $code)
            ->where('user_id', auth()->id())
            ->where('status', 'delivered')
            ->firstOrFail();

        // Kiểm tra sản phẩm có trong đơn hàng không
        $hasProduct = $order->items()->where('product_id', $request->product_id)->exists();
        if (!$hasProduct) {
            return back()->with('error', 'Sản phẩm không thuộc đơn hàng này.');
        }

        // Kiểm tra đã bình luận chưa
        $alreadyCommented = Comment::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->exists();
        if ($alreadyCommented) {
            return back()->with('error', 'Bạn đã bình luận sản phẩm này rồi.');
        }

        Comment::create([
            'user_id'    => auth()->id(),
            'product_id' => $request->product_id,
            'content'    => $request->content,
            'rating'     => $request->rating,
            'status'     => true,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }
}
