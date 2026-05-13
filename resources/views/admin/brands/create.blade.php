@extends('admin.layouts.app')
@section('title', isset($brand) ? 'Sửa Thương Hiệu' : 'Thêm Thương Hiệu')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}">Thương Hiệu</a></li>
    <li class="breadcrumb-item active">{{ isset($brand) ? 'Sửa' : 'Thêm' }}</li>
@endsection
@section('content')
@php $isEdit = isset($brand); @endphp
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ $isEdit ? 'Sửa: '.$brand->name : 'Thêm Thương Hiệu Mới' }}</div>
            <div class="card-body">
                <form action="{{ $isEdit ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf @if($isEdit) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên Thương Hiệu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $brand->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Logo</label>
                        @if($isEdit && $brand->logo)
                            <div class="mb-2"><img src="{{ Storage::url($brand->logo) }}" style="height:60px;object-fit:contain;background:#f8f9fa;padding:8px;border-radius:6px"></div>
                        @endif
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        @if($isEdit) <div class="form-text">Để trống nếu không đổi logo</div> @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô Tả</label>
                        <input type="text" name="description" class="form-control"
                            value="{{ old('description', $brand->description ?? '') }}" placeholder="Slogan hoặc mô tả ngắn">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $brand->status ?? 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ old('status', $brand->status ?? 1) == 0 ? 'selected' : '' }}>Ẩn</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Lưu</button>
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
