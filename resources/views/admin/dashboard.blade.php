@extends('layouts.app')

@section('title', 'Yönetim Paneli — Kod Günlüğü')

@section('content')
<section class="dashboard-shell">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <span>Yönetim</span>
        </div>
        <nav>
            <a class="active" href="{{ route('admin.dashboard') }}">Genel bakış</a>
            <a href="{{ route('admin.posts.index') }}">Yazılar</a>
            <a href="{{ route('admin.posts.create') }}">Yeni yazı</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}">Kullanıcılar</a>
            @endif
            <a href="{{ route('home') }}">Siteyi görüntüle</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="admin-logout">Çıkış yap</button>
        </form>
    </aside>

    <div class="dashboard-main">
        <header class="dashboard-header">
            <div>
                <p>Hoş geldiniz</p>
                <h1>{{ auth()->user()->name }}</h1>
            </div>
            <a class="primary" href="{{ route('admin.posts.create') }}">+ Yeni yazı</a>
        </header>

        <div class="dashboard-stats">
            <article><span>Yayınlanan yazılar</span><strong>{{ \App\Models\Post::where('status', 'published')->count() }}</strong></article>
            <article><span>Taslaklar</span><strong>{{ \App\Models\Post::where('status', 'draft')->count() }}</strong></article>
            <article><span>Yorumlar</span><strong>{{ \App\Models\Comment::count() }}</strong></article>
            <article><span>Kullanıcılar</span><strong>{{ \App\Models\User::count() }}</strong></article>
        </div>

        <div class="dashboard-grid">
            <section class="dashboard-panel users-preview">
                <div class="panel-heading"><h2>Son kullanıcılar</h2>
                    @if(auth()->user()->isAdmin())<a href="{{ route('admin.users.index') }}">Tümünü gör</a>@endif
                </div>
                @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                    <div class="dashboard-user">
                        <div><b>{{ $user->name }}</b><small>{{ $user->email }}</small></div>
                        <span class="role {{ $user->role }}">{{ $user->role }}</span>
                    </div>
                @endforeach
            </section>
            <section class="dashboard-panel">
                <div class="panel-heading"><h2>Son yazılar</h2><a href="{{ route('admin.posts.index') }}">Tümünü gör</a></div>
                @foreach(\App\Models\Post::latest()->take(6)->get() as $post)
                    <a class="dashboard-post" href="{{ route('admin.posts.edit', $post) }}">
                        <div><b>{{ $post->title }}</b><small>{{ $post->category?->name ?? 'Kategorisiz' }}</small></div>
                        <span class="status {{ $post->status }}">{{ $post->status === 'published' ? 'Yayında' : 'Taslak' }}</span>
                    </a>
                @endforeach
            </section>
            <section class="dashboard-panel quick-actions">
                <h2>Hızlı işlemler</h2>
                <a href="{{ route('admin.posts.create') }}">Yeni içerik oluştur</a>
                <a href="{{ route('admin.posts.index') }}">Yazıları yönet</a>
                <a href="{{ route('home') }}">Kullanıcı tarafını aç</a>
            </section>
        </div>
    </div>
</section>
@endsection
