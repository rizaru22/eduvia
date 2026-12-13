<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $assignments = CourseAssignment::whereHas('course', fn ($q) => $q->where('teacher_id', $request->user()->id))->with('course')->withCount('submissions')->orderBy('title')->get();
        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create(Request $request): View
    {
        return view('teacher.assignments.form', ['assignment' => new CourseAssignment(['course_id' => $request->integer('course_id') ?: null]), 'courses' => $this->courses($request)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $assignment = CourseAssignment::create($this->validated($request));
        return redirect()->route('teacher.courses.outline', $assignment->course_id)->with('success', 'Tugas berhasil ditambahkan ke daftar isi course.');
    }

    public function edit(Request $request, CourseAssignment $assignment): View
    {
        $this->authorizeAssignment($request, $assignment);
        return view('teacher.assignments.form', ['assignment' => $assignment, 'courses' => $this->courses($request)]);
    }

    public function update(Request $request, CourseAssignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($request, $assignment);
        $data = $this->validated($request);
        if ($assignment->submissions()->exists() && (int) $data['course_id'] !== $assignment->course_id) return back()->withErrors(['course_id' => 'Tugas tidak dapat dipindah course setelah ada pengumpulan.']);
        $assignment->update($data);
        return redirect()->route('teacher.courses.outline', $assignment->course_id)->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, CourseAssignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($request, $assignment);
        if ($assignment->submissions()->exists()) return back()->withErrors(['assignment' => 'Tugas tidak dapat dihapus karena sudah memiliki pengumpulan Peserta.']);
        $courseId = $assignment->course_id;
        $assignment->delete();
        return redirect()->route('teacher.courses.outline', $courseId)->with('success', 'Tugas berhasil dihapus.');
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

    private function authorizeAssignment(Request $request, CourseAssignment $assignment): void
    {
        abort_unless($assignment->course()->where('teacher_id', $request->user()->id)->exists(), 404);
    }
}
