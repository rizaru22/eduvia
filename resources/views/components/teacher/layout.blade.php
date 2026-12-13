@props(['title' => 'Ruang Pengajar'])
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>{{ $title }} | EDUVIA</title>@vite(['resources/css/app.css', 'resources/js/app.js'])    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>
<body class="admin-body">
    <header class="bg-white border-bottom"><div class="container py-3 d-flex justify-content-between align-items-center">
        <a class="edu-brand text-decoration-none" href="{{ route('teacher.dashboard') }}"><span class="edu-brand-mark" aria-hidden="true">E</span><span class="edu-brand-copy"><span class="edu-brand-name">EDUVIA</span><span class="edu-brand-caption">Ruang Pengajar</span></span></a>
        <div class="d-flex align-items-center gap-3"><span class="small text-secondary d-none d-sm-inline">{{ auth()->user()->name }}</span><form method="POST" action="{{ route('teacher.logout') }}">@csrf<button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button></form></div>
    </div></header>
    <main class="container py-4 py-lg-5">
        <nav class="nav nav-pills flex-wrap gap-2 mb-4" aria-label="Navigasi Pengajar">
            <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">Beranda</a>
            <a class="nav-link {{ request()->routeIs('teacher.courses.*') ? 'active' : '' }}" href="{{ route('teacher.courses.index') }}">Course saya</a>
            <a class="nav-link {{ request()->routeIs('teacher.sessions.*') ? 'active' : '' }}" href="{{ route('teacher.sessions.index') }}">Session</a>
            <a class="nav-link {{ request()->routeIs('teacher.materials.*') ? 'active' : '' }}" href="{{ route('teacher.materials.index') }}">Materi</a>
            <a class="nav-link {{ request()->routeIs('teacher.quizzes.*') ? 'active' : '' }}" href="{{ route('teacher.quizzes.index') }}">Kuis</a>
            <a class="nav-link {{ request()->routeIs('teacher.quiz-results.*') ? 'active' : '' }}" href="{{ route('teacher.quiz-results.index') }}">Hasil kuis</a>
            <a class="nav-link {{ request()->routeIs('teacher.assignments.*') ? 'active' : '' }}" href="{{ route('teacher.assignments.index') }}">Tugas</a>
            <a class="nav-link {{ request()->routeIs('teacher.submissions.*') ? 'active' : '' }}" href="{{ route('teacher.submissions.index') }}">Pengumpulan</a>
            <a class="nav-link {{ request()->routeIs('teacher.enrollments.*') ? 'active' : '' }}" href="{{ route('teacher.enrollments.index') }}">Peserta</a>
        </nav>
        <x-ui.flash />{{ $slot }}
    </main>
</body>
</html>


