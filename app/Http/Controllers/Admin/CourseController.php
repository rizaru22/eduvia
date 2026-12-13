<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::with('teacher')->withCount(['sessions', 'materials'])->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.create', ['course' => new Course(), 'teachers' => $this->teachers()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $baseSlug = Str::slug($data['title']) ?: 'course';
        $slug = $baseSlug;
        $suffix = 2;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        Course::create($data + ['slug' => $slug]);

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil dibuat.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.edit', ['course' => $course, 'teachers' => $this->teachers()]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request));

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->sessions()->whereHas('enrollments')->exists()) {
            return back()->withErrors(['course' => 'Course memiliki pendaftaran aktif dan tidak dapat dihapus.']);
        }

        foreach ($course->materials as $material) {
            $material->delete();
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'teacher_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'teacher')],
            'summary' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string', 'max:30000'],
        ]);
    }

    private function teachers()
    {
        return User::where('role', 'teacher')->orderBy('name')->get(['id', 'name', 'email']);
    }
}

