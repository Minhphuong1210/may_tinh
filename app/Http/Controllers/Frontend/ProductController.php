<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use DB;
class ProductController extends Controller
{
    /**
     * Lấy danh mục cho nav layout
     */
    private function getGlobalCategories()
    {
        return Category::where('status', 1)
            ->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->where('status', 1)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Tất cả sản phẩm + filter + search
     */
    public function index(Request $request)
    {
        $query = Product::where('status', 1)->with(['images', 'category', 'brand']);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $childIds = $category->children->pluck('id')->push($category->id);
                $query->whereIn('category_id', $childIds);
            }
        }

        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->brand)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }
        if ($request->filled('price_range')) {
            [$min, $max] = explode('-', $request->price_range);
        
            if ($max == 999999999) {
                
                $query->whereRaw('COALESCE(sale_price, price) >= ?', [$min]);
            } else {
                $query->whereBetween(DB::raw('COALESCE(sale_price, price)'), [$min, $max]);
            }
        }
        switch ($request->sort) {
            case 'price_asc':  $query->orderByRaw('COALESCE(sale_price, price) ASC'); break;
            case 'price_desc': $query->orderByRaw('COALESCE(sale_price, price) DESC'); break;
            case 'name_asc':   $query->orderBy('name'); break;
            case 'popular':    $query->orderByDesc('views'); break;
            default:           $query->latest();
        }

        $products         = $query->paginate(20)->appends($request->all());
        $categories       = Category::where('status', 1)->whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $brands           = Brand::where('status', 1)->orderBy('name')->get();
        $globalCategories = $this->getGlobalCategories();

        return view('frontend.products.index', compact('products', 'categories', 'brands', 'globalCategories'));
    }

    /**
     * AJAX Search
     */
    public function ajaxSearch(Request $request)
    {
        $q = $request->q;
        if (!$q) return response()->json(['html' => '']);

        $query = Product::where('status', 1)->with(['images', 'category']);

        // Search by name, description, slug
        $query->where(function($query) use ($q) {
            $query->where('name', 'like', "%$q%")
                  ->orWhere('description', 'like', "%$q%")
                  ->orWhere('slug', 'like', "%$q%");
        });

        // Search by price if numeric
        if (is_numeric($q)) {
            $query->orWhere('price', '<=', $q)
                  ->orWhere('sale_price', '<=', $q);
        }

        // Search by category name
        $query->orWhereHas('category', function($query) use ($q) {
            $query->where('name', 'like', "%$q%");
        });

        $products = $query->latest()->take(8)->get();

        $html = view('frontend.products._search-results', compact('products'))->render();

        return response()->json(['html' => $html]);
    }

    /**
     * Sản phẩm theo danh mục
     */
    public function category(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->where('status', 1)->firstOrFail();
        $childIds = $category->children->pluck('id')->push($category->id);

        $query = Product::where('status', 1)
            ->whereIn('category_id', $childIds)
            ->with(['images', 'brand']);

        switch ($request->sort) {
            case 'price_asc':  $query->orderByRaw('COALESCE(sale_price, price) ASC'); break;
            case 'price_desc': $query->orderByRaw('COALESCE(sale_price, price) DESC'); break;
            case 'popular':    $query->orderByDesc('views'); break;
            default:           $query->latest();
        }

        $products         = $query->paginate(20)->appends($request->all());
        $brands           = Brand::where('status', 1)->orderBy('name')->get();
        $categories       = Category::where('status', 1)->whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $globalCategories = $this->getGlobalCategories();

        return view('frontend.products.index', compact('products', 'categories', 'brands', 'category', 'globalCategories'));
    }

    /**
     * Chi tiết sản phẩm
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 1)
            ->with(['images', 'specs', 'category', 'brand', 'comments.user', 'variants'])
            ->firstOrFail();

        $product->increment('views');

        $related = Product::where('status', 1)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('images')
            ->latest()
            ->take(8)
            ->get();

        $canComment = false;
        if (auth()->check()) {
            $canComment = \App\Models\Order::where('user_id', auth()->id())
                ->whereHas('items', function($q) use ($product) {
                    $q->where('product_id', $product->id);
                })
                ->exists();
        }

        $globalCategories = $this->getGlobalCategories();

        return view('frontend.products.show', compact('product', 'related', 'globalCategories', 'canComment'));
    }

    /**
     * Gửi bình luận
     */
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|min:5',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        $product = Product::findOrFail($id);

        $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
            ->whereHas('items', function($q) use ($product) {
                $q->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'Bạn chỉ có thể bình luận sau khi đã mua sản phẩm này.');
        }

        \App\Models\Comment::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'content'    => $request->content,
            'rating'     => $request->rating,
            'status'     => true, // Có thể đổi thành false nếu muốn kiểm duyệt
        ]);

        return back()->with('success', 'Cảm ơn bạn đã để lại bình luận!');
    }
}

