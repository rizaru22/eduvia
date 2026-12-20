<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\CourseQuiz;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Services\LearningProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Request $request, Enrollment $enrollment, CourseQuiz $quiz, LearningProgressService $learningProgress): View
    {
        $this->authorizeQuiz($request, $enrollment, $quiz);
        $learningProgress->assertAccessible($enrollment, 'quiz', $quiz->id);
        $quiz->load('questions.options');
        $attempts = $enrollment->quizAttempts()->where('quiz_id', $quiz->id)->orderByDesc('attempt_number')->get();
        return view('participant.quizzes.show', compact('enrollment', 'quiz', 'attempts'));
    }

    public function start(Request $request, Enrollment $enrollment, CourseQuiz $quiz, LearningProgressService $learningProgress): RedirectResponse
    {
        $this->authorizeQuiz($request, $enrollment, $quiz);
        $learningProgress->assertAccessible($enrollment, 'quiz', $quiz->id);
        if (! $quiz->questions()->exists()) return back()->withErrors(['quiz' => 'Kuis ini belum memiliki pertanyaan.']);
        $number = ((int) $enrollment->quizAttempts()->where('quiz_id', $quiz->id)->max('attempt_number')) + 1;
        $attempt = QuizAttempt::create(['enrollment_id' => $enrollment->id, 'quiz_id' => $quiz->id, 'attempt_number' => $number]);
        return redirect()->route('participant.quizzes.attempts.show', $attempt);
    }

    public function attempt(Request $request, QuizAttempt $attempt, LearningProgressService $learningProgress): View
    {
        $this->authorizeAttempt($request, $attempt);
        $learningProgress->assertAccessible($attempt->enrollment, 'quiz', $attempt->quiz_id);
        $attempt->load('quiz.questions.options', 'answers');
        return view('participant.quizzes.attempt', compact('attempt'));
    }

    public function submit(Request $request, QuizAttempt $attempt, LearningProgressService $learningProgress): RedirectResponse
    {
        $this->authorizeAttempt($request, $attempt);
        $learningProgress->assertAccessible($attempt->enrollment, 'quiz', $attempt->quiz_id);
        if ($attempt->submitted_at) return redirect()->route('participant.quizzes.show', [$attempt->enrollment, $attempt->quiz])->with('info', 'Percobaan ini sudah dikumpulkan.');
        $data = $request->validate(['answers' => ['nullable', 'array'], 'answers.*' => ['nullable', 'integer', 'exists:quiz_options,id']]);
        $questions = $attempt->quiz->questions()->with('options')->get();
        if ($questions->isEmpty()) throw ValidationException::withMessages(['answers' => 'Kuis belum memiliki pertanyaan.']);
        $answers = $data['answers'] ?? [];
        $correct = 0;

        DB::transaction(function () use ($questions, $answers, $attempt, &$correct): void {
            foreach ($questions as $question) {
                $optionId = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;
                $option = $optionId ? $question->options->firstWhere('id', $optionId) : null;
                if ($optionId && ! $option) throw ValidationException::withMessages(['answers' => 'Pilihan jawaban tidak sesuai dengan pertanyaan.']);
                if ($option?->is_correct) $correct++;
                $attempt->answers()->create(['question_id' => $question->id, 'option_id' => $option?->id]);
            }
            $attempt->update(['score' => (int) round($correct * 100 / $questions->count()), 'submitted_at' => now()]);
        });

        return redirect()->route('participant.quizzes.show', [$attempt->enrollment, $attempt->quiz])->with('success', 'Jawaban kuis berhasil dikumpulkan.');
    }

    private function authorizeQuiz(Request $request, Enrollment $enrollment, CourseQuiz $quiz): void
    {
        abort_unless($enrollment->participant_id === $request->user()->id && $enrollment->session->course_id === $quiz->course_id, 404);
    }

    private function authorizeAttempt(Request $request, QuizAttempt $attempt): void
    {
        abort_unless($attempt->enrollment()->where('participant_id', $request->user()->id)->exists(), 404);
    }
}
