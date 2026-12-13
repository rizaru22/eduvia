<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\View\View;

class CourseCatalogController extends Controller
{
    public function index(): View
    {
        $participant = auth()->user();
        $courses = Course::with('teacher')
            ->with(['sessions' => fn ($query) => $query->withCount('enrollments')->orderBy('scheduled_at')])
            ->withCount('materials')
            ->orderBy('title')
            ->get();
        $enrolledSessionIds = Enrollment::where('participant_id', $participant->id)->pluck('session_id')->all();

        return view('participant.courses.index', compact('courses', 'enrolledSessionIds'));
    }
}
