@extends('admin.layouts.app')
@section('title', isset($post) ? 'Sửa Bài Viết' : 'Viết Bài Mới')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Bài Viết</a></li>
    <li class="breadcrumb-item active">{{ isset($post) ? 'Sửa' : 'Viết Bài' }}</li>
@endsection
@section('content')
@php $isEdit = isset($post); @endphp
<form action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf @if($isEdit) @method('PUT') @endif
    <div class="row g-4">
        {{-- Nội dung --}}
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tiêu Đề <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror"
                            value="{{ old('title', $post->title ?? '') }}" placeholder="Tiêu đề bài viết..." required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô Tả Ngắn</label>
                        <textarea name="excerpt" class="form-control" rows="3" placeholder="Tóm tắt ngắn gọn...">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội Dung <span class="text-danger">*</span></label>
                        <textarea name="content" id="postContent" class="form-control" rows="15"
                            required>{{ old('content', $post->content ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar cài đặt --}}
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Cài Đặt Bài Viết</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Danh Mục</label>
                        <select name="category" class="form-select">
                            <option value="">— Chọn danh mục —</option>
                            @foreach(['tin-tuc'=>'Tin Tức', 'review'=>'Review', 'huong-dan'=>'Hướng Dẫn', 'khuyen-mai'=>'Khuyến Mãi'] as $val => $label)
                            <option value="{{ $val }}" {{ old('category', $post->category ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tags</label>
                        <input type="text" name="tags" class="form-control" placeholder="laptop, gaming, review..."
                            value="{{ old('tags', $post->tags ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status', $post->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Bản Nháp</option>
                            <option value="published" {{ old('status', $post->status ?? '') == 'published' ? 'selected' : '' }}>Xuất Bản</option>
                            <option value="archived" {{ old('status', $post->status ?? '') == 'archived' ? 'selected' : '' }}>Lưu Trữ</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ngày Xuất Bản</label>
                        <input type="datetime-local" name="published_at" class="form-control"
                            value="{{ old('published_at', isset($post->published_at) ? $post->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                            {{ old('is_featured', $post->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="isFeatured">Bài Viết Nổi Bật</label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Ảnh Đại Diện</div>
                <div class="card-body">
                    @if($isEdit && $post->thumbnail)
                        <img src="{{ Storage::url($post->thumbnail) }}" class="img-fluid rounded mb-2" style="max-height:150px;object-fit:cover">
                    @endif
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    @if($isEdit) <div class="form-text">Để trống nếu không đổi</div> @endif
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save me-1"></i>Lưu Bài Viết</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">Huỷ</a>
            </div>
        </div>
    </div>
</form>
@endsection
