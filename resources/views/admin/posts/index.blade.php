@extends('admin.layouts.app')
@section('title', 'Bài Viết')
@section('breadcrumb') <li class="breadcrumb-item active">Bài Viết</li> @endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-file-text me-2"></i>Quản Lý Bài Viết</h4>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Viết Bài</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.posts.index') }}" method="GET" class="row g-3">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control" placeholder="Tìm tiêu đề bài viết..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i>Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th style="width:80px">Ảnh</th><th>Tiêu Đề</th><th>Danh Mục</th><th>Tác Giả</th><th class="text-center">Lượt Xem</th><th class="text-center">Nổi Bật</th><th class="text-center">Trạng Thái</th><th>Ngày Đăng</th><th class="text-center">Thao Tác</th></tr></thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td>
                        @if($post->thumbnail)
                        <img src="{{ Storage::url($post->thumbnail) }}" style="width:70px;height:45px;object-fit:cover;border-radius:6px" >
                        @else <span class="text-muted">—</span> @endif
                    </td>
                    <td><strong>{{ Str::limit($post->title, 50) }}</strong></td>
                    <td class="small"><span class="badge bg-secondary">{{ $post->category ?? '—' }}</span></td>
                    <td class="small text-muted">{{ $post->author->name ?? '—' }}</td>
                    <td class="text-center small">{{ number_format($post->views) }}</td>
                    <td class="text-center">{{ $post->is_featured ? '⭐' : '—' }}</td>
                    <td class="text-center">
                        @php $statusColor = ['draft'=>'secondary','published'=>'success','archived'=>'danger']; @endphp
                        <span class="badge bg-{{ $statusColor[$post->status] ?? 'secondary' }}">{{ ucfirst($post->status) }}</span>
                    </td>
                    <td class="small text-muted">{{ $post->published_at ? $post->published_at->format('d/m/Y') : '—' }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Xoá bài viết này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Chưa có bài viết nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages()) <div class="p-3">{{ $posts->links() }}</div> @endif
</div>
@endsection
