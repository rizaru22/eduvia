<x-admin.layout title="Pengguna">
    <x-admin.page-header title="Pengguna" description="Kelola akun Admin, Pengajar, dan Peserta."><a class="btn admin-button-primary" href="{{ route('admin.users.create') }}"><x-ui.icon name="plus" class="admin-inline-icon" /> Tambah pengguna</a></x-admin.page-header>
    <section class="admin-panel"><div class="admin-table-wrap"><table class="table admin-table js-data-table"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Course</th><th>Pendaftaran</th><th>Aksi</th></tr></thead><tbody>
    @foreach($users as $user)<tr><td><strong>{{ $user->name }}</strong></td><td>{{ $user->email }}</td><td><span class="badge rounded-pill text-bg-light">{{ ['admin' => 'Admin', 'teacher' => 'Pengajar', 'participant' => 'Peserta'][$user->role] ?? $user->role }}</span></td><td>{{ $user->courses_taught_count }}</td><td>{{ $user->enrollments_count }}</td><td class="text-nowrap">
        <a class="btn btn-icon" title="Edit" aria-label="Edit {{ $user->name }}" href="{{ route('admin.users.edit', $user) }}"><x-ui.icon name="edit" /></a>
        @if($user->role === 'teacher')<form action="{{ route('admin.users.invitation', $user) }}" method="POST" class="d-inline">@csrf<button class="btn btn-icon" type="submit" title="Kirim ulang undangan" aria-label="Kirim ulang undangan ke {{ $user->name }}"><x-ui.icon name="mail" /></button></form>@endif
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-message="Hapus akun {{ $user->name }}?">@csrf @method('DELETE')<button class="btn btn-icon" type="submit" title="Hapus" aria-label="Hapus {{ $user->name }}"><x-ui.icon name="trash" /></button></form>
    </td></tr>@endforeach
    </tbody></table></div></section>
</x-admin.layout>
