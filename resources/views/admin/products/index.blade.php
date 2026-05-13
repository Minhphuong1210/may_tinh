@extends('admin.layouts.app')
@section('title', 'Products')
@section('breadcrumb') <li class="breadcrumb-item active">Sản Phẩm</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i>Quản Lý Sản Phẩm</h4>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm Sản Phẩm</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Tìm tên hoặc SKU..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Hiện</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-filter me-1"></i>Lọc</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:70px">Ảnh</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Danh Mục</th>
                    <th>Thương Hiệu</th>
                    <th class="text-end">Giá Niêm Yết</th>
                    <th class="text-end">Giá Bán</th>
                    <th class="text-center">Tồn Kho</th>
                    <th class="text-center">Nổi Bật</th>
                    <th class="text-center">Trạng Thái</th>
                    <th class="text-center">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        @if($product->thumbnail)
                        <img src="{{ Storage::url($product->thumbnail) }}" style="width:60px;height:45px;object-fit:cover;border-radius:6px" >
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ Str::limit($product->name, 45) }}</div>
                        <code class="small text-muted">{{ $product->sku }}</code>
                    </td>
                    <td class="small">{{ $product->category->name ?? '—' }}</td>
                    <td class="small">{{ $product->brand->name ?? '—' }}</td>
                    <td class="text-end small">{{ number_format($product->price) }}đ</td>
                    <td class="text-end small">
                        @if($product->sale_price)
                            <span class="text-danger fw-semibold">{{ number_format($product->sale_price) }}đ</span>
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{ $product->stock <= 5 ? 'danger' : ($product->stock <= 20 ? 'warning' : 'success') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($product->is_featured) <i class="bi bi-star-fill text-warning"></i> @else <span class="text-muted">—</span> @endif
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{ $product->status ? 'success' : 'danger' }}">{{ $product->status ? 'Hiện' : 'Ẩn' }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá sản phẩm?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted py-4">Chưa có sản phẩm nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages()) <div class="p-3">{{ $products->links() }}</div> @endif
</div>
@endsection
