<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', 'published')->latest('published_at')->paginate(12);
        $categories = Category::withCount('posts')->get();
        $tags = Tag::all();
        return view('public.home', compact('posts', 'categories', 'tags'));
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published', 404);
        $post->increment('views');
        $related = Post::where('status', 'published')->where('id', '!=', $post->id)->latest()->take(3)->get();
        return view('public.post', compact('post', 'related'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->q);
        $posts = $q === '' ? collect() : Post::where('status', 'published')
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%");
            })->latest()->limit(8)->get();
        if ($request->ajax()) return response()->json($posts->map(fn ($p) => ['title' => $p->title, 'url' => route('post.show', $p->slug)]));
        return view('public.search', compact('posts', 'q'));
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validate(['body' => ['required', 'min:3', 'max:1000'], 'author_name' => ['nullable', 'string', 'max:80']]);
        Comment::create(['post_id' => $post->id, 'user_id' => Auth::id(), 'author_name' => $data['author_name'] ?? Auth::user()?->name, 'body' => $data['body']]);
        return back()->with('success', 'Yorumunuz gönderildi.');
    }

    public function rss()
    {
        $posts = Post::where('status', 'published')->latest('published_at')->take(20)->get();
        return response()->view('public.rss', compact('posts'))->header('Content-Type', 'application/rss+xml');
    }
}
