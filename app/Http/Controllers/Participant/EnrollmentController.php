<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\CourseSession;
use App\Services\EnrollmentProgress;
use App\Services\LearningProgressService;
use App\Services\RichTextContent;
use App\Services\SessionVerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function store(Request $request, CourseSession $session, SessionVerificationCode $codes): RedirectResponse
    {
        $existing = Enrollment::where('participant_id', $request->user()->id)->where('session_id', $session->id)->first();
        if ($existing) {
            return redirect()->route('participant.enrollments.show', $existing)->with('info', 'Anda sudah terdaftar pada session ini.');
        }

        $data = $request->validate(['verification_code' => ['required', 'string', 'digits:5']]);
        if (! $codes->matches($session, $data['verification_code'])) {
            return back()->withErrors(['verification_code' => 'Kode verifikasi tidak sesuai atau belum diterbitkan. Periksa kembali kode dari Pengajar.'])->withInput();
        }

        $enrollment = Enrollment::create(['participant_id' => $request->user()->id, 'session_id' => $session->id]);

        return redirect()->route('participant.enrollments.show', $enrollment)->with('success', 'Kode benar. Anda berhasil mendaftar pada session ini.');
    }

    public function index(Request $request, EnrollmentProgress $progress): View
    {
        $enrollments = Enrollment::where('participant_id', $request->user()->id)
            ->with(['session.course' => fn ($query) => $query->withCount(['materials', 'quizzes', 'assignments'])])
            ->withCount('materialProgress')->latest()->get();
        foreach ($enrollments as $enrollment) {
            $enrollment->progress_summary = $progress->for($enrollment);
            $enrollment->progress_percent = $enrollment->progress_summary['percent'];
        }
        return view('participant.enrollments.index', compact('enrollments'));
    }

    public function show(
        Request $request,
        Enrollment $enrollment,
        RichTextContent $richText,
        EnrollmentProgress $progress,
        LearningProgressService $learningProgress
    ): View {
        $this->authorizeEnrollment($request, $enrollment);
        $enrollment->load(['session.course.teacher', 'session.course.quizzes', 'session.course.assignments']);
        $courseContents = $enrollment->session->course->contents;
        foreach ($courseContents as $courseContent) {
            if ($courseContent->item_type === 'material' && $courseContent->item) {
                $courseContent->item->content = $richText->sanitize($courseContent->item->content ?? '');
            }
        }

        $activityStates = $learningProgress->outline($enrollment);
        $completedMaterialIds = $enrollment->materialProgress()->pluck('course_material_id')->all();
        $quizAttempts = $enrollment->quizAttempts()->orderByDesc('attempt_number')->get()->groupBy('quiz_id');
        $submissions = $enrollment->assignmentSubmissions()->get()->keyBy('assignment_id');
        $enrollment->progress_summary = $progress->for($enrollment);

        return view('participant.enrollments.show', compact(
            'enrollment', 'courseContents', 'activityStates', 'completedMaterialIds', 'quizAttempts', 'submissions'
        ));
    }

    public function certificate(Request $request, Enrollment $enrollment): View
    {
        $this->authorizeEnrollment($request, $enrollment);
        abort_unless($enrollment->result === 'passed', 404);

        $enrollment->load(['participant', 'session.course.teacher']);
        $certificateNumber = sprintf(
            'EDV-%s-%06d',
            $enrollment->result_updated_at?->format('Y') ?? now()->format('Y'),
            $enrollment->id,
        );

        return view('participant.certificates.show', compact('enrollment', 'certificateNumber'));
    }

    public function toggleMaterial(
        Request $request,
        Enrollment $enrollment,
        CourseMaterial $material,
        LearningProgressService $learningProgress
    ): RedirectResponse {
        $this->authorizeEnrollment($request, $enrollment);
        abort_unless($material->course_id === $enrollment->session->course_id, 404);
        $learningProgress->assertAccessible($enrollment, 'material', $material->id);

        $enrollment->materialProgress()->firstOrCreate(
            ['course_material_id' => $material->id],
            ['completed_at' => now()]
        );

        return back()->with('success', 'Materi berhasil ditandai selesai. Aktivitas berikutnya telah diperiksa.');
    }

    private function authorizeEnrollment(Request $request, Enrollment $enrollment): void
    {
        abort_unless($enrollment->participant_id === $request->user()->id, 404);
    }
}
