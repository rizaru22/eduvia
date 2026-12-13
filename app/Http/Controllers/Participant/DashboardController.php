<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\EnrollmentProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, EnrollmentProgress $progress): View
    {
        $enrollments = Enrollment::where('participant_id', $request->user()->id)
            ->with(['session.course' => fn ($query) => $query->withCount(['materials', 'quizzes', 'assignments'])])
            ->withCount('materialProgress')->latest()->get();
        foreach ($enrollments as $enrollment) {
            $enrollment->progress_summary = $progress->for($enrollment);
            $enrollment->progress_percent = $enrollment->progress_summary['percent'];
        }
        return view('participant.dashboard', compact('enrollments'));
    }
}
