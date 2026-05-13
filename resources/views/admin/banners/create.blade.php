@extends('admin.layouts.app')
@section('title', isset($banner) ? 'Sửa Banner' : 'Thêm Banner')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banners</a></li>
    <li class="breadcrumb-item active">{{ isset($banner) ? 'Sửa' : 'Thêm' }}</li>
@endsection
@section('content')
@php $isEdit = isset($banner); @endphp
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ $isEdit ? 'Sửa Banner: '.$banner->title : 'Thêm Banner Mới' }}</div>
            <div class="card-body">
                <form action="{{ $isEdit ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf @if($isEdit) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tiêu Đề <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $banner->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ảnh Banner {{ $isEdit ? '' : '*' }}</label>
                        @if($isEdit && $banner->image)
                            <div class="mb-2"><img src="{{ Storage::url($banner->image) }}" style="height:80px;border-radius:8px"></div>
                        @endif
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                            accept="image/*" {{ $isEdit ? '' : 'required' }}>
                        <div class="form-text">Kích thước khuyến nghị: 1920x600px</div>
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Link (URL)</label>
                        <input type="text" name="link" class="form-control" placeholder="/products?category=..."
                            value="{{ old('link', $banner->link ?? '') }}">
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
                            <input type="number" name="sort_order" class="form-control" min="0"
                                value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ old('status', $banner->status ?? 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ old('status', $banner->status ?? 1) == 0 ? 'selected' : '' }}>Ẩn</option>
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
