@extends('fe.home-figma')
@section('title', 'Masuk — Pusdipres')
@section('page-class', 'pf-login-page')
@section('custom-css'){!! RecaptchaV3::initJs() !!}@endsection
@section('content')<section class="pf-login-wrap"><div class="pf-login-card"><a class="pf-muted" href="{{ route('homepage') }}">Tutup ×</a><h1>Selamat datang kembali</h1><p>Masuk untuk mengelola layanan dan pengajuan Anda.</p>
@if (session('error'))<p class="pf-alert" role="alert">{{ session('error') }}</p>@endif
@if ($errors->any())<div class="pf-alert" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form data-public-auth="login" action="{{ route('login.post') }}" method="post" class="pf-form">@csrf @honeypot
<div data-auth-error role="alert" tabindex="-1" style="color:#a51c30" hidden></div>

<label for="pf-email">Email</label><input id="pf-email" type="email" name="email" placeholder="nama@instansi.go.id" value="{{ old('email') }}" autocomplete="username" required>
<label for="pf-password">Kata sandi</label><input id="pf-password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
{!! RecaptchaV3::field('register') !!}<button class="ph-button" type="submit">Masuk</button></form>
<small>Gunakan akun layanan ANRI Anda.</small><a href="{{ route('register') }}">Belum punya akun? Daftar</a></div></section>@endsection