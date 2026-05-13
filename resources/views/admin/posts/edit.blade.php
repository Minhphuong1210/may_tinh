@extends('admin.layouts.app')
@section('title', 'Sửa Bài Viết')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Bài Viết</a></li>
    <li class="breadcrumb-item active">Sửa: {{ Str::limit($post->title, 30) }}</li>
@endsection
@section('content')
    @include('admin.posts.create')
@endsection
