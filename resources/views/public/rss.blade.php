<?xml version="1.0" encoding="UTF-8" ?>
<rss version="2.0"><channel>
<title>Kod Günlüğü</title><link>{{ url('/') }}</link><description>Bağımsız teknoloji yazıları</description>
@foreach($posts as $post)<item><title>{{ $post->title }}</title><link>{{ route('post.show', $post->slug) }}</link><description>{{ $post->excerpt }}</description><pubDate>{{ $post->published_at?->toRfc2822String() }}</pubDate></item>@endforeach
</channel></rss>
