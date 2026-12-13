<x-admin.layout title="Session">
    <x-admin.page-header title="Session" description="Atur jadwal tiap pelaksanaan course. Kapasitas peserta tidak dibatasi.">
        <a class="btn admin-button-primary" href="{{ route('admin.sessions.create') }}"><x-ui.icon name="plus" class="admin-inline-icon" /> Tambah session</a>
    </x-admin.page-header>
    <x-session.code-notice />
    <section class="admin-panel"><div class="admin-table-wrap">
        <table class="table admin-table js-data-table"><thead><tr><th>Session</th><th>Course</th><th>Pengajar</th><th>Jadwal</th><th>Peserta</th><th>Kode pendaftaran</th><th>Aksi</th></tr></thead><tbody>
        @foreach($sessions as $session)
            <tr><td><strong>{{ $session->title }}</strong></td><td>{{ $session->course->title }}</td><td>{{ $session->course->teacher->name }}</td><td>{{ $session->scheduled_at->format('d M Y · H:i') }} WIB</td><td>{{ $session->enrollments_count }}</td><td>@if(filled($session->verification_code_hash))<span class="badge text-bg-success">Kode aktif</span>@else<span class="badge text-bg-warning">Belum diterbitkan</span>@endif<form class="mt-2 js-confirm-delete" method="POST" action="{{ route('admin.sessions.verification-code', $session) }}" data-confirm-message="Terbitkan kode baru untuk {{ $session->title }}? Kode lama akan tidak berlaku.">@csrf<button class="btn btn-sm btn-outline-primary" type="submit">{{ filled($session->verification_code_hash) ? 'Terbitkan ulang' : 'Terbitkan kode' }}</button></form></td>
                <td class="text-nowrap"><a class="btn btn-icon" title="Edit" aria-label="Edit {{ $session->title }}" href="{{ route('admin.sessions.edit', $session) }}"><x-ui.icon name="edit" /></a><form action="{{ route('admin.sessions.destroy', $session) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-message="Hapus session {{ $session->title }}? Session dengan pendaftaran tidak dapat dihapus.">@csrf @method('DELETE')<button class="btn btn-icon" type="submit" title="Hapus" aria-label="Hapus {{ $session->title }}"><x-ui.icon name="trash" /></button></form></td>
            </tr>
        @endforeach
        </tbody></table>
    </div></section>
</x-admin.layout>