@extends('frontend.layout.layout')

@section('title', $post->title . ' - Laptop World')

@section('content')
<div class="container" style="margin-top:20px; margin-bottom:40px;">
    <div style="display:flex; gap:30px;">
        <div style="flex:1;">
            <div class="breadcrumb" style="font-size:13px; margin-bottom:15px; color:#777;">
                <a href="{{ route('home') }}" style="color:#777; text-decoration:none;">Trang chủ</a> / 
                <a href="{{ route('news.index') }}" style="color:#777; text-decoration:none;">Tin tức</a> / 
                <span>Chi tiết</span>
            </div>
            
            <h1 style="font-size:28px; font-weight:800; color:#333; margin-bottom:15px;">{{ $post->title }}</h1>
            
            <div style="display:flex; align-items:center; gap:20px; color:#777; font-size:13px; margin-bottom:25px; padding-bottom:15px; border-bottom:1px solid #eee;">
                <span><i class="fa fa-calendar"></i> {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : $post->created_at->format('d/m/Y H:i') }}</span>
                <span><i class="fa fa-eye"></i> {{ $post->views }} lượt xem</span>
                <span><i class="fa fa-user"></i> {{ $post->author->name ?? 'Admin' }}</span>
            </div>

            <div class="post-content" style="line-height:1.8; font-size:15px; color:#333;">
                {!! $post->content !!}
            </div>
        </div>

        <div style="width:300px;">
            <div style="background:#fff; border-radius:8px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
                <h3 style="font-size:16px; font-weight:800; margin-bottom:20px; border-left:4px solid var(--primary-color); padding-left:10px;">TIN TỨC KHÁC</h3>
                @foreach($relatedPosts as $rp)
                <div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #eee;">
                    <a href="{{ route('news.show', $rp->slug) }}" style="display:flex; gap:10px; text-decoration:none; color:#333;">
                        <img src="{{ $rp->thumbnail ? asset('storage/'.$rp->thumbnail) : 'https://placehold.co/100x70?text=No+Image' }}" 
                             style="width:80px; height:60px; object-fit:cover; border-radius:4px;">
                        <span style="font-size:13px; font-weight:600; line-height:1.4;">{{ Str::limit($rp->title, 50) }}</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
