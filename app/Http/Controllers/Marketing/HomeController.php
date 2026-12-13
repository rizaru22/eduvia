<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $courses = Course::with('teacher')
            ->with(['sessions' => fn ($query) => $query->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->limit(2)])
            ->withCount(['materials', 'sessions'])
            ->orderBy('title')
            ->get();

        return view('welcome', compact('courses'));
    }
}
