<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $submissions = AssignmentSubmission::whereHas('assignment.course', fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->with(['enrollment.participant', 'enrollment.session', 'assignment.course'])
            ->latest()->get();
        return view('teacher.submissions.index', compact('submissions'));
    }

    public function review(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        abort_unless($submission->assignment()->whereHas('course', fn ($q) => $q->where('teacher_id', $request->user()->id))->exists(), 404);
        $data = $request->validate([
            'status' => ['required', Rule::in(['passed', 'failed'])],
            'feedback' => ['nullable', 'string', 'max:10000'],
        ]);
        $submission->update($data + ['reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        return back()->with('success', 'Hasil pemeriksaan tugas tersimpan.');
    }
}
