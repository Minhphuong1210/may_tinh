@extends('admin.layouts.app')
@section('title', 'Sửa Mã KM')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.promotions.index') }}">Khuyến Mãi</a></li>
    <li class="breadcrumb-item active">Sửa</li>
@endsection
@section('content')
    @include('admin.promotions.create')
@endsection
