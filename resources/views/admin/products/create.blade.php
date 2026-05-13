@extends('admin.layouts.app')
@section('title', isset($product) ? 'Sửa Sản Phẩm' : 'Thêm Sản Phẩm')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Sản Phẩm</a></li>
    <li class="breadcrumb-item active">{{ isset($product) ? 'Sửa' : 'Thêm' }}</li>
@endsection
@section('content')
@php $isEdit = isset($product); @endphp
<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf @if($isEdit) @method('PUT') @endif
    <div class="row g-4">
        {{-- Cột trái: thông tin chính --}}
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Thông Tin Cơ Bản</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên Sản Phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $product->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Danh Mục <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">— Chọn danh mục —</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Thương Hiệu</label>
                            <select name="brand_id" class="form-select">
                                <option value="">— Không có —</option>
                                @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô Tả Ngắn</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội Dung Chi Tiết</label>
                        <textarea name="content" id="content" class="form-control" rows="8">{{ old('content', $product->content ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Thông số kỹ thuật --}}
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    Thông Số Kỹ Thuật
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSpec()">+ Thêm dòng</button>
                </div>
                <div class="card-body">
                    <div id="specs-container">
                        @if($isEdit)
                            @foreach($product->specs as $i => $spec)
                            <div class="row g-2 mb-2 spec-row">
                                <div class="col-5"><input type="text" name="specs[{{ $i }}][name]" class="form-control form-control-sm" placeholder="Tên (vd: CPU)" value="{{ $spec->spec_name }}"></div>
                                <div class="col-6"><input type="text" name="specs[{{ $i }}][value]" class="form-control form-control-sm" placeholder="Giá trị (vd: Intel i7)" value="{{ $spec->spec_value }}"></div>
                                <div class="col-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.spec-row').remove()"><i class="bi bi-x"></i></button></div>
                            </div>
                            @endforeach
                        @else
                            <div class="row g-2 mb-2 spec-row">
                                <div class="col-5"><input type="text" name="specs[0][name]" class="form-control form-control-sm" placeholder="Tên (vd: CPU)"></div>
                                <div class="col-6"><input type="text" name="specs[0][value]" class="form-control form-control-sm" placeholder="Giá trị (vd: Intel Core i7)"></div>
                                <div class="col-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.spec-row').remove()"><i class="bi bi-x"></i></button></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Biến thể --}}
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                    <span class="fw-bold text-primary"><i class="bi bi-layers-half me-1"></i>Biến Thể Sản Phẩm</span>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addVariant()">+ Thêm biến thể</button>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3 italic">Lưu ý: Nếu có biến thể, giá ở cột Phải sẽ là giá mặc định. Người dùng sẽ chọn cấu hình để xem giá chính xác.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead class="table-light">
                                <tr class="text-center small">
                                    <th style="width: 30%">Tên biến thể (vd: 16GB/512GB)</th>
                                    <th>Mã SKU</th>
                                    <th>Giá Niêm Yết</th>
                                    <th>Giá KM</th>
                                    <th>Kho</th>
                                    <th style="width: 50px"></th>
                                </tr>
                            </thead>
                            <tbody id="variants-container">
                                @if($isEdit && $product->variants->count())
                                    @foreach($product->variants as $v)
                                    <tr class="variant-row">
                                        <td><input type="text" name="variants[{{ $loop->index }}][name]" class="form-control form-control-sm" value="{{ $v->variant_name }}" required></td>
                                        <td><input type="text" name="variants[{{ $loop->index }}][sku]" class="form-control form-control-sm" value="{{ $v->sku }}"></td>
                                        <td><input type="number" name="variants[{{ $loop->index }}][price]" class="form-control form-control-sm text-end" value="{{ (int)$v->price }}" required></td>
                                        <td><input type="number" name="variants[{{ $loop->index }}][sale_price]" class="form-control form-control-sm text-end" value="{{ $v->sale_price ? (int)$v->sale_price : '' }}"></td>
                                        <td><input type="number" name="variants[{{ $loop->index }}][stock]" class="form-control form-control-sm text-center" value="{{ $v->stock }}" required></td>
                                        <td class="text-center"><button type="button" class="btn btn-link text-danger p-0" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button></td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phải: giá, ảnh, trạng thái --}}
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Giá & Kho</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Giá Niêm Yết <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                min="0" value="{{ old('price', $product->price ?? '') }}" required>
                            <span class="input-group-text">đ</span>
                        </div>
                        @error('price')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Giá Khuyến Mãi</label>
                        <div class="input-group">
                            <input type="number" name="sale_price" class="form-control" min="0"
                                value="{{ old('sale_price', $product->sale_price ?? '') }}" placeholder="Để trống nếu không có">
                            <span class="input-group-text">đ</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tồn Kho <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" min="0"
                            value="{{ old('stock', $product->stock ?? 0) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mã SKU</label>
                        <input type="text" name="sku" class="form-control" placeholder="Để trống tự động"
                            value="{{ old('sku', $product->sku ?? '') }}">
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Ảnh Đại Diện</div>
                <div class="card-body">
                    @if($isEdit && $product->thumbnail)
                        <img src="{{ Storage::url($product->thumbnail) }}" class="img-fluid rounded mb-2" style="max-height:150px;object-fit:cover">
                    @endif
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    @if($isEdit) <div class="form-text">Để trống nếu không đổi ảnh</div> @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Thêm Ảnh Sản Phẩm</div>
                <div class="card-body">
                    <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                    <div class="form-text">Có thể chọn nhiều ảnh cùng lúc</div>
                    @if($isEdit && $product->images->count())
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach($product->images as $img)
                        <img src="{{ Storage::url($img->image) }}" style="width:60px;height:45px;object-fit:cover;border-radius:4px" >
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Cài Đặt</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $product->status ?? 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ old('status', $product->status ?? 1) == 0 ? 'selected' : '' }}>Ẩn</option>
                        </select>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                            {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_featured">Sản Phẩm Nổi Bật ⭐</label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save me-1"></i>Lưu Sản Phẩm</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Huỷ</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let specIdx = {{ $isEdit ? $product->specs->count() : 1 }};
function addSpec() {
    const container = document.getElementById('specs-container');
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 spec-row';
    row.innerHTML = `
        <div class="col-5"><input type="text" name="specs[${specIdx}][name]" class="form-control form-control-sm" placeholder="Tên (vd: CPU)"></div>
        <div class="col-6"><input type="text" name="specs[${specIdx}][value]" class="form-control form-control-sm" placeholder="Giá trị"></div>
        <div class="col-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.spec-row').remove()"><i class="bi bi-x"></i></button></div>
    `;
    container.appendChild(row);
    specIdx++;
}
let variantIdx = {{ $isEdit ? $product->variants->count() : 0 }};
function addVariant() {
    const container = document.getElementById('variants-container');
    const tr = document.createElement('tr');
    tr.className = 'variant-row';
    tr.innerHTML = `
        <td><input type="text" name="variants[${variantIdx}][name]" class="form-control form-control-sm" placeholder="vd: 16GB / 512GB" required></td>
        <td><input type="text" name="variants[${variantIdx}][sku]" class="form-control form-control-sm" placeholder="SKU"></td>
        <td><input type="number" name="variants[${variantIdx}][price]" class="form-control form-control-sm text-end" placeholder="Giá" required></td>
        <td><input type="number" name="variants[${variantIdx}][sale_price]" class="form-control form-control-sm text-end" placeholder="KM"></td>
        <td><input type="number" name="variants[${variantIdx}][stock]" class="form-control form-control-sm text-center" value="10" required></td>
        <td class="text-center"><button type="button" class="btn btn-link text-danger p-0" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button></td>
    `;
    container.appendChild(tr);
    variantIdx++;
}
</script>
@endpush
