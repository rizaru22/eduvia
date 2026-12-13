<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizResultsController extends Controller
{
    public function index(Request $request): View
    {
        $attempts = QuizAttempt::whereHas('quiz.course', fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->with(['quiz.course', 'enrollment.participant', 'enrollment.session'])
            ->latest()->get();
        return view('teacher.quiz-results.index', compact('attempts'));
    }

    public function show(Request $request, QuizAttempt $attempt): View
    {
        abort_unless($attempt->quiz()->whereHas('course', fn ($q) => $q->where('teacher_id', $request->user()->id))->exists(), 404);
        $attempt->load(['quiz.course', 'quiz.questions.options', 'answers.option', 'enrollment.participant', 'enrollment.session']);
        return view('teacher.quiz-results.show', compact('attempt'));
    }
}
