<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', ['courses' => Course::with('teacher')->withCount(['sessions', 'materials'])->latest()->get()]);
    }

    public function create(): View { return view('admin.courses.create', ['course' => new Course(), 'teachers' => $this->teachers()]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $base = Str::slug($data['title']) ?: 'course';
        $slug = $base;
        for ($i = 2; Course::where('slug', $slug)->exists(); $i++) $slug = $base.'-'.$i;
        unset($data['cover_image'], $data['remove_cover']);
        $course = Course::create($data + ['slug' => $slug]);
        if ($request->hasFile('cover_image')) $course->update(['cover_image' => $request->file('cover_image')->store('course-covers', 'public')]);
        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil dibuat.');
    }

    public function edit(Course $course): View { return view('admin.courses.edit', ['course' => $course, 'teachers' => $this->teachers()]); }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['cover_image'], $data['remove_cover']);
        $course->update($data);
        if ($request->boolean('remove_cover') && $course->cover_image) {
            Storage::disk('public')->delete($course->cover_image);
            $course->update(['cover_image' => null]);
        }
        if ($request->hasFile('cover_image')) {
            $newPath = $request->file('cover_image')->store('course-covers', 'public');
            if ($course->cover_image) Storage::disk('public')->delete($course->cover_image);
            $course->update(['cover_image' => $newPath]);
        }
        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->sessions()->whereHas('enrollments')->exists()) return back()->withErrors(['course' => 'Course memiliki pendaftaran aktif dan tidak dapat dihapus.']);
        foreach ($course->materials as $material) $material->delete();
        if ($course->cover_image) Storage::disk('public')->delete($course->cover_image);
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
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_cover' => ['nullable', 'boolean'],
        ]);
    }

    private function teachers() { return User::where('role', 'teacher')->orderBy('name')->get(['id', 'name', 'email']); }
}
