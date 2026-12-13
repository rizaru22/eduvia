<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::where('teacher_id', $request->user()->id)->withCount(['sessions', 'materials'])->orderBy('title')->get();
        return view('teacher.courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('teacher.courses.form', ['course' => new Course()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:180'], 'summary' => ['nullable', 'string', 'max:280'], 'description' => ['nullable', 'string', 'max:30000']]);
        $base = Str::slug($data['title']) ?: 'course';
        $slug = $base;
        for ($i = 2; Course::where('slug', $slug)->exists(); $i++) $slug = $base.'-'.$i;
        Course::create($data + ['teacher_id' => $request->user()->id, 'slug' => $slug]);
        return redirect()->route('teacher.courses.index')->with('success', 'Course berhasil dibuat.');
    }

    public function edit(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);
        return view('teacher.courses.form', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        $course->update($request->validate(['title' => ['required', 'string', 'max:180'], 'summary' => ['nullable', 'string', 'max:280'], 'description' => ['nullable', 'string', 'max:30000']]));
        return redirect()->route('teacher.courses.index')->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        if ($course->sessions()->whereHas('enrollments')->exists()) return back()->withErrors(['course' => 'Course masih memiliki peserta terdaftar dan tidak dapat dihapus.']);
        foreach ($course->materials as $material) {
            $material->delete();
        }
        $course->delete();
        return redirect()->route('teacher.courses.index')->with('success', 'Course berhasil dihapus.');
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->teacher_id === $request->user()->id, 404);
    }
}


