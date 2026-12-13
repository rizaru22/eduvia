<x-teacher.layout :title="$quiz->exists ? 'Edit kuis' : 'Buat kuis'">
    <x-admin.page-header :title="$quiz->exists ? 'Edit kuis' : 'Buat kuis'" description="Pertanyaan dan pilihan jawaban akan disimpan sebagai bagian dari course." />
    <section class="admin-panel admin-form-panel"><form method="POST" action="{{ $quiz->exists ? route('teacher.quizzes.update', $quiz) : route('teacher.quizzes.store') }}">@csrf @if($quiz->exists) @method('PUT') @endif
        <x-ui.select name="course_id" label="Course" :value="$quiz->course_id" :options="$courses->pluck('title', 'id')->all()" required placeholder="Pilih course" />
        <x-ui.input name="title" label="Nama kuis" :value="$quiz->title" required />
        <x-ui.textarea name="instructions" label="Petunjuk kuis" :value="$quiz->instructions" rows="5" />
        <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ $quiz->course_id ? route('teacher.courses.outline', $quiz->course_id) : route('teacher.quizzes.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan kuis</button></div>
    </form></section>
</x-teacher.layout>
