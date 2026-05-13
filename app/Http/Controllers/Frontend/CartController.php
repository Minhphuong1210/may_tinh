<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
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
     * Hiển thị giỏ hàng
     */
    public function index()
    {
        $cart  = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $globalCategories = $this->getGlobalCategories();
        return view('frontend.cart.index', compact('cart', 'total', 'globalCategories'));
    }

    /**
     * Thêm vào giỏ hàng (AJAX POST)
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? \App\Models\ProductVariant::find($request->variant_id) : null;

        $cart    = session('cart', []);
        // Key uniquely identifies combinations (Product + Variant)
        $key     = 'p_' . $product->id . ($variant ? '_v_' . $variant->id : '');

        $name  = $product->name . ($variant ? ' - ' . $variant->variant_name : '');
        $price = $variant ? ($variant->sale_price ?? $variant->price) : ($product->sale_price ?? $product->price);
        
        $thumb = $product->thumbnail
            ? (str_starts_with($product->thumbnail, 'image') ? asset($product->thumbnail) : asset('storage/' . $product->thumbnail))
            : asset('laptopworld.vn/static/assets/default/images/no-image.png');

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $request->qty;
        } else {
            $cart[$key] = [
                'product_id'   => $product->id,
                'variant_id'   => $variant ? $variant->id : null,
                'name'         => $name,
                'variant_name' => $variant ? $variant->variant_name : null,
                'sku'          => $variant ? $variant->sku : $product->sku,
                'slug'         => $product->slug,
                'price'        => (int)$price,
                'thumbnail'    => $thumb,
                'qty'          => $request->qty,
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'success'    => true,
            'cart_count' => count($cart),
            'message'    => 'Đã thêm vào giỏ hàng!',
        ]);
    }

    /**
     * Cập nhật số lượng
     */
    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);
        if (isset($cart[$request->key])) {
            $cart[$request->key]['qty'] = $request->qty;
            session(['cart' => $cart]);
        }

        $itemTotal = 0;
        $total     = 0;
        foreach ($cart as $k => $item) {
            $sub = $item['price'] * $item['qty'];
            $total += $sub;
            if ($k === $request->key) {
                $itemTotal = $sub;
            }
        }

        return response()->json([
            'success'    => true,
            'item_total' => number_format($itemTotal, 0, ',', '.'),
            'total'      => number_format($total, 0, ',', '.'),
            'cart_count' => count($cart),
        ]);
    }

    /**
     * Xóa 1 sản phẩm khỏi giỏ
     */
    public function remove(Request $request)
    {
        $cart = session('cart', []);
        unset($cart[$request->key]);
        session(['cart' => $cart]);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return response()->json([
            'success'    => true,
            'total'      => number_format($total, 0, ',', '.'),
            'cart_count' => count($cart),
        ]);
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('info', 'Đã xóa toàn bộ giỏ hàng.');
    }
}
