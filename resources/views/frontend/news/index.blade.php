@extends('frontend.layout.layout')

@section('title', 'Tin tức - Laptop World')

@section('content')
<div class="container" style="margin-top:20px; margin-bottom:40px;">
    <div class="section-title-wrap">
        <div class="section-title-line"></div>
        <h2 class="section-title">TIN TỨC MỚI NHẤT</h2>
        <div class="section-title-line"></div>
    </div>

    @if($posts->count())
        <div class="news-list" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:25px; margin-top:20px;">
            @foreach($posts as $post)
                <div class="news-item" style="background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.05); transition:transform 0.3s;">
                    <a href="{{ route('news.show', $post->slug) }}" style="display:block; aspect-ratio:16/9; overflow:hidden;">
                        <img src="{{ $post->thumbnail ? asset('storage/'.$post->thumbnail) : 'https://placehold.co/600x400?text=No+Image' }}" 
                             alt="{{ $post->title }}" style="width:100%; height:100%; object-fit:cover;">
                    </a>
                    <div class="news-info" style="padding:15px;">
                        <span style="font-size:12px; color:#777;"><i class="fa fa-calendar"></i> {{ $post->published_at ? $post->published_at->format('d/m/Y') : $post->created_at->format('d/m/Y') }}</span>
                        <h3 style="margin:10px 0; font-size:16px; min-height:44px;">
                            <a href="{{ route('news.show', $post->slug) }}" style="text-decoration:none; color:#333; font-weight:700;">{{ Str::limit($post->title, 60) }}</a>
                        </h3>
                        <p style="font-size:13px; color:#555; line-height:1.5; margin-bottom:15px;">{{ Str::limit($post->excerpt, 100) }}</p>
                        <a href="{{ route('news.show', $post->slug) }}" style="color:var(--primary-color); font-weight:700; font-size:13px; text-decoration:none;">Xem thêm →</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div style="margin-top:30px;">
            {{ $posts->links() }}
        </div>
    @else
        <div style="text-align:center; padding:50px 0;">
            <p>Hiện chưa có tin tức nào.</p>
        </div>
    @endif
</div>
@endsection
