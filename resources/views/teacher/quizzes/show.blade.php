<x-teacher.layout :title="$quiz->title">
    <x-admin.page-header :title="$quiz->title" :description="$quiz->course->title.' · '.$quiz->questions_count.' pertanyaan'">
        <a class="btn btn-outline-secondary" href="{{ route('teacher.quizzes.edit', $quiz) }}">Edit detail</a>
        <a class="btn btn-outline-secondary" href="{{ route('teacher.quizzes.index') }}">Kembali</a>
    </x-admin.page-header>
    @if($quiz->attempts_count)<div class="alert alert-info">Pertanyaan dikunci karena sudah ada percobaan Peserta. Hasil lama tetap terjaga.</div>@endif
    @foreach($quiz->questions as $question)
        <section class="admin-panel mb-3"><div class="d-flex justify-content-between"><h2 class="h6">{{ $loop->iteration }}. {{ $question->prompt }}</h2>@if(!$quiz->attempts_count)<form method="POST" action="{{ route('teacher.quizzes.questions.destroy', [$quiz, $question]) }}" class="js-confirm-delete" data-confirm-message="Hapus pertanyaan ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>@endif</div>
            <ol type="A" class="mb-3">@foreach($question->options as $option)<li>{{ $option->label }} @if($option->is_correct)<span class="badge text-bg-success">Kunci jawaban</span>@endif</li>@endforeach</ol>
            @if(!$quiz->attempts_count)<details><summary class="small">Edit pertanyaan</summary><form class="mt-3" method="POST" action="{{ route('teacher.quizzes.questions.update', [$quiz, $question]) }}">@csrf @method('PUT')<x-ui.textarea name="prompt" label="Pertanyaan" :value="$question->prompt" rows="3" required />
                <div class="row g-2">@for($i=0;$i<6;$i++)@php($option=$question->options->get($i))<div class="col-12 col-md-6"><label class="form-label small">Pilihan {{ chr(65+$i) }}</label><div class="input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="correct_index" value="{{ $i }}" @checked($option?->is_correct) aria-label="Jadikan pilihan {{ chr(65+$i) }} sebagai kunci"></span><input class="form-control" name="options[{{ $i }}]" value="{{ $option?->label }}" maxlength="500"></div></div>@endfor</div>
                <button class="btn btn-sm admin-button-primary mt-3" type="submit">Simpan pertanyaan</button></form></details>@endif
        </section>
    @endforeach
    @if(!$quiz->attempts_count)<section class="admin-panel"><h2 class="admin-panel-title">Tambah pertanyaan</h2><form method="POST" action="{{ route('teacher.quizzes.questions.store', $quiz) }}">@csrf<x-ui.textarea name="prompt" label="Pertanyaan" rows="3" required />
        <p class="small text-secondary">Isi minimal dua pilihan dan tandai satu kunci jawaban.</p><div class="row g-2">@for($i=0;$i<6;$i++)<div class="col-12 col-md-6"><label class="form-label small">Pilihan {{ chr(65+$i) }}</label><div class="input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="correct_index" value="{{ $i }}" @checked($i===0) aria-label="Jadikan pilihan {{ chr(65+$i) }} sebagai kunci"></span><input class="form-control" name="options[{{ $i }}]" maxlength="500" @if($i<2) required @endif></div></div>@endfor</div><button class="btn admin-button-primary mt-3" type="submit">Tambah pertanyaan</button></form></section>@endif
</x-teacher.layout>
