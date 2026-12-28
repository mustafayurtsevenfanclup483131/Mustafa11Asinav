@extends('layouts.app')
@section('content')
<section class="admin"><h1>{{ $post ? 'Yazıyı düzenle' : 'Yeni yazı' }}</h1>
<form class="post-form" method="POST" action="{{ $post ? route('admin.posts.update', $post) : route('admin.posts.store') }}">@csrf @if($post)@method('PUT')@endif
<label>Başlık<input name="title" value="{{ old('title', $post?->title) }}" required></label>
<label>Özet<textarea name="excerpt">{{ old('excerpt', $post?->excerpt) }}</textarea></label>
<label>İçerik<textarea class="content" name="content" required>{{ old('content', $post?->content) }}</textarea></label>
<label>Kategori<select name="category_id"><option value="">Seçin</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $post?->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
<label>Durum<select name="status"><option value="draft">Taslak</option><option value="published" @selected(old('status', $post?->status)==='published')>Yayınla</option></select></label>
<fieldset><legend>Etiketler</legend>@foreach($tags as $tag)<label class="check"><input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked($post?->tags->contains($tag->id))>{{ $tag->name }}</label>@endforeach</fieldset>
@foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach<button>Kaydet</button></form></section>
@endsection
