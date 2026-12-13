<x-participant.layout :title="$quiz->title">
    <x-admin.page-header :title="$quiz->title" :description="$enrollment->session->course->title.' · '.$enrollment->session->title" />
    <section class="admin-panel mb-4"><p>{{ $quiz->instructions }}</p><p class="small text-secondary mb-0">Kuis ini memiliki {{ $quiz->questions->count() }} pertanyaan pilihan ganda. Anda dapat mengerjakan ulang; seluruh percobaan disimpan pada pendaftaran session ini.</p></section>
    <section class="admin-panel"><h2 class="admin-panel-title">Riwayat percobaan</h2>@forelse($attempts as $attempt)<div class="border-top py-2 d-flex justify-content-between"><span>Percobaan {{ $attempt->attempt_number }}</span><span>@if($attempt->submitted_at){{ $attempt->score }}% · {{ $attempt->submitted_at->format('d M Y H:i') }}@else Belum dikumpulkan @endif</span></div>@empty<p class="text-secondary">Belum ada percobaan.</p>@endforelse
        @if($quiz->questions->isNotEmpty())<form class="mt-3" method="POST" action="{{ route('participant.quizzes.start', [$enrollment, $quiz]) }}">@csrf<button class="btn admin-button-primary" type="submit">{{ $attempts->isNotEmpty() ? 'Mulai percobaan baru' : 'Mulai kuis' }}</button></form>@endif
    </section><p class="small mt-3"><a href="{{ route('participant.enrollments.show', $enrollment) }}">Kembali ke pembelajaran</a></p>
</x-participant.layout>
