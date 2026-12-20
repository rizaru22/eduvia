<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\CourseAssignment;
use App\Models\Enrollment;
use App\Services\LearningProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AssignmentSubmissionController extends Controller
{
    public function store(
        Request $request,
        Enrollment $enrollment,
        CourseAssignment $assignment,
        LearningProgressService $learningProgress
    ): RedirectResponse {
        abort_unless($enrollment->participant_id === $request->user()->id && $enrollment->session->course_id === $assignment->course_id, 404);
        $learningProgress->assertAccessible($enrollment, 'assignment', $assignment->id);

        $data = $request->validate(['submission_url' => ['required', 'url', 'max:2048']]);
        $parts = parse_url($data['submission_url']);
        $host = strtolower($parts['host'] ?? '');
        $allowed = ['drive.google.com', 'docs.google.com', 'github.com', 'www.github.com', 'gist.github.com'];
        if (($parts['scheme'] ?? '') !== 'https' || ! in_array($host, $allowed, true)) {
            throw ValidationException::withMessages(['submission_url' => 'Gunakan tautan HTTPS dari Google Drive/Docs atau GitHub/Gist.']);
        }

        $enrollment->assignmentSubmissions()->updateOrCreate(
            ['assignment_id' => $assignment->id],
            ['submission_url' => $data['submission_url'], 'status' => 'pending', 'feedback' => null, 'reviewed_by' => null, 'reviewed_at' => null]
        );

        return back()->with('success', 'Tautan tugas berhasil dikirim. Status menunggu pemeriksaan Pengajar.');
    }
}
