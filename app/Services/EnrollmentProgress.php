<?php

namespace App\Services;

use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Models\QuizAttempt;

class EnrollmentProgress
{
    public function for(Enrollment $enrollment): array
    {
        $course = $enrollment->session->course;
        $materialTotal = $course->materials_count ?? $course->materials()->count();
        $quizTotal = $course->quizzes_count ?? $course->quizzes()->count();
        $assignmentTotal = $course->assignments_count ?? $course->assignments()->count();
        $materialDone = $enrollment->material_progress_count ?? $enrollment->materialProgress()->count();
        $quizDone = QuizAttempt::where('enrollment_id', $enrollment->id)->whereNotNull('submitted_at')->distinct('quiz_id')->count('quiz_id');
        $assignmentDone = AssignmentSubmission::where('enrollment_id', $enrollment->id)->count();
        $total = $materialTotal + $quizTotal + $assignmentTotal;
        $completed = $materialDone + $quizDone + $assignmentDone;

        return ['completed' => $completed, 'total' => $total, 'percent' => $total ? (int) round($completed * 100 / $total) : 0];
    }
}
