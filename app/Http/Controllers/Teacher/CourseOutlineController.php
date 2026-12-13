<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CourseOutlineController extends Controller
{
    public function show(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        return view('teacher.courses.outline', [
            'course' => $course,
            'contents' => $course->contents,
        ]);
    }

    public function reorder(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);

        $data = $request->validate([
            'items' => ['present', 'array', 'max:500'],
            'items.*' => ['required', 'string', 'regex:/^(material|quiz|assignment):[1-9][0-9]*$/', 'distinct'],
        ]);

        $current = $course->contents()->get();
        $currentKeys = $current->map(fn (CourseContent $item) => $item->item_type.':'.$item->item_id)->sort()->values()->all();
        $submittedKeys = collect($data['items'])->sort()->values()->all();

        if ($currentKeys !== $submittedKeys) {
            throw ValidationException::withMessages(['items' => 'Daftar isi course berubah. Muat ulang halaman sebelum menyimpan urutan.']);
        }

        DB::transaction(function () use ($course, $data): void {
            foreach ($data['items'] as $position => $key) {
                [$type, $id] = explode(':', $key, 2);
                $course->contents()->where('item_type', $type)->where('item_id', (int) $id)->update(['position' => $position]);
            }
        });

        return back()->with('success', 'Urutan materi, kuis, dan tugas berhasil disimpan.');
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->teacher_id === $request->user()->id, 404);
    }
}
