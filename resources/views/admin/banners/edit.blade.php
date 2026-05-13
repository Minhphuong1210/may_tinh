@extends('admin.layouts.app')
@section('title', 'Sửa Banner')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banners</a></li>
    <li class="breadcrumb-item active">Sửa</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Sửa Banner: {{ $banner->title }}</div>
            <div class="card-body">
                <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tiêu Đề <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $banner->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ảnh Banner</label>
                        @if($banner->image)
                            <div class="mb-2"><img src="{{ Storage::url($banner->image) }}" style="height:80px;border-radius:8px" ></div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">Để trống nếu không đổi ảnh</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Link (URL)</label>
                        <input type="text" name="link" class="form-control" value="{{ old('link', $banner->link) }}">
                    </div>
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-semibold">Vị Trí</label>
                            <select name="position" class="form-select">
                                @foreach([
                                    'slider'      => 'Slide chính (Giữa)',
                                    'side_top'    => 'Banner Phải - Trên',
                                    'side_bottom' => 'Banner Phải - Dưới',
                                    'sidebar'     => 'Sidebar (Nếu có)'
                                ] as $val => $label)
                                <option value="{{ $val }}" {{ old('position', $banner->position ?? 'slider') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Thứ Tự</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ old('status', $banner->status) == 1 ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ old('status', $banner->status) == 0 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Lưu</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
