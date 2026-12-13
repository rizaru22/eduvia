<x-teacher.layout title="Session">
    <x-admin.page-header title="Session" description="Atur jadwal sesi untuk course yang Anda ampu."><a class="btn admin-button-primary" href="{{ route('teacher.sessions.create') }}">Buat session</a></x-admin.page-header>
    <section class="admin-panel"><div class="admin-table-wrap"><table class="table admin-table js-data-table"><thead><tr><th>Session</th><th>Course</th><th>Jadwal</th><th>Peserta</th><th>Aksi</th></tr></thead><tbody>
    @foreach($sessions as $session)<tr><td><strong>{{ $session->title }}</strong></td><td>{{ $session->course->title }}</td><td>{{ $session->scheduled_at->format('d M Y H:i') }}</td><td>{{ $session->enrollments_count }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('teacher.sessions.edit', $session) }}">Edit</a><form class="d-inline js-confirm-delete" method="POST" action="{{ route('teacher.sessions.destroy', $session) }}" data-confirm-message="Hapus session {{ $session->title }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td></tr>@endforeach
    </tbody></table></div></section>
</x-teacher.layout>
