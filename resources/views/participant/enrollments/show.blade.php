<x-participant.layout :title="$enrollment->session->course->title">
    <x-admin.page-header :title="$enrollment->session->course->title" :description="$enrollment->session->title.' · '.$enrollment->session->scheduled_at->format('d M Y H:i')" />

    <section class="admin-panel mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2"><strong>Progres pembelajaran</strong><span>{{ $enrollment->progress_summary['percent'] }}%</span></div>
        <div class="progress" role="progressbar" aria-label="Progres pembelajaran" aria-valuenow="{{ $enrollment->progress_summary['percent'] }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:{{ $enrollment->progress_summary['percent'] }}%"></div></div>
        <p class="small text-secondary mt-2 mb-0">{{ $enrollment->progress_summary['completed'] }} dari {{ $enrollment->progress_summary['total'] }} aktivitas diselesaikan. Progres dicatat khusus untuk pendaftaran session ini.</p>
    </section>

    <section class="admin-panel mb-4">
        <h2 class="admin-panel-title">Urutan pembelajaran</h2>
        @forelse($courseContents as $courseContent)
            @php($item = $courseContent->item())
            @php($state = $activityStates[$courseContent->id] ?? ['unlocked' => false, 'completed' => false])
            @if($item)
                <article class="course-learning-item border-top py-4">
                    <div class="d-flex align-items-start gap-3">
                        <span class="course-outline-number">{{ $loop->iteration }}</span>
                        <div class="flex-grow-1">
                            @if(! $state['unlocked'])
                                <h3 class="h5 mb-2">{{ $item->title }}</h3>
                                <span class="badge text-bg-secondary">Terkunci</span>
                                <p class="small text-secondary mt-2 mb-0">Selesaikan aktivitas sebelumnya untuk membuka bagian ini.</p>
                            @elseif($courseContent->item_type === 'material')
                                <p class="admin-login-kicker mb-1">{{ ['video' => 'MATERI · VIDEO', 'text' => 'MATERI · PENJELASAN', 'mixed' => 'MATERI · VIDEO DAN PENJELASAN'][$item->content_type] ?? 'MATERI' }}</p>
                                <h3 class="h5 mb-3">{{ $item->title }}</h3>
                                @if(in_array($item->content_type, ['video', 'mixed']) && $item->embed_url)
                                    <div class="ratio ratio-16x9 mb-3"><iframe src="{{ $item->embed_url }}" title="{{ $item->title }}" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
                                @endif
                                @if($item->content)<div class="rich-material-content my-3">{!! $item->content !!}</div>@endif
                                @if($state['completed'])
                                    <span class="badge text-bg-success">Selesai</span>
                                @else
                                    <form method="POST" action="{{ route('participant.materials.toggle', [$enrollment, $item]) }}">@csrf<button class="btn btn-sm admin-button-primary" type="submit">Tandai selesai</button></form>
                                @endif
                            @elseif($courseContent->item_type === 'quiz')
                                @php($attemptList = $quizAttempts->get($item->id, collect()))
                                <p class="admin-login-kicker mb-1">KUIS PILIHAN GANDA</p>
                                <h3 class="h5">{{ $item->title }}</h3>
                                @if($item->instructions)<p class="text-secondary">{{ $item->instructions }}</p>@endif
                                <p class="small text-secondary">{{ $attemptList->count() }} percobaan · @if($state['completed'])Sudah dikumpulkan · Nilai terakhir {{ $attemptList->firstWhere('submitted_at', '!=', null)?->score }}%@else Belum dikumpulkan @endif</p>
                                <a class="btn btn-sm admin-button-primary" href="{{ route('participant.quizzes.show', [$enrollment, $item]) }}">Buka kuis</a>
                            @elseif($courseContent->item_type === 'assignment')
                                @php($submission = $submissions->get($item->id))
                                <p class="admin-login-kicker mb-1">TUGAS</p>
                                <h3 class="h5">{{ $item->title }}</h3>
                                @if($item->instructions)<p class="text-secondary">{{ $item->instructions }}</p>@endif
                                @if($submission)
                                    <p class="small">Status: <span class="badge {{ $submission->status === 'passed' ? 'text-bg-success' : ($submission->status === 'failed' ? 'text-bg-danger' : 'text-bg-warning') }}">{{ ['pending' => 'Menunggu pemeriksaan', 'passed' => 'Lulus', 'failed' => 'Perlu diperbaiki'][$submission->status] ?? $submission->status }}</span></p>
                                    @if($submission->feedback)<p class="small">Umpan balik: {{ $submission->feedback }}</p>@endif
                                @endif
                                <form class="mt-3" method="POST" action="{{ route('participant.assignments.submit', [$enrollment, $item]) }}">
                                    @csrf
                                    <x-ui.input name="submission_url" label="Tautan Google Drive atau GitHub" type="url" :value="old('submission_url', $submission?->submission_url)" required autocomplete="url" help="Pastikan tautan dapat dibuka oleh Pengajar." />
                                    <button class="btn btn-sm admin-button-primary" type="submit">{{ $submission ? 'Kirim ulang tautan' : 'Kirim tugas' }}</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endif
        @empty
            <p class="text-secondary mb-0">Course ini belum memiliki materi, kuis, atau tugas.</p>
        @endforelse
    </section>

    <section class="admin-panel mb-4">
        <h2 class="admin-panel-title">Hasil akhir</h2>
        @if($enrollment->result)
            <span class="badge {{ $enrollment->result === 'passed' ? 'text-bg-success' : 'text-bg-danger' }}">{{ $enrollment->result === 'passed' ? 'LULUS' : 'GAGAL' }}</span>
            <p class="small text-secondary mt-2 mb-0">Ditetapkan Pengajar pada {{ $enrollment->result_updated_at?->format('d M Y H:i') }}.</p>
            @if($enrollment->result === 'passed')<a class="btn btn-sm admin-button-primary mt-3" href="{{ route('participant.enrollments.certificate', $enrollment) }}">Lihat sertifikat</a>@endif
        @else
            <p class="text-secondary mb-0">Belum ditetapkan. Pengajar akan menentukan hasil setelah meninjau hasil belajar.</p>
        @endif
    </section>

    <p class="small"><a href="{{ route('participant.enrollments.index') }}">Kembali ke pembelajaran saya</a></p>
</x-participant.layout>
