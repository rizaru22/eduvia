<x-admin.layout :title="$course->exists ? 'Edit Course' : 'Tambah Course'">
    <x-admin.page-header :title="$course->exists ? 'Edit course' : 'Tambah course'" description="Course adalah wadah utama materi dan session pembelajaran." />
    <section class="admin-panel admin-form-panel"><form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf @if($course->exists) @method('PUT') @endif
        <x-ui.input name="title" label="Nama course" :value="$course->title" required />
        <x-ui.select name="teacher_id" label="Pengajar" :value="$course->teacher_id" :options="$teachers->pluck('name', 'id')->all()" required placeholder="Pilih Pengajar" />
        @if($teachers->isEmpty())<p class="admin-hint">Belum ada akun Pengajar. <a href="{{ route('admin.users.create') }}">Buat akun Pengajar</a> terlebih dahulu.</p>@endif
        <x-ui.input name="summary" label="Ringkasan" :value="$course->summary" help="Maksimal 280 karakter." />
        <x-ui.textarea name="description" label="Deskripsi" :value="$course->description" rows="6" />
        <div class="mb-3"><label class="form-label" for="cover_image">Cover course</label>
            @if($course->cover_url)<img src="{{ $course->cover_url }}" alt="Cover {{ $course->title }}" class="d-block rounded-3 mb-3" style="width:100%;max-width:420px;aspect-ratio:16/9;object-fit:cover"><label class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="remove_cover"><span class="form-check-label">Hapus cover saat disimpan</span></label>@endif
            <input class="form-control" type="file" name="cover_image" id="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG, atau WebP. Maksimal 3 MB. Disarankan rasio 16:9 (1200 × 675 piksel).</div>
            @error('cover_image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ route('admin.courses.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan course</button></div>
    </form></section>
</x-admin.layout>
