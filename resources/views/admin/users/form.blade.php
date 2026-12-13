<x-admin.layout :title="$user->exists ? 'Edit Pengguna' : 'Tambah Pengguna'">
    <x-admin.page-header :title="$user->exists ? 'Edit pengguna' : 'Tambah pengguna'" description="Atur identitas akun dan peran di EDUVIA." />
    <section class="admin-panel admin-form-panel">
        <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" data-user-exists="{{ $user->exists ? 'true' : 'false' }}">
            @csrf @if($user->exists) @method('PUT') @endif
            <x-ui.input name="name" label="Nama lengkap" :value="$user->name" required autocomplete="name" />
            <x-ui.input name="email" label="Email" type="email" :value="$user->email" required autocomplete="email" />
            <x-ui.select name="role" label="Peran" :value="$user->role" :options="['admin' => 'Admin EDUVIA', 'teacher' => 'Pengajar', 'participant' => 'Peserta']" required data-role-select />
            <div data-teacher-invite-note class="alert alert-info py-2" @if($user->exists && $user->role !== 'teacher') hidden @endif>Akun Pengajar dibuat oleh Admin. Pengajar akan menerima tautan untuk menetapkan kata sandi sendiri.</div>
            <div data-password-fields @if($user->role === 'teacher') hidden @endif>
                <x-ui.input name="password" label="{{ $user->exists ? 'Kata sandi baru (opsional)' : 'Kata sandi' }}" type="password" :required="!$user->exists && $user->role !== 'teacher'" autocomplete="new-password" help="Minimal 12 karakter. Untuk edit, kosongkan jika tidak ingin mengubah kata sandi." />
                <x-ui.input name="password_confirmation" label="Ulangi kata sandi" type="password" :required="!$user->exists && $user->role !== 'teacher'" autocomplete="new-password" />
            </div>
            @if($user->exists && $user->role === 'teacher')<p class="form-text">Untuk mengirim ulang tautan penetapan kata sandi, gunakan tombol undangan pada daftar pengguna.</p>@endif
            <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan akun</button></div>
        </form>
    </section>
</x-admin.layout>
