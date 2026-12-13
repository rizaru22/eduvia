<x-admin.layout :title="$course->exists ? 'Edit Course' : 'Tambah Course'">
    <x-admin.page-header :title="$course->exists ? 'Edit course' : 'Tambah course'" description="Course adalah wadah utama materi dan session pembelajaran." />
    <section class="admin-panel admin-form-panel">
        <form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST">
            @csrf @if($course->exists) @method('PUT') @endif
            <x-ui.input name="title" label="Nama course" :value="$course->title" required />
            <x-ui.select name="teacher_id" label="Pengajar" :value="$course->teacher_id" :options="$teachers->pluck('name', 'id')->all()" required placeholder="Pilih Pengajar" />
            @if($teachers->isEmpty())<p class="admin-hint">Belum ada akun Pengajar. <a href="{{ route('admin.users.create') }}">Buat akun Pengajar</a> terlebih dahulu.</p>@endif
            <x-ui.input name="summary" label="Ringkasan" :value="$course->summary" help="Maksimal 280 karakter." />
            <x-ui.textarea name="description" label="Deskripsi" :value="$course->description" rows="6" />
            <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ route('admin.courses.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan course</button></div>
        </form>
    </section>
</x-admin.layout>