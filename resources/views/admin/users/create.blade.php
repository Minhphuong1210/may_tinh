@extends('admin.layouts.app')
@section('title', isset($user) ? 'Sửa User' : 'Thêm User')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người Dùng</a></li>
    <li class="breadcrumb-item active">{{ isset($user) ? 'Sửa' : 'Thêm' }}</li>
@endsection
@section('content')
@php $isEdit = isset($user); @endphp
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ $isEdit ? 'Sửa: '.$user->name : 'Thêm User Mới' }}</div>
            <div class="card-body">
                <form action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
                    @csrf @if($isEdit) @method('PUT') @endif
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Họ Tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name ?? '') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email ?? '') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mật Khẩu{{ $isEdit ? ' (để trống nếu không đổi)' : '' }} @if(!$isEdit)<span class="text-danger">*</span>@endif</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                {{ $isEdit ? '' : 'required' }}>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Xác Nhận Mật Khẩu</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Số Điện Thoại</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ old('status', $user->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $user->status ?? 1) == 0 ? 'selected' : '' }}>Khoá</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Gán Roles</label>
                        <div class="row g-2">
                            @foreach($roles as $role)
                            <div class="col-sm-4">
                                <div class="form-check border rounded p-2">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}"
                                        id="role_{{ $role->id }}"
                                        {{ in_array($role->id, old('roles', $userRoles ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_{{ $role->id }}">
                                        <div class="small fw-semibold">{{ $role->display_name ?? $role->name }}</div>
                                        <div class="text-muted" style="font-size:.7rem">{{ $role->description }}</div>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Lưu</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Huỷ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
