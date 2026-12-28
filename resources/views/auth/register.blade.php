@extends('layouts.app')
@section('content')
<section class="auth-card"><h1>Hesap oluştur</h1>
<form method="POST" action="{{ route('register') }}">@csrf
<label>Ad Soyad<input name="name" required></label><label>E-posta<input type="email" name="email" required></label>
<label>Parola<input type="password" name="password" required></label><label>Parola tekrar<input type="password" name="password_confirmation" required></label>
@foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach<button>Kayıt ol</button></form></section>
@endsection
