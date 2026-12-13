<x-admin.layout title="Dashboard">
    <x-admin.page-header title="Ringkasan platform" description="Pantau akun, course, session, dan pendaftaran EDUVIA." />

    <section class="admin-stats-grid" aria-label="Ringkasan statistik">
        @foreach($stats as $stat)
            <x-admin.stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :tone="$stat['tone']" />
        @endforeach
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel">
            <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                <h2 class="admin-panel-title mb-0">Course terbaru</h2>
                <a class="small text-decoration-none" href="{{ route('admin.courses.index') }}">Kelola course →</a>
            </div>
            <div class="admin-table-wrap">
                <table class="table admin-table">
                    <thead><tr><th>Course</th><th>Pengajar</th><th>Session</th><th></th></tr></thead>
                    <tbody>
                    @forelse($recentCourses as $course)
                        <tr><td><strong>{{ $course->title }}</strong></td><td>{{ $course->teacher->name }}</td><td>{{ $course->sessions_count }}</td><td><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.courses.edit', $course) }}">Buka</a></td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada course. <a href="{{ route('admin.courses.create') }}">Buat course pertama</a>.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-panel">
            <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                <h2 class="admin-panel-title mb-0">Session mendatang</h2>
                <a class="small text-decoration-none" href="{{ route('admin.sessions.index') }}">Semua session →</a>
            </div>
            @forelse($upcomingSessions as $session)
                <x-admin.upcoming-row :title="$session->title" :subtitle="$session->course->title" :meta="$session->scheduled_at->format('d M Y · H:i').' WIB'" />
            @empty
                <div class="admin-empty-state"><strong>Belum ada session terjadwal.</strong>Buat session pada course untuk melihat jadwalnya di sini.</div>
            @endforelse
        </section>
    </div>
</x-admin.layout>