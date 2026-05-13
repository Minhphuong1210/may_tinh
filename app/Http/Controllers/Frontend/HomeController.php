<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Danh mục cho nav layout
        $globalCategories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->where('status', 1)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();



        // Banner slider chính
        $banners = Banner::where('status', 1)
            ->where('position', 'slider')
            ->orderBy('sort_order')
            ->get();

        // Banners bên phải
        $sideTopBanners = Banner::where('status', 1)
            ->where('position', 'side_top')
            ->orderBy('sort_order')
            ->get();

        $sideBottomBanners = Banner::where('status', 1)
            ->where('position', 'side_bottom')
            ->orderBy('sort_order')
            ->get();


        // Sản phẩm nổi bật
        $featuredProducts = Product::where('status', 1)
            ->where('is_featured', 1)
            ->with(['images', 'category'])
            ->latest()
            ->take(8)
            ->get();

        // Sản phẩm mới nhất
        $newProducts = Product::where('status', 1)
            ->with(['images', 'category'])
            ->latest()
            ->take(16)
            ->get();

        // Thương hiệu nổi bật
        $brands = Brand::where('status', 1)
            ->orderBy('name')
            ->take(12)
            ->get();

        // Danh mục cấp 1 kèm sản phẩm mới nhất (hiển thị section "Sản phẩm theo danh mục")
        $categoryProducts = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with([
                'products' => function ($q) {
                    $q->where('status', 1)
                      ->with(['images'])
                      ->latest()
                      ->take(8);
                }
            ])
            ->orderBy('sort_order')
            ->take(5)
            ->get()
            ->filter(fn($cat) => $cat->products->count() > 0);

        return view('frontend.home', compact(
            'globalCategories',
            'banners',
            'sideTopBanners',
            'sideBottomBanners',
            'featuredProducts',
            'newProducts',
            'brands',
            'categoryProducts'
        ));

    }
}

