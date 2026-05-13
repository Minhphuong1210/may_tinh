@extends('admin.layouts.app')
@section('title', isset($promotion) ? 'Sửa Mã KM' : 'Thêm Mã KM')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.promotions.index') }}">Khuyến Mãi</a></li>
    <li class="breadcrumb-item active">{{ isset($promotion) ? 'Sửa' : 'Thêm' }}</li>
@endsection
@section('content')
@php $isEdit = isset($promotion); @endphp
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ $isEdit ? 'Sửa: '.$promotion->name : 'Thêm Mã Khuyến Mãi' }}</div>
            <div class="card-body">
                <form action="{{ $isEdit ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" method="POST">
                    @csrf @if($isEdit) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên Chương Trình <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $promotion->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mã Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $promotion->code ?? '') }}" placeholder="VD: GIAM10" style="text-transform:uppercase" required>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Loại Giảm</label>
                            <select name="type" id="promoType" class="form-select" onchange="updateValueLabel()">
                                <option value="percent" {{ old('type', $promotion->type ?? 'percent') == 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                                <option value="fixed" {{ old('type', $promotion->type ?? '') == 'fixed' ? 'selected' : '' }}>Cố định (đ)</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Giá Trị <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="value" class="form-control" min="0" step="0.01"
                                    value="{{ old('value', $promotion->value ?? '') }}" required>
                                <span class="input-group-text" id="valueUnit">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Đơn Hàng Tối Thiểu</label>
                            <div class="input-group">
                                <input type="number" name="min_order_value" class="form-control" min="0"
                                    value="{{ old('min_order_value', $promotion->min_order_value ?? 0) }}">
                                <span class="input-group-text">đ</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Giảm Tối Đa (cho %)</label>
                            <div class="input-group">
                                <input type="number" name="max_discount" class="form-control" min="0"
                                    value="{{ old('max_discount', $promotion->max_discount ?? '') }}" placeholder="Không giới hạn">
                                <span class="input-group-text">đ</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Số Lần Dùng Tối Đa</label>
                            <input type="number" name="usage_limit" class="form-control" min="1"
                                value="{{ old('usage_limit', $promotion->usage_limit ?? '') }}" placeholder="Không giới hạn">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Bắt Đầu</label>
                            <input type="datetime-local" name="starts_at" class="form-control"
                                value="{{ old('starts_at', isset($promotion->starts_at) ? $promotion->starts_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Hết Hạn</label>
                            <input type="datetime-local" name="expires_at" class="form-control"
                                value="{{ old('expires_at', isset($promotion->expires_at) ? $promotion->expires_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Trạng Thái</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $promotion->status ?? 1) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                            <option value="0" {{ old('status', $promotion->status ?? 1) == 0 ? 'selected' : '' }}>Tắt</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Lưu</button>
                        <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function updateValueLabel() {
    const type = document.getElementById('promoType').value;
    document.getElementById('valueUnit').textContent = type === 'percent' ? '%' : 'đ';
}
updateValueLabel();
</script>
@endpush
