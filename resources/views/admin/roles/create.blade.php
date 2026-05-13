{{-- resources/views/admin/roles/create.blade.php & edit.blade.php dùng chung partial --}}
@extends('admin.layouts.app')

@section('title', 'Tạo Role Mới')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Tạo Role Mới</h1>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">← Quay lại</a>
    </div>

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf
        @include('admin.roles._form', ['rolePermIds' => []])
    </form>
</div>
@endsection
