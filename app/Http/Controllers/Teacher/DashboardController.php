<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $courses = Course::query()
            ->where('teacher_id', $request->user()->id)
            ->withCount(['sessions', 'materials'])
            ->orderBy('title')
            ->get();

        return view('teacher.dashboard', compact('courses'));
    }
}
