<x-admin.layout :title="$session->exists ? 'Edit Session' : 'Tambah Session'">
    <x-admin.page-header :title="$session->exists ? 'Edit session' : 'Tambah session'" description="Setiap session memiliki jadwal sendiri. Kode pendaftaran 5 digit dibuat otomatis dan ditampilkan setelah session disimpan. Kapasitas tidak dibatasi." />
    <section class="admin-panel admin-form-panel">
        <form action="{{ $session->exists ? route('admin.sessions.update', $session) : route('admin.sessions.store') }}" method="POST">
            @csrf @if($session->exists) @method('PUT') @endif
            <x-ui.select name="course_id" label="Course" :value="$session->course_id" :options="$courses->pluck('title', 'id')->all()" required placeholder="Pilih course" />
            @if($courses->isEmpty())<p class="admin-hint">Buat course terlebih dahulu sebelum menambahkan session.</p>@endif
            <x-ui.input name="title" label="Nama session" :value="$session->title" required />
            <x-ui.input name="scheduled_at" label="Jadwal session" type="datetime-local" :value="old('scheduled_at', $session->scheduled_at?->format('Y-m-d\TH:i'))" required />
            <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ route('admin.sessions.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan session</button></div>
        </form>
    </section>
</x-admin.layout>