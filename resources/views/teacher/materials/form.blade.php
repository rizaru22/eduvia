<x-teacher.layout :title="$material->exists ? 'Edit materi' : 'Tambah materi'">
    <x-admin.page-header :title="$material->exists ? 'Edit materi' : 'Tambah materi'" description="Materi dapat berupa video, penjelasan rich text, atau gabungan keduanya." />
    <section class="admin-panel admin-form-panel"><form method="POST" enctype="multipart/form-data" action="{{ $material->exists ? route('teacher.materials.update', $material) : route('teacher.materials.store') }}">@csrf @if($material->exists) @method('PUT') @endif
        <x-ui.select name="course_id" label="Course" :value="$material->course_id" :options="$courses->pluck('title', 'id')->all()" required placeholder="Pilih course" />
        @if($courses->isEmpty())<p class="admin-hint">Buat course terlebih dahulu sebelum menambah materi.</p>@endif
        <x-ui.input name="title" label="Judul materi" :value="$material->title" required />
        <x-ui.select name="content_type" label="Bentuk materi" :value="$material->content_type ?: 'video'" :options="['video' => 'Video', 'text' => 'Penjelasan rich text', 'mixed' => 'Video dan penjelasan rich text']" required data-material-type-select />
        <div data-material-video-fields @if($material->content_type === 'text') hidden @endif>
            <x-ui.select name="provider" label="Jenis video" :value="$material->provider" :options="['youtube' => 'Video YouTube', 'h5p' => 'Konten interaktif H5P']" :required="in_array($material->content_type ?: 'video', ['video', 'mixed'], true)" data-material-provider />
            <x-ui.input name="embed_url" label="URL video / embed" type="url" :value="$material->embed_url" :required="in_array($material->content_type ?: 'video', ['video', 'mixed'], true)" data-material-embed help="YouTube menerima URL video/watch atau embed. Untuk H5P, gunakan URL embed HTTPS dari host yang diizinkan." />
        </div>
        <div data-material-rich-fields @if(!in_array($material->content_type, ['text', 'mixed'], true)) hidden @endif>
            <x-ui.rich-text-editor name="content" label="Penjelasan" :value="$material->content" help="Gunakan toolbar untuk format teks, tautan, gambar, atau embed media. Gambar maksimal 10 file JPEG/PNG/WEBP, masing-masing 5 MB." />
        </div>
        <div class="admin-form-footer"><a class="btn btn-outline-secondary" href="{{ $material->course_id ? route('teacher.courses.outline', $material->course_id) : route('teacher.materials.index') }}">Batal</a><button class="btn admin-button-primary" type="submit">Simpan materi</button></div>
    </form></section>
</x-teacher.layout>
