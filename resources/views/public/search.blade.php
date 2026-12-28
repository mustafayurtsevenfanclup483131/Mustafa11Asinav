@extends('layouts.app')
@section('content')
<section class="search-page"><h1>Arama</h1><form><input name="q" value="{{ $q }}" placeholder="Ara..."><button>Ara</button></form>
@foreach($posts as $post)<article><h2><a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a></h2><p>{{ $post->excerpt }}</p></article>@endforeach
</section>
@endsection
