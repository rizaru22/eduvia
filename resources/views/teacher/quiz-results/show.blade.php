<x-teacher.layout title="Jawaban kuis">
    <x-admin.page-header :title="$attempt->quiz->title" :description="$attempt->enrollment->participant->name.' · '.$attempt->quiz->course->title.' / '.$attempt->enrollment->session->title" />

    <section class="admin-panel mb-3">
        <strong>Percobaan {{ $attempt->attempt_number }}</strong>
        <p class="mb-0 mt-1">
            @if($attempt->submitted_at)
                Skor {{ $attempt->score }}% · dikumpulkan {{ $attempt->submitted_at->format('d M Y H:i') }}
            @else
                Belum dikumpulkan
            @endif
        </p>
    </section>

    @foreach($attempt->quiz->questions as $index => $question)
        @php($answer = $attempt->answers->firstWhere('question_id', $question->id))
        <section class="admin-panel mb-3">
            <h2 class="h6">{{ $index + 1 }}. {{ $question->prompt }}</h2>
            <ul class="mb-0">
                @foreach($question->options as $option)
                    <li>
                        {{ $option->label }}
                        @if($option->is_correct)<span class="badge text-bg-success">Kunci</span>@endif
                        @if($answer?->option_id === $option->id)<span class="badge text-bg-primary">Jawaban Peserta</span>@endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach

    <p class="small"><a href="{{ route('teacher.quiz-results.index') }}">Kembali ke hasil kuis</a></p>
</x-teacher.layout>
