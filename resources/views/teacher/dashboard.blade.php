<x-teacher.layout title="Beranda Pengajar">
    <div class="mb-4"><p class="admin-login-kicker mb-2">RUANG PENGAJAR</p><h1 class="h3 fw-bold mb-1">Selamat datang, {{ auth()->user()->name }}</h1><p class="text-secondary mb-0">Kelola course, jadwal, materi, dan lihat peserta terdaftar.</p></div>
    <div class="d-flex flex-wrap gap-2 mb-4"><a class="btn admin-button-primary" href="{{ route('teacher.courses.create') }}">Buat course</a><a class="btn btn-outline-secondary" href="{{ route('teacher.sessions.create') }}">Buat session</a><a class="btn btn-outline-secondary" href="{{ route('teacher.materials.create') }}">Tambah materi</a></div>
    <section class="admin-panel"><h2 class="admin-panel-title">Course saya <span class="badge text-bg-light ms-1">{{ $courses->count() }}</span></h2>
        @if($courses->isEmpty())<p class="text-secondary mb-0">Belum ada course yang ditetapkan atau dibuat untuk akun Anda.</p>
        @else<div class="row g-3">@foreach($courses as $course)<div class="col-12 col-md-6 col-xl-4"><article class="h-100 border rounded-3 overflow-hidden">
            @if($course->cover_url)<img src="{{ $course->cover_url }}" alt="Cover {{ $course->title }}" loading="lazy" style="display:block;width:100%;aspect-ratio:16/9;object-fit:cover">@else<div class="d-flex align-items-center justify-content-center text-white p-3" style="aspect-ratio:16/9;background:linear-gradient(135deg,#172554,#2563eb 58%,#38bdf8)"><span class="fw-bold text-center">{{ $course->title }}</span></div>@endif
            <div class="p-3"><h3 class="h5 mb-2">{{ $course->title }}</h3><p class="text-secondary small mb-3">{{ $course->summary ?: 'Belum ada ringkasan course.' }}</p><div class="d-flex gap-3 small text-secondary"><span>{{ $course->sessions_count }} session</span><span>{{ $course->materials_count }} materi</span></div><a class="btn btn-sm btn-outline-secondary mt-3" href="{{ route('teacher.courses.edit', $course) }}">Kelola course</a></div>
        </article></div>@endforeach</div>@endif
    </section>
</x-teacher.layout>
