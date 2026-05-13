<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpec;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['category', 'brand'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%');
            })
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = Category::where('status', 1)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $brands = Brand::where('status', 1)->orderBy('name')->get();
      
        return view('admin.products.create', compact('categories', 'brands',));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'thumbnail' => 'nullable|image|max:5120',
            'is_featured' => 'boolean',
            'status' => 'required|in:0,1',
            // Specs
            'specs' => 'nullable|array',
            'specs.*.name' => 'required|string|max:255',
            'specs.*.value' => 'required|string|max:255',
            // Images
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            // Variants
            'variants' => 'nullable|array',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.sale_price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.sku' => 'nullable|string',
        ]);
        DB::beginTransaction();
        try {
            $data['slug'] = Str::slug($data['name']); 
            $data['is_featured'] = $request->boolean('is_featured');

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail'] = $request->file('thumbnail')->store('products', 'public');
            }

            $product = Product::create($data);

            // Lưu specs
            if ($request->filled('specs')) {
                foreach ($request->specs as $i => $spec) {
                    if (!empty($spec['name']) && !empty($spec['value'])) {
                        ProductSpec::create([
                            'product_id' => $product->id,
                            'spec_name' => $spec['name'],
                            'spec_value' => $spec['value'],
                            'sort_order' => $i,
                        ]);
                    }
                }
            }

            // Lưu thêm ảnh
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $i => $image) {
                    $path = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $path,
                        'is_main' => $i === 0 && !$request->hasFile('thumbnail'),
                        'sort_order' => $i,
                    ]);
                }
            }

            // Lưu biến thể
            if ($request->filled('variants')) {
                foreach ($request->variants as $v) {
                    \App\Models\ProductVariant::create([
                        'product_id' => $product->id,
                        'variant_name' => $v['name'],
                        'sku' => $v['sku'] ?? ($product->sku . '-' . \Illuminate\Support\Str::random(4)),
                        'price' => $v['price'],
                        'sale_price' => $v['sale_price'],
                        'stock' => $v['stock'],
                        'status' => 1,
                    ]);
                }
            }
            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Đã thêm sản phẩm thành công!');
    
        } catch (\Throwable $th) {
            DB::rollBack();
    
            Log::error('Lỗi thêm sản phẩm: ' . $th->getMessage());
    
            return back()->withInput()
                ->with('error', 'Có lỗi xảy ra, vui lòng thử lại!');
        }
    }

    public function edit(Product $product)
    {
        $product->load(['specs', 'images', 'category', 'brand']);
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $brands = Brand::where('status', 1)->orderBy('name')->get();
      
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'thumbnail' => 'nullable|image|max:5120',
            'is_featured' => 'boolean',
            'status' => 'required|in:0,1',
            'specs' => 'nullable|array',
            'specs.*.name' => 'required|string|max:255',
            'specs.*.value' => 'required|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            // Variants
            'variants' => 'nullable|array',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.sale_price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.sku' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('products', 'public');
        }

        $product->update($data);

        // Cập nhật specs (xoá cũ, thêm mới)
        $product->specs()->delete();
        if ($request->filled('specs')) {
            foreach ($request->specs as $i => $spec) {
                if (!empty($spec['name']) && !empty($spec['value'])) {
                    ProductSpec::create([
                        'product_id' => $product->id,
                        'spec_name' => $spec['name'],
                        'spec_value' => $spec['value'],
                        'sort_order' => $i,
                    ]);
                }
            }
        }

        // Thêm ảnh mới
        if ($request->hasFile('images')) {
            $lastOrder = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_main' => false,
                    'sort_order' => $lastOrder + $i + 1,
                ]);
            }
        }

        // Cập nhật biến thể (Xoá cũ thêm mới cho nhanh)
        $product->variants()->delete();
        if ($request->filled('variants')) {
            foreach ($request->variants as $v) {
                \App\Models\ProductVariant::create([
                    'product_id' => $product->id,
                    'variant_name' => $v['name'],
                    'sku' => $v['sku'] ?? ($product->sku . '-' . \Illuminate\Support\Str::random(4)),
                    'price' => $v['price'],
                    'sale_price' => $v['sale_price'],
                    'stock' => $v['stock'],
                    'status' => 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật sản phẩm!');
    }

    public function destroy(Product $product)
    {
        $product->specs()->delete();
        $product->variants()->delete();
        $product->images()->delete();
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Đã xoá sản phẩm!');
    }
}
