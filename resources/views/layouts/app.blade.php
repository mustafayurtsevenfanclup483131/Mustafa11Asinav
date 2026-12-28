<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kod Günlüğü')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Kod Günlüğü logosu"><span>Kod Günlüğü</span></a>
    <nav>
        <a href="{{ route('home') }}">Keşfet</a>
        <a href="{{ route('rss') }}">RSS</a>
        <button id="notify-button" class="text-button" type="button">Bildirimler</button>
        @auth
            @if(auth()->user()->isEditor()) <a href="{{ route('admin.dashboard') }}">Yönetim</a> @endif
            <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button class="text-button">Çıkış</button></form>
        @else
            <a href="{{ route('login') }}">Giriş</a>
        @endauth
    </nav>
</header>
<main>@yield('content')</main>
<footer><span>© {{ date('Y') }} Kod Günlüğü</span><span>Teknoloji, merak ve iyi sorular.</span></footer>
<script>
document.getElementById('notify-button')?.addEventListener('click', async () => {
    if (!('Notification' in window)) return alert('Bu tarayıcı bildirimleri desteklemiyor.');
    const permission = await Notification.requestPermission();
    if (permission === 'granted') new Notification('Kod Günlüğü', {body: 'Yeni yazılardan haberdar olmak için bildirimler açık.'});
});
</script>
</body>
</html>
