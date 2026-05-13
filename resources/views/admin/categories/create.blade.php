@extends('admin.layouts.app')
@section('title', isset($category) ? 'Sửa Danh Mục' : 'Thêm Danh Mục')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Danh Mục</a></li>
    <li class="breadcrumb-item active">{{ isset($category) ? 'Sửa' : 'Thêm' }}</li>
@endsection
@section('content')
@php $isEdit = isset($category); @endphp
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ $isEdit ? 'Sửa: '.$category->name : 'Thêm Danh Mục Mới' }}</div>
            <div class="card-body">
                <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf @if($isEdit) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên Danh Mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Danh Mục Cha</label>
                        <select name="parent_id" class="form-select">
                            <option value="">— Không có (danh mục gốc) —</option>
                            @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ảnh Đại Diện</label>
                        @if($isEdit && $category->image)
                            <div class="mb-2"><img src="{{ Storage::url($category->image) }}" style="height:60px;border-radius:6px"></div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô Tả</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Thứ Tự</label>
                            <input type="number" name="sort_order" class="form-control" min="0"
                                value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ old('status', $category->status ?? 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ old('status', $category->status ?? 1) == 0 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Lưu</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
