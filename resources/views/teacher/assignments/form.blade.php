<x-teacher.layout :title="$assignment->exists ? 'Edit tugas' : 'Buat tugas'">
    <x-admin.page-header :title="$assignment->exists ? 'Edit tugas' : 'Buat tugas'" description="Tugas dan tautan pengumpulan Peserta terhubung ke enrollment pada setiap session." />
    <section class="admin-panel admin-form-panel"><form method="POST" action="{{ $assignment->exists ? route('teacher.assignments.update', $assignment) : route('teacher.assignments.store') }}">@csrf @if($assignment->exists) @method('PUT') @endif
        <x-ui.select name="course_id" label="Course" :value="$assignment->course_id" :options="$courses->pluck('title', 'id')->all()" required placeholder="Pilih course" />
        <x-ui.input name="title" label="Nama tugas" :value="$assignment->title" required />
        <x-ui.textarea name="instructions" label="Instruksi tugas" :value="$assignment->instructions" rows="6" />
        <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ $assignment->course_id ? route('teacher.courses.outline', $assignment->course_id) : route('teacher.assignments.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan tugas</button></div>
    </form></section>
</x-teacher.layout>
