<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::with('category')->latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => null, 'categories' => Category::all(), 'tags' => Tag::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:180',
            'excerpt' => 'nullable|max:500',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:draft,published',
        ]);
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['user_id'] = Auth::id();
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $post = Post::create($data);
        $post->tags()->sync($request->input('tags', []));
        return redirect()->route('admin.posts.index')->with('success', 'Yazı kaydedildi.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', ['post' => $post, 'categories' => Category::all(), 'tags' => Tag::all()]);
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|max:180',
            'excerpt' => 'nullable|max:500',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:draft,published',
        ]);
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $post->update($data);
        $post->tags()->sync($request->input('tags', []));
        return redirect()->route('admin.posts.index')->with('success', 'Yazı güncellendi.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Yazı silindi.');
    }
}
