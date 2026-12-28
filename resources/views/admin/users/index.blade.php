@extends('layouts.app')

@section('title', 'Kullanıcılar — Yönetim Paneli')

@section('content')
<section class="dashboard-shell">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand"><img src="{{ asset('images/logo.png') }}" alt=""><span>Yönetim</span></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Genel bakış</a>
            <a href="{{ route('admin.posts.index') }}">Yazılar</a>
            <a class="active" href="{{ route('admin.users.index') }}">Kullanıcılar</a>
            <a href="{{ route('home') }}">Siteyi görüntüle</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="admin-logout">Çıkış yap</button></form>
    </aside>

    <div class="dashboard-main">
        <header class="dashboard-header"><div><p>Kullanıcı yönetimi</p><h1>Kullanıcılar</h1></div></header>
        @if(session('success'))<p class="success">{{ session('success') }}</p>@endif

        <div class="users-layout">
            <section class="dashboard-panel">
                <div class="panel-heading"><h2>Kayıtlı kullanıcılar</h2><span>{{ $users->total() }} kişi</span></div>
                @foreach($users as $user)
                    <div class="dashboard-user">
                        <div><b>{{ $user->name }}</b><small>{{ $user->email }}</small></div>
                        <span class="role {{ $user->role }}">{{ $user->role }}</span>
                        @if(auth()->id() !== $user->id)
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                @csrf @method('DELETE')
                                <button class="delete-user" type="submit">Sil</button>
                            </form>
                        @endif
                    </div>
                @endforeach
                {{ $users->links() }}
            </section>

            <section class="dashboard-panel">
                <h2>Yeni kullanıcı</h2>
                <form class="admin-user-form" method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <label>Ad Soyad<input name="name" value="{{ old('name') }}" required></label>
                    <label>E-posta<input type="email" name="email" value="{{ old('email') }}" required></label>
                    <label>Parola<input type="password" name="password" required></label>
                    <label>Rol<select name="role"><option value="user">Kullanıcı</option><option value="editor">Editör</option><option value="admin">Yönetici</option></select></label>
                    @foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
                    <button class="primary" type="submit">Kullanıcı ekle</button>
                </form>
            </section>
        </div>
    </div>
</section>
@endsection
