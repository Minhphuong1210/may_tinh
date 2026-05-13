@extends('admin.layouts.app')

@section('title', 'Sửa Role: ' . $role->display_name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Phân Quyền: <strong>{{ $role->display_name }}</strong></h1>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">← Quay lại</a>
    </div>

    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.roles._form')
    </form>
</div>
@endsection
