@extends('layouts.app')

@section('title', 'Masuk Admin | EDUVIA')

@section('content')
<main class="admin-login-page">
    <div class="container py-5">
        <a class="edu-brand text-decoration-none" href="{{ route('home') }}">
            <span class="edu-brand-mark" aria-hidden="true">E</span>
            <span class="edu-brand-copy"><span class="edu-brand-name">EDUVIA</span><span class="edu-brand-caption">Admin workspace</span></span>
        </a>
        <div class="admin-login-card mx-auto mt-5">
            <p class="admin-login-kicker">AREA ADMINISTRATOR</p>
            <h1 class="h3 fw-bold mb-2">Masuk ke EDUVIA</h1>
            <p class="text-secondary mb-4">Gunakan akun Admin EDUVIA untuk melanjutkan.</p>
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('admin.login.store') }}" method="POST">
                @csrf
                <x-ui.input name="email" label="Email" type="email" :value="old('email')" required autocomplete="username" autofocus />
                <x-ui.input name="password" label="Kata sandi" type="password" required autocomplete="current-password" />
                <div class="form-check my-3">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label>
                </div>
                <button class="btn edu-button-primary w-100 py-2" type="submit">Masuk ke dashboard</button>
            </form>
            <x-auth.google-button role="admin" />
            <p class="small text-secondary mt-4 mb-0">Akun admin dibuat melalui perintah pengelolaan lokal.</p>
            <p class="small mt-3 mb-0"><a href="{{ route('teacher.login') }}">Masuk sebagai Pengajar</a></p>
        </div>
    </div>
</main>
@endsection
