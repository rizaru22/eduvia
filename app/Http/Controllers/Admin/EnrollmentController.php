<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        return view('admin.enrollments.index', [
            'enrollments' => Enrollment::with(['participant', 'session.course'])->latest()->get(),
        ]);
    }
}