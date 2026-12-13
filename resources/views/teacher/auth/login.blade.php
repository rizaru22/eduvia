@extends('layouts.app')
@section('title', 'Masuk Pengajar | EDUVIA')
@section('content')
<main class="admin-login-page">
    <div class="container py-5">
        <a class="edu-brand text-decoration-none" href="{{ route('home') }}">
            <span class="edu-brand-mark" aria-hidden="true">E</span>
            <span class="edu-brand-copy"><span class="edu-brand-name">EDUVIA</span><span class="edu-brand-caption">Ruang Pengajar</span></span>
        </a>
        <div class="admin-login-card mx-auto mt-5">
            <p class="admin-login-kicker">AREA PENGAJAR</p>
            <h1 class="h3 fw-bold mb-2">Masuk ke EDUVIA</h1>
            <p class="text-secondary mb-4">Masuk menggunakan email undangan dan kata sandi yang sudah Anda tetapkan.</p>
            @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
            <form action="{{ route('teacher.login.store') }}" method="POST">
                @csrf
                <x-ui.input name="email" label="Email" type="email" :value="old('email')" required autocomplete="username" autofocus />
                <x-ui.input name="password" label="Kata sandi" type="password" required autocomplete="current-password" />
                <div class="form-check my-3"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label></div>
                <button class="btn edu-button-primary w-100 py-2" type="submit">Masuk ke ruang Pengajar</button>
            </form>
            <x-auth.google-button role="teacher" />
            <p class="small text-secondary mt-4 mb-0">Belum menerima undangan? Hubungi Admin EDUVIA.</p>
        </div>
    </div>
</main>
@endsection
