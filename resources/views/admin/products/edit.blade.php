@extends('admin.layouts.app')
@section('title', 'Sửa Sản Phẩm')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Sản Phẩm</a></li>
    <li class="breadcrumb-item active">Sửa: {{ Str::limit($product->name, 30) }}</li>
@endsection
@section('content')
    @include('admin.products.create')
@endsection
