<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Pengguna', 'value' => User::count(), 'icon' => 'users', 'tone' => 'aqua'],
                ['label' => 'Course', 'value' => Course::count(), 'icon' => 'book', 'tone' => 'blue'],
                ['label' => 'Session', 'value' => CourseSession::count(), 'icon' => 'calendar', 'tone' => 'amber'],
                ['label' => 'Pendaftaran', 'value' => Enrollment::count(), 'icon' => 'enrollment', 'tone' => 'violet'],
            ],
            'recentCourses' => Course::with('teacher')->withCount('sessions')->latest()->limit(5)->get(),
            'upcomingSessions' => CourseSession::with('course')
                ->where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at')
                ->limit(5)
                ->get(),
        ]);
    }
}