<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('frontend.news.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment views
        $post->increment('views');

        $relatedPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->limit(5)
            ->get();

        return view('frontend.news.show', compact('post', 'relatedPosts'));
    }
}
