<x-teacher.layout title="Hasil kuis">
    <x-admin.page-header title="Hasil kuis" description="Lihat skor dan jawaban Peserta per pendaftaran session." />

    <section class="admin-panel">
        <div class="admin-table-wrap">
            <table class="table admin-table">
                <thead>
                    <tr><th>Peserta</th><th>Course / Session</th><th>Kuis</th><th>Percobaan</th><th>Skor</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                        <tr>
                            <td>
                                <strong>{{ $attempt->enrollment->participant->name }}</strong>
                                <small class="d-block text-secondary">{{ $attempt->enrollment->participant->email }}</small>
                            </td>
                            <td>
                                {{ $attempt->quiz->course->title }}
                                <small class="d-block text-secondary">{{ $attempt->enrollment->session->title }}</small>
                            </td>
                            <td>{{ $attempt->quiz->title }}</td>
                            <td>{{ $attempt->attempt_number }}</td>
                            <td>
                                @if($attempt->submitted_at)
                                    {{ $attempt->score }}%
                                @else
                                    Belum dikumpulkan
                                @endif
                            </td>
                            <td><a class="btn btn-sm btn-outline-secondary" href="{{ route('teacher.quiz-results.show', $attempt) }}">Lihat jawaban</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada percobaan kuis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-teacher.layout>
