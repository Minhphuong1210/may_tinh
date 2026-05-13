@extends('frontend.layout.layout')

@section('title', isset($category) ? $category->name . ' - Laptop World' : 'Tất cả sản phẩm - Laptop World')

@section('content')
<div class="container" style="margin-top:15px; margin-bottom:30px;">

    {{-- Breadcrumb --}}
    <div class="breadcrumb" style="font-size:13px; margin-bottom:10px; color:#666;">
        <a href="{{ route('home') }}">Trang chủ</a>
        @if(isset($category))
            <span> › </span><span>{{ $category->name }}</span>
        @else
            <span> › </span><span>Tất cả sản phẩm</span>
        @endif
        @if(request('q'))
            <span> › </span><span>Tìm kiếm: "{{ request('q') }}"</span>
        @endif
    </div>

    <div class="row">

        {{-- Sidebar --}}
        <div class="col-lg-3 col-md-3" style="padding-right:0;">
            <div class="sidebar-filter">

                {{-- Danh mục --}}
                <div class="filter-box">
                    <div class="filter-title">DANH MỤC SẢN PHẨM</div>
                    <ul class="filter-list">
                        <li class="{{ !request('category') ? 'active' : '' }}">
                            <a href="{{ route('products.index', request()->except('category', 'page')) }}">
                                Tất cả danh mục
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li class="{{ request('category') == $cat->slug ? 'active' : '' }}">
                            <a href="{{ route('products.index', array_merge(request()->except('category','page'), ['category' => $cat->slug])) }}">
                                {{ $cat->name }}
                            </a>
                            @if($cat->children->count())
                            <ul>
                                @foreach($cat->children as $child)
                                <li class="{{ request('category') == $child->slug ? 'active' : '' }}">
                                    <a href="{{ route('products.index', array_merge(request()->except('category','page'), ['category' => $child->slug])) }}">
                                        — {{ $child->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Nhãn hàng --}}
                @if($brands->count())
                <div class="filter-box" style="margin-top:15px;">
                    <div class="filter-title">NHÃN HÀNG</div>
                    <ul class="filter-list">
                        @foreach($brands as $brand)
                        <li class="{{ request('brand') == $brand->slug ? 'active' : '' }}">
                            <a href="{{ route('products.index', array_merge(request()->except('brand','page'), ['brand' => $brand->slug])) }}">
                                {{ $brand->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>
        </div>

        {{-- Danh sách sản phẩm --}}
        <div class="col-lg-9 col-md-9">

            {{-- Toolbar --}}
            <div class="product-toolbar" style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                <div style="font-size:13px; color:#666;">
                    Hiển thị <b>{{ $products->firstItem() }}</b> - <b>{{ $products->lastItem() }}</b>
                    trong tổng số <b>{{ $products->total() }}</b> sản phẩm
                </div>
                <form method="GET" action="{{ request()->url() }}" style="display:flex; gap:8px; align-items:center;">
                    @foreach(request()->except('sort','page') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach

                    <select name="price_range" onchange="this.form.submit()" class="form-control" style="width:auto; height:32px;">
                        <option value="">Chọn giá</option>
                        <option value="0-6000000" {{ request('price_range')=='0-6000000' ? 'selected' : '' }}>Dưới 6 triệu</option>
                        <option value="6000000-10000000" {{ request('price_range')=='6000000-10000000' ? 'selected' : '' }}>6 - 10 triệu</option>
                        <option value="10000000-20000000" {{ request('price_range')=='10000000-20000000' ? 'selected' : '' }}>10 - 20 triệu</option>
                        <option value="20000000-999999999" {{ request('price_range')=='20000000-999999999' ? 'selected' : '' }}>Trên 20 triệu</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()" class="form-control" style="width:auto; font-size:13px; height:32px;">
                        <option value="latest" {{ request('sort','latest')=='latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                        <option value="popular" {{ request('sort')=='popular' ? 'selected' : '' }}>Phổ biến nhất</option>
                    </select>
                </form>
            </div>

            {{-- Grid sản phẩm --}}
            @if($products->count())
                <div class="product-list product-list--4col">
                    @foreach($products as $product)
                        @include('frontend.products._product-card', ['product' => $product])
                    @endforeach
                </div>
                {{-- Pagination --}}
                <div style="margin-top:20px; text-align:center;">
                    {{ $products->links() }}
                </div>
            @else
                <div style="text-align:center; padding:60px 0; color:#999;">
                    <i class="fa fa-search" style="font-size:40px; margin-bottom:15px;"></i>
                    <p>Không tìm thấy sản phẩm phù hợp.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Xem tất cả sản phẩm</a>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.sidebar-filter { background:#fff; border:1px solid #e5e5e5; border-radius:4px; }
.filter-title   { background:#e62e04; color:#fff; padding:10px 15px; font-weight:700; font-size:14px; }
.filter-list    { list-style:none; padding:0; margin:0; }
.filter-list li a { display:block; padding:8px 15px; font-size:13px; color:#333; border-bottom:1px solid #f0f0f0; text-decoration:none; }
.filter-list li a:hover, .filter-list li.active a { color:#e62e04; background:#fff5f5; }
.filter-list li ul { list-style:none; padding:0; margin:0; }
.filter-list li ul li a { padding-left:25px; font-size:12px; }
.filter-box { border-bottom:1px solid #e5e5e5; }
.product-list--4col { display:grid; grid-template-columns:repeat(4, 1fr); gap:12px; }
@media(max-width:768px){ .product-list--4col { grid-template-columns:repeat(2,1fr); } }
</style>
@endpush
