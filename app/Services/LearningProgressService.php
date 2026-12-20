<?php

namespace App\Services;

use App\Models\CourseContent;
use App\Models\Enrollment;
use Illuminate\Support\Collection;

class LearningProgressService
{
    /**
     * Return completion and access state for every item in the course outline.
     * Completed activities remain accessible so participants can review them.
     */
    public function outline(Enrollment $enrollment): array
    {
        $courseId = $enrollment->session->course_id;
        $contents = CourseContent::query()
            ->where('course_id', $courseId)
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $materialIds = $enrollment->materialProgress()->pluck('course_material_id')->all();
        $submittedQuizIds = $enrollment->quizAttempts()
            ->whereNotNull('submitted_at')
            ->distinct()
            ->pluck('quiz_id')
            ->all();
        $submittedAssignmentIds = $enrollment->assignmentSubmissions()
            ->pluck('assignment_id')
            ->all();

        $previousActivitiesCompleted = true;
        $states = [];

        foreach ($contents as $content) {
            $item = $content->item();
            if (! $item) {
                continue;
            }

            $completed = match ($content->item_type) {
                'material' => in_array($content->item_id, $materialIds),
                'quiz' => in_array($content->item_id, $submittedQuizIds),
                'assignment' => in_array($content->item_id, $submittedAssignmentIds),
                default => false,
            };

            $states[$content->id] = [
                'completed' => $completed,
                'unlocked' => $previousActivitiesCompleted,
            ];

            if (! $completed) {
                $previousActivitiesCompleted = false;
            }
        }

        return $states;
    }

    public function assertAccessible(Enrollment $enrollment, string $type, int $itemId): void
    {
        $content = CourseContent::query()
            ->where('course_id', $enrollment->session->course_id)
            ->where('item_type', $type)
            ->where('item_id', $itemId)
            ->first();

        abort_unless($content, 404);

        $state = $this->outline($enrollment)[$content->id] ?? null;
        abort_unless($state && $state['unlocked'], 403, 'Selesaikan aktivitas sebelumnya terlebih dahulu untuk membuka aktivitas ini.');
    }
}
