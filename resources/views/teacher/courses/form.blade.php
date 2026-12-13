<x-teacher.layout :title="$course->exists ? 'Edit course' : 'Buat course'">
    <x-admin.page-header :title="$course->exists ? 'Edit course' : 'Buat course'" description="Materi dan session akan dikelola di dalam course ini." />
    <section class="admin-panel admin-form-panel"><form method="POST" action="{{ $course->exists ? route('teacher.courses.update', $course) : route('teacher.courses.store') }}">@csrf @if($course->exists) @method('PUT') @endif
        <x-ui.input name="title" label="Nama course" :value="$course->title" required />
        <x-ui.input name="summary" label="Ringkasan" :value="$course->summary" help="Maksimal 280 karakter." />
        <x-ui.textarea name="description" label="Deskripsi" :value="$course->description" rows="6" />
        <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ route('teacher.courses.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan course</button></div>
    </form></section>
</x-teacher.layout>
