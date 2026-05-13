@extends('admin.layouts.app')
@section('title', 'Sửa User')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người Dùng</a></li>
    <li class="breadcrumb-item active">Sửa: {{ $user->name }}</li>
@endsection
@section('content')
    @include('admin.users.create')
@endsection
