@extends('admin.layouts.app')
@section('title', 'Sửa Thương Hiệu')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}">Thương Hiệu</a></li>
    <li class="breadcrumb-item active">Sửa</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Sửa: {{ $brand->name }}</div>
            <div class="card-body">
                <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $brand->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Logo</label>
                        @if($brand->logo)
                            <div class="mb-2"><img src="{{ Storage::url($brand->logo) }}" style="height:60px;object-fit:contain;background:#f8f9fa;padding:8px;border-radius:6px"></div>
                        @endif
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <div class="form-text">Để trống nếu không đổi</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô Tả</label>
                        <input type="text" name="description" class="form-control" value="{{ old('description', $brand->description) }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $brand->status) == 1 ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ old('status', $brand->status) == 0 ? 'selected' : '' }}>Ẩn</option>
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
