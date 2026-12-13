<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    private const ROLES = ['admin', 'teacher', 'participant'];

    public function index(): View
    {
        return view('admin.users.index', ['users' => User::withCount(['coursesTaught', 'enrollments'])->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = ['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'role' => ['required', Rule::in(self::ROLES)]];
        if ($request->input('role') !== 'teacher') $rules['password'] = ['required', 'string', 'min:12', 'confirmed'];
        $data = $request->validate($rules);
        $isTeacher = $data['role'] === 'teacher';
        User::create($data + ['password' => Str::random(64)]);
        if (! $isTeacher) return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dibuat.');
        return $this->sendTeacherInvitation($data['email']);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);
        if ($request->user()->is($user) && $data['role'] !== 'admin') return back()->withErrors(['role' => 'Admin yang sedang digunakan tidak dapat menurunkan perannya sendiri.'])->withInput();
        if ($user->role === 'teacher' && $data['role'] !== 'teacher' && $user->coursesTaught()->exists()) return back()->withErrors(['role' => 'Peran Pengajar tidak dapat diubah selama masih ditetapkan pada course.'])->withInput();
        if ($user->role === 'admin' && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) return back()->withErrors(['role' => 'Sistem harus memiliki setidaknya satu akun Admin.'])->withInput();
        unset($data['password_confirmation']);
        if (blank($data['password'] ?? null)) unset($data['password']);
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function sendInvitation(User $user): RedirectResponse
    {
        abort_unless($user->role === 'teacher', 404);
        return $this->sendTeacherInvitation($user->email);
    }

    private function sendTeacherInvitation(string $email): RedirectResponse
    {
        try {
            $status = Password::sendResetLink(['email' => $email]);
        } catch (Throwable $exception) {
            Log::warning('Undangan Pengajar gagal dikirim.', ['exception' => $exception::class]);
            return redirect()->route('admin.users.index')->with('warning', 'Akun Pengajar tersimpan, tetapi undangan tidak berhasil dikirim. Periksa konfigurasi email lalu kirim ulang undangan.');
        }
        if ($status === Password::RESET_LINK_SENT) return redirect()->route('admin.users.index')->with('success', 'Permintaan email untuk mengatur kata sandi sudah diproses. Status ini belum memastikan email masuk ke kotak masuk penerima.');
        if ($status === Password::RESET_THROTTLED) return redirect()->route('admin.users.index')->with('warning', 'Email baru saja dikirim. Tunggu 5 menit sebelum mengirim ulang.');
        return redirect()->route('admin.users.index')->with('warning', __($status));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) return back()->withErrors(['account' => 'Admin tidak dapat menghapus akun yang sedang digunakan.']);
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) return back()->withErrors(['account' => 'Sistem harus memiliki setidaknya satu akun Admin.']);
        if ($user->coursesTaught()->exists() || $user->enrollments()->exists()) return back()->withErrors(['account' => 'Akun masih terhubung dengan course atau pendaftaran dan tidak dapat dihapus.']);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dihapus.');
    }
}

