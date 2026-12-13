<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSession;
use App\Services\SessionVerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = CourseSession::whereHas('course', fn ($q) => $q->where('teacher_id', $request->user()->id))->with('course')->withCount('enrollments')->orderByDesc('scheduled_at')->get();
        return view('teacher.sessions.index', compact('sessions'));
    }

    public function create(Request $request): View
    {
        $courses = Course::where('teacher_id', $request->user()->id)->orderBy('title')->get();
        return view('teacher.sessions.form', ['session' => new CourseSession(), 'courses' => $courses]);
    }

    public function store(Request $request, SessionVerificationCode $codes): RedirectResponse
    {
        $session = CourseSession::create($this->validated($request));
        $code = $codes->issue($session);

        return redirect()->route('teacher.sessions.index')->with('success', 'Session berhasil dibuat.')
            ->with('session_verification_code', $code)
            ->with('session_verification_title', $session->title);
    }

    public function edit(Request $request, CourseSession $session): View
    {
        $this->authorizeSession($request, $session);
        return view('teacher.sessions.form', ['session' => $session, 'courses' => Course::where('teacher_id', $request->user()->id)->orderBy('title')->get()]);
    }

    public function update(Request $request, CourseSession $session): RedirectResponse
    {
        $this->authorizeSession($request, $session);
        $session->update($this->validated($request));
        return redirect()->route('teacher.sessions.index')->with('success', 'Session berhasil diperbarui.');
    }

    public function regenerateVerificationCode(Request $request, CourseSession $session, SessionVerificationCode $codes): RedirectResponse
    {
        $this->authorizeSession($request, $session);
        $code = $codes->issue($session);

        return redirect()->route('teacher.sessions.index')->with('success', 'Kode verifikasi session berhasil diterbitkan ulang; kode sebelumnya tidak berlaku.')
            ->with('session_verification_code', $code)
            ->with('session_verification_title', $session->title);
    }

    public function destroy(Request $request, CourseSession $session): RedirectResponse
    {
        $this->authorizeSession($request, $session);
        if ($session->enrollments()->exists()) return back()->withErrors(['session' => 'Session masih memiliki peserta terdaftar dan tidak dapat dihapus.']);
        $session->delete();
        return redirect()->route('teacher.sessions.index')->with('success', 'Session berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')->where('teacher_id', $request->user()->id)],
            'title' => ['required', 'string', 'max:180'],
            'scheduled_at' => ['required', 'date'],
        ]);
    }

    private function authorizeSession(Request $request, CourseSession $session): void
    {
        abort_unless($session->course()->where('teacher_id', $request->user()->id)->exists(), 404);
    }
}
