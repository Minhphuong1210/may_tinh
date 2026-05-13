{{-- resources/views/admin/roles/_form.blade.php --}}
<div class="row">
    {{-- Thông tin Role --}}
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Thông Tin Role</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Tên role (slug) <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $role->name ?? '') }}"
                        placeholder="vd: quan_ly_kho" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Chỉ dùng chữ thường và dấu gạch dưới</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tên hiển thị</label>
                    <input type="text" name="display_name" class="form-control @error('display_name') is-invalid @enderror"
                        value="{{ old('display_name', $role->display_name ?? '') }}"
                        placeholder="vd: Quản Lý Kho">
                    @error('display_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Mô tả ngắn về role này...">{{ old('description', $role->description ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    💾 Lưu Role & Phân Quyền
                </button>
            </div>
        </div>
    </div>

    {{-- Danh sách Permissions theo nhóm (Checkbox) --}}
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                Chọn Quyền
                <div>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="checkAll()">Chọn tất cả</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="uncheckAll()">Bỏ chọn</button>
                </div>
            </div>
            <div class="card-body">
                @foreach($permissions as $group => $groupPermissions)
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <h6 class="text-uppercase text-primary fw-bold mb-0 me-2">
                            {{ ucfirst($group) }}
                        </h6>
                        <hr class="flex-grow-1 mb-0">
                        <button type="button" class="btn btn-xs btn-link ms-2 text-decoration-none"
                            onclick="checkGroup('{{ $group }}')">chọn nhóm</button>
                    </div>
                    <div class="row g-2">
                        @foreach($groupPermissions as $permission)
                        <div class="col-sm-6 col-lg-4">
                            <div class="form-check border rounded p-2 {{ in_array($permission->id, $rolePermIds ?? []) ? 'bg-success bg-opacity-10 border-success' : '' }}">
                                <input class="form-check-input perm-check perm-group-{{ $group }}"
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    id="perm_{{ $permission->id }}"
                                    {{ in_array($permission->id, $rolePermIds ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label w-100" for="perm_{{ $permission->id }}">
                                    <span class="d-block small fw-semibold">{{ $permission->display_name }}</span>
                                    <code class="text-muted" style="font-size:0.7rem">{{ $permission->name }}</code>
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function checkAll() {
    document.querySelectorAll('.perm-check').forEach(cb => cb.checked = true);
}
function uncheckAll() {
    document.querySelectorAll('.perm-check').forEach(cb => cb.checked = false);
}
function checkGroup(group) {
    document.querySelectorAll('.perm-group-' + group).forEach(cb => cb.checked = !cb.checked);
}
</script>
@endpush
