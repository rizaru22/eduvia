<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseQuiz;
use App\Models\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $quizzes = CourseQuiz::whereHas('course', fn ($q) => $q->where('teacher_id', $request->user()->id))->with('course')->withCount(['questions', 'attempts'])->orderBy('title')->get();
        return view('teacher.quizzes.index', compact('quizzes'));
    }

    public function create(Request $request): View
    {
        return view('teacher.quizzes.form', ['quiz' => new CourseQuiz(['course_id' => $request->integer('course_id') ?: null]), 'courses' => $this->courses($request)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $quiz = CourseQuiz::create($data);
        return redirect()->route('teacher.courses.outline', $quiz->course_id)->with('success', 'Kuis berhasil ditambahkan ke daftar isi course.');
    }

    public function show(Request $request, CourseQuiz $quiz): View
    {
        $this->authorizeQuiz($request, $quiz);
        $quiz->load('course', 'questions.options')->loadCount('attempts');
        return view('teacher.quizzes.show', compact('quiz'));
    }

    public function edit(Request $request, CourseQuiz $quiz): View
    {
        $this->authorizeQuiz($request, $quiz);
        return view('teacher.quizzes.form', ['quiz' => $quiz, 'courses' => $this->courses($request)]);
    }

    public function update(Request $request, CourseQuiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($request, $quiz);
        $data = $this->validated($request);
        if ($quiz->attempts()->exists() && (int) $data['course_id'] !== $quiz->course_id) return back()->withErrors(['course_id' => 'Kuis tidak dapat dipindah course setelah Peserta mulai mengerjakan.']);
        $quiz->update($data);
        return redirect()->route('teacher.courses.outline', $quiz->course_id)->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroy(Request $request, CourseQuiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($request, $quiz);
        if ($quiz->attempts()->exists()) return back()->withErrors(['quiz' => 'Kuis tidak dapat dihapus karena sudah memiliki percobaan Peserta.']);
        $courseId = $quiz->course_id;
        $quiz->delete();
        return redirect()->route('teacher.courses.outline', $courseId)->with('success', 'Kuis berhasil dihapus.');
    }

    public function storeQuestion(Request $request, CourseQuiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($request, $quiz);
        if ($quiz->attempts()->exists()) return back()->withErrors(['quiz' => 'Pertanyaan dikunci setelah Peserta mulai mengerjakan kuis.']);
        $data = $this->questionData($request);
        $question = $quiz->questions()->create(['prompt' => $data['prompt'], 'position' => $quiz->questions()->count()]);
        $this->saveOptions($question, $data);
        return back()->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function updateQuestion(Request $request, CourseQuiz $quiz, QuizQuestion $question): RedirectResponse
    {
        $this->authorizeQuestion($request, $quiz, $question);
        if ($quiz->attempts()->exists()) return back()->withErrors(['quiz' => 'Pertanyaan dikunci setelah Peserta mulai mengerjakan kuis.']);
        $data = $this->questionData($request);
        $question->update(['prompt' => $data['prompt']]);
        $question->options()->delete();
        $this->saveOptions($question, $data);
        return back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroyQuestion(Request $request, CourseQuiz $quiz, QuizQuestion $question): RedirectResponse
    {
        $this->authorizeQuestion($request, $quiz, $question);
        if ($quiz->attempts()->exists()) return back()->withErrors(['quiz' => 'Pertanyaan dikunci setelah Peserta mulai mengerjakan kuis.']);
        $question->delete();
        return back()->with('success', 'Pertanyaan berhasil dihapus.');
    }

    private function courses(Request $request)
    {
        return Course::where('teacher_id', $request->user()->id)->orderBy('title')->get();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')->where('teacher_id', $request->user()->id)],
            'title' => ['required', 'string', 'max:180'],
            'instructions' => ['nullable', 'string', 'max:30000'],
        ]);
    }

    private function questionData(Request $request): array
    {
        $options = array_filter($request->input('options', []), fn ($value) => filled($value), ARRAY_FILTER_USE_BOTH);
        $request->merge(['options' => $options]);
        $data = $request->validate([
            'prompt' => ['required', 'string', 'max:10000'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['required', 'string', 'max:500'],
            'correct_index' => ['required', 'integer', 'min:0', 'max:5'],
        ]);
        if (! array_key_exists($data['correct_index'], $data['options'])) abort(422, 'Pilih salah satu jawaban yang tersedia sebagai kunci.');
        return $data;
    }

    private function saveOptions(QuizQuestion $question, array $data): void
    {
        $position = 0;
        foreach ($data['options'] as $index => $label) {
            $question->options()->create(['label' => $label, 'position' => $position++, 'is_correct' => (int) $index === (int) $data['correct_index']]);
        }
    }
    private function authorizeQuiz(Request $request, CourseQuiz $quiz): void
    {
        abort_unless($quiz->course()->where('teacher_id', $request->user()->id)->exists(), 404);
    }

    private function authorizeQuestion(Request $request, CourseQuiz $quiz, QuizQuestion $question): void
    {
        $this->authorizeQuiz($request, $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);
    }
}


