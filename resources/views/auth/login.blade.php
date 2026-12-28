@extends('layouts.app')
@section('content')
<section class="auth-card"><h1>Tekrar hoş geldiniz</h1>
<form method="POST" action="{{ route('login') }}">@csrf
<label>E-posta<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Parola<input type="password" name="password" required></label>
<label class="check"><input type="checkbox" name="remember"> Oturumu hatırla</label>
@foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
<button>Giriş yap</button></form><p>Hesabınız yok mu? <a href="{{ route('register') }}">Kayıt olun</a></p></section>
@endsection
