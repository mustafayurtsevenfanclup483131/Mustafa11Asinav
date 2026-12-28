@extends('layouts.app')
@section('title', 'Kod Günlüğü — Teknoloji Notları')
@section('content')
<section class="hero">
    <p class="eyebrow">Bağımsız teknoloji dergisi</p>
    <h1>Geleceği anlamak için<br><em>bugünü incele.</em></h1>
    <div class="search-wrap">
        <input id="live-search" type="search" placeholder="Bir konu ara..." autocomplete="off">
        <div id="search-results" class="search-results"></div>
    </div>
</section>
<section class="news-ticker" aria-label="Güncel teknoloji gelişmeleri">
    <strong>GÜNDEM</strong>
    <div>
        @foreach($posts->take(5) as $post)
            <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
        @endforeach
    </div>
</section>
<section class="content-grid">
    <div class="feed">
        <div class="section-heading"><h2>Son yazılar</h2><span>{{ $posts->total() }} içerik</span></div>
        @foreach($posts as $post)
            <article class="post-card">
                @if($post->cover_image)
                    <a class="post-cover" href="{{ route('post.show', $post->slug) }}"><img src="{{ asset(ltrim($post->cover_image, '/')) }}" alt="{{ $post->title }}"></a>
                @endif
                <div>
                    <p class="meta">{{ $post->category?->name }} · {{ $post->published_at?->translatedFormat('d M Y') }}</p>
                    <h3><a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a></h3>
                    <p>{{ $post->excerpt }}</p>
                    <a class="read-link" href="{{ route('post.show', $post->slug) }}">Okumaya devam et →</a>
                </div>
            </article>
        @endforeach
        <div class="pagination-wrap">{{ $posts->onEachSide(1)->links() }}</div>
    </div>
    <aside>
        <h3>Kategoriler</h3>
        @foreach($categories as $category)<a class="side-link" href="#"><span>{{ $category->name }}</span><b>{{ $category->posts_count }}</b></a>@endforeach
        <h3>Etiketler</h3>
        <div class="tag-cloud">@foreach($tags as $tag)<span>#{{ $tag->name }}</span>@endforeach</div>
    </aside>
</section>
<script>
const input=document.getElementById('live-search'), out=document.getElementById('search-results');
let timer;
input?.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(async()=>{if(!input.value.trim()){out.innerHTML='';return} const r=await fetch('/arama?ajax=1&q='+encodeURIComponent(input.value)); const data=await r.json(); out.innerHTML=data.map(x=>'<a href="'+x.url+'">'+x.title+'</a>').join('')||'<small>Sonuç bulunamadı</small>'},200)});
</script>
@endsection
