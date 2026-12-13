<x-teacher.layout :title="'Daftar isi · '.$course->title">
    <x-admin.page-header :title="$course->title" description="Satukan dan atur urutan materi, kuis, serta tugas yang akan diikuti Peserta.">
        <a class="btn btn-outline-secondary" href="{{ route('teacher.courses.index') }}">Kembali ke course</a>
    </x-admin.page-header>

    <section class="admin-panel mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="admin-panel-title mb-1">Tambah aktivitas</h2>
                <p class="small text-secondary mb-0">Aktivitas baru otomatis ditambahkan ke bagian akhir. Anda dapat mengubah urutannya di bawah.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="{{ route('teacher.materials.create', ['course_id' => $course->id]) }}">Tambah materi</a>
                <a class="btn btn-outline-secondary" href="{{ route('teacher.quizzes.create', ['course_id' => $course->id]) }}">Tambah kuis</a>
                <a class="btn admin-button-primary" href="{{ route('teacher.assignments.create', ['course_id' => $course->id]) }}">Tambah tugas</a>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('teacher.courses.outline.reorder', $course) }}" data-course-outline>
        @csrf
        <section class="admin-panel">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="admin-panel-title mb-1">Urutan pembelajaran</h2>
                    <p class="small text-secondary mb-0">Gunakan tombol panah untuk memindahkan item, lalu simpan urutan.</p>
                </div>
                <button class="btn admin-button-primary" type="submit" @disabled($contents->isEmpty())>Simpan urutan</button>
            </div>

            <ol class="course-outline-list list-unstyled mb-0" data-course-outline-list>
                @forelse($contents as $content)
                    @php
                        $item = $content->item();
                        $label = ['material' => 'Materi', 'quiz' => 'Kuis', 'assignment' => 'Tugas'][$content->item_type] ?? 'Aktivitas';
                        $editUrl = match ($content->item_type) {
                            'material' => $item ? route('teacher.materials.edit', $item) : '#',
                            'quiz' => $item ? route('teacher.quizzes.show', $item) : '#',
                            'assignment' => $item ? route('teacher.assignments.edit', $item) : '#',
                            default => '#',
                        };
                    @endphp
                    @if($item)
                        <li class="course-outline-item" data-course-outline-item>
                            <input type="hidden" name="items[]" value="{{ $content->item_type }}:{{ $content->item_id }}">
                            <span class="course-outline-number" data-course-outline-number>{{ $loop->iteration }}</span>
                            <div class="course-outline-copy">
                                <span class="course-outline-type">{{ $label }}</span>
                                <strong>{{ $item->title }}</strong>
                                @if($content->item_type === 'material')<small>{{ ['video' => 'Video', 'text' => 'Penjelasan rich text', 'mixed' => 'Video dan penjelasan'][$item->content_type] ?? 'Materi' }}</small>@endif
                                @if($content->item_type === 'quiz')<small>{{ $item->questions()->count() }} pertanyaan pilihan ganda</small>@endif
                            </div>
                            <div class="course-outline-actions">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ $editUrl }}">{{ $content->item_type === 'quiz' ? 'Kelola' : 'Edit' }}</a>
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-course-outline-up aria-label="Pindahkan {{ $item->title }} ke atas">↑</button>
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-course-outline-down aria-label="Pindahkan {{ $item->title }} ke bawah">↓</button>
                            </div>
                        </li>
                    @endif
                @empty
                    <li class="admin-empty-state"><strong>Course belum memiliki isi.</strong>Tambahkan materi, kuis, atau tugas untuk mulai menyusun pembelajaran.</li>
                @endforelse
            </ol>
        </section>
    </form>
</x-teacher.layout>
