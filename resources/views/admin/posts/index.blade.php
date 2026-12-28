@extends('layouts.app')
@section('content')
<section class="admin"><div class="admin-head"><h1>Yazılar</h1><a class="primary" href="{{ route('admin.posts.create') }}">Yeni yazı</a></div>
@if(session('success'))<p class="success">{{ session('success') }}</p>@endif
<table><thead><tr><th>Başlık</th><th>Durum</th><th>İşlem</th></tr></thead><tbody>
@foreach($posts as $post)<tr><td>{{ $post->title }}</td><td>{{ $post->status }}</td><td><a href="{{ route('admin.posts.edit', $post) }}">Düzenle</a><form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline">@csrf @method('DELETE')<button class="text-button">Sil</button></form></td></tr>@endforeach
</tbody></table>{{ $posts->links() }}</section>
@endsection
