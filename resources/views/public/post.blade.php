@extends('layouts.app')
@section('title', $post->title)
@section('content')
<article class="article">
    @if($post->cover_image)<img class="article-cover" src="{{ asset(ltrim($post->cover_image, '/')) }}" alt="{{ $post->title }}">@endif
    <p class="eyebrow">{{ $post->category?->name }} · {{ $post->published_at?->translatedFormat('d F Y') }}</p>
    <h1>{{ $post->title }}</h1>
    <p class="dek">{{ $post->excerpt }}</p>
    <div class="article-meta"><span>{{ $post->author->name }}</span><span>{{ ceil(str_word_count(strip_tags($post->content))/200) }} dk okuma</span><span>{{ $post->views }} görüntülenme</span></div>
    <div class="article-body">{!! nl2br(e($post->content)) !!}</div>
</article>
<section class="comments">
    <h2>Tartışma</h2>
    @foreach($post->comments as $comment)<div class="comment"><b>{{ $comment->author_name ?? $comment->user?->name }}</b><p>{{ $comment->body }}</p></div>@endforeach
    <form method="POST" action="{{ route('comments.store', $post) }}">@csrf
        @guest<input name="author_name" placeholder="Adınız">@endguest
        <textarea name="body" required placeholder="Düşüncelerinizi paylaşın"></textarea>
        <button>Yorumu gönder</button>
    </form>
    @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
</section>
@endsection
