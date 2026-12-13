<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSession;
use App\Services\SessionVerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(): View
    {
        return view('admin.sessions.index', [
            'sessions' => CourseSession::with('course.teacher')->withCount('enrollments')->orderByDesc('scheduled_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sessions.create', ['session' => new CourseSession(), 'courses' => Course::orderBy('title')->get()]);
    }

    public function store(Request $request, SessionVerificationCode $codes): RedirectResponse
    {
        $session = CourseSession::create($this->validated($request));
        $code = $codes->issue($session);

        return redirect()->route('admin.sessions.index')->with('success', 'Session berhasil dibuat.')
            ->with('session_verification_code', $code)
            ->with('session_verification_title', $session->title);
    }

    public function edit(CourseSession $session): View
    {
        return view('admin.sessions.edit', ['session' => $session, 'courses' => Course::orderBy('title')->get()]);
    }

    public function update(Request $request, CourseSession $session): RedirectResponse
    {
        $session->update($this->validated($request));
        return redirect()->route('admin.sessions.index')->with('success', 'Session berhasil diperbarui.');
    }

    public function regenerateVerificationCode(CourseSession $session, SessionVerificationCode $codes): RedirectResponse
    {
        $code = $codes->issue($session);

        return redirect()->route('admin.sessions.index')->with('success', 'Kode verifikasi session berhasil diterbitkan ulang; kode sebelumnya tidak berlaku.')
            ->with('session_verification_code', $code)
            ->with('session_verification_title', $session->title);
    }

    public function destroy(CourseSession $session): RedirectResponse
    {
        if ($session->enrollments()->exists()) {
            return back()->withErrors(['session' => 'Session memiliki pendaftaran dan tidak dapat dihapus.']);
        }

        $session->delete();

        return redirect()->route('admin.sessions.index')->with('success', 'Session berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:180'],
            'scheduled_at' => ['required', 'date'],
        ]);
    }
}
