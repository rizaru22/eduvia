<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\EnrollmentProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request, EnrollmentProgress $progress): View
    {
        $enrollments = Enrollment::whereHas('session.course', fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->with(['participant', 'session.course' => fn ($q) => $q->withCount(['materials', 'quizzes', 'assignments'])])
            ->withCount('materialProgress')->latest()->get();
        foreach ($enrollments as $enrollment) $enrollment->progress_summary = $progress->for($enrollment);
        return view('teacher.enrollments.index', compact('enrollments'));
    }

    public function setResult(Request $request, Enrollment $enrollment): RedirectResponse
    {
        abort_unless($enrollment->session()->whereHas('course', fn ($q) => $q->where('teacher_id', $request->user()->id))->exists(), 404);
        $data = $request->validate(['result' => ['required', Rule::in(['passed', 'failed'])]]);
        $enrollment->update($data + ['result_updated_by' => $request->user()->id, 'result_updated_at' => now()]);
        return back()->with('success', 'Hasil akhir Peserta berhasil diperbarui.');
    }
}
