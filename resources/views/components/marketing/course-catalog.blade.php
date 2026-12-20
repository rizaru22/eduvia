<section class="edu-section" id="course" aria-labelledby="course-title">
    <div class="container">
        <div class="edu-section-heading edu-course-heading">
            <div>
                <p class="edu-eyebrow"><span></span>KATALOG PEMBELAJARAN</p>
                <h2 id="course-title">Temukan course untuk langkah berikutnya</h2>
                <p class="edu-course-intro">Pilih program pembelajaran, lihat session yang tersedia, lalu lanjutkan belajar sesuai jadwal yang cocok untukmu.</p>
            </div>
        </div>
        @if($courses->isEmpty())
            <div class="edu-empty-state">
                <span class="edu-empty-rule" aria-hidden="true"></span>
                <h3>Katalog course sedang disiapkan.</h3>
                <p>Program yang tersedia akan ditampilkan di sini. Silakan kembali lagi untuk menjelajahi course EDUVIA.</p>
            </div>
        @else
            <div class="row g-3">
                @foreach($courses as $course)
                    <div class="col-md-6 col-xl-4">
                        <article class="edu-course-card h-100 overflow-hidden">
                            @if($course->cover_url)
                                <img src="{{ $course->cover_url }}" alt="Cover {{ $course->title }}" loading="lazy" style="display:block;width:calc(100% + 2.5rem);max-width:none;margin:-1.25rem -1.25rem 1.25rem;aspect-ratio:16/9;object-fit:cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center text-white rounded-3 mb-4" style="width:100%;aspect-ratio:16/9;background:linear-gradient(135deg,#102a56,#2563eb 58%,#38bdf8)">
                                    <div class="text-center p-3"><span class="d-block small text-uppercase opacity-75 mb-2">EDUVIA COURSE</span><span class="h3 fw-bold mb-0">{{ \Illuminate\Support\Str::limit($course->title, 38) }}</span></div>
                                </div>
                            @endif
                            <div class="edu-course-card-top">
                                <span class="edu-course-mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($course->title, 0, 1)) }}</span>
                                <span class="edu-course-label">ONLINE COURSE</span>
                            </div>
                            <h3>{{ $course->title }}</h3>
                            <p class="edu-course-summary">{{ \Illuminate\Support\Str::limit(strip_tags($course->summary ?: $course->description ?: 'Program pembelajaran online EDUVIA.'), 145) }}</p>
                            <div class="edu-course-meta"><span>Pengajar</span><strong>{{ $course->teacher->name }}</strong></div>
                            <div class="edu-course-meta"><span>Isi course</span><strong>{{ $course->materials_count }} materi · {{ $course->sessions_count }} session</strong></div>
                            @if($course->sessions->isNotEmpty())
                                <div class="edu-course-sessions">
                                    <span class="edu-course-sessions-title">Jadwal session terdekat</span>
                                    @foreach($course->sessions as $session)
                                        <div class="edu-course-session-row"><span>{{ $session->title }}</span><time datetime="{{ $session->scheduled_at->toIso8601String() }}">{{ $session->scheduled_at->format('d M Y, H:i') }}</time></div>
                                    @endforeach
                                </div>
                            @else
                                <div class="edu-course-sessions"><span class="small text-secondary">Belum ada session mendatang.</span></div>
                            @endif
                            <a class="btn edu-button-secondary w-100 mt-3" href="{{ route('participant.login') }}">Masuk untuk memilih session</a>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
