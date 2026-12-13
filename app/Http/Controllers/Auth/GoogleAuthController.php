<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $data = $request->validate(['role' => ['nullable', Rule::in(['participant', 'teacher', 'admin'])]]);
        $request->session()->put('google_auth_role', $data['role'] ?? 'participant');

        if (! $this->isConfigured()) {
            return redirect()->route($this->loginRoute($data['role'] ?? 'participant'))->withErrors([
                'google' => 'Login Google belum diaktifkan. Admin perlu mengisi konfigurasi OAuth Google terlebih dahulu.',
            ]);
        }

        return Socialite::driver('google')->scopes(['openid', 'email', 'profile'])->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedRole = $request->session()->pull('google_auth_role', 'participant');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            return redirect()->route($this->loginRoute($expectedRole))->withErrors([
                'google' => 'Login Google tidak berhasil. Silakan coba lagi atau masuk menggunakan email dan kata sandi.',
            ]);
        }

        $googleId = (string) $googleUser->getId();
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $verified = (bool) ($googleUser->getRaw()['email_verified'] ?? $googleUser->getRaw()['verified_email'] ?? false);
        if ($googleId === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! $verified) {
            return redirect()->route($this->loginRoute($expectedRole))->withErrors([
                'google' => 'Google tidak memberikan alamat email terverifikasi. Gunakan akun Google dengan email terverifikasi.',
            ]);
        }

        try {
            $user = DB::transaction(function () use ($googleId, $email, $googleUser, $expectedRole): User {
                $linkedUser = User::where('google_id', $googleId)->lockForUpdate()->first();
                $emailUser = User::whereRaw('LOWER(email) = ?', [$email])->lockForUpdate()->first();

                if ($linkedUser && $emailUser && $linkedUser->id !== $emailUser->id) {
                    throw new AuthenticationException('Akun Google ini tidak dapat dipasangkan ke akun EDUVIA tersebut.');
                }

                if ($linkedUser) {
                    if ($linkedUser->role !== $expectedRole) {
                        throw new AuthenticationException('Gunakan halaman masuk yang sesuai dengan peran akun EDUVIA Anda.');
                    }

                    return $linkedUser;
                }

                if ($emailUser) {
                    if ($emailUser->role !== $expectedRole) {
                        throw new AuthenticationException('Gunakan halaman masuk yang sesuai dengan peran akun EDUVIA Anda.');
                    }

                    if ($emailUser->google_id && $emailUser->google_id !== $googleId) {
                        throw new AuthenticationException('Email EDUVIA ini telah ditautkan ke akun Google lain.');
                    }

                    $emailUser->forceFill([
                        'google_id' => $googleId,
                        'email_verified_at' => $emailUser->email_verified_at ?? now(),
                    ])->save();

                    return $emailUser;
                }

                if ($expectedRole !== 'participant') {
                    throw new AuthenticationException('Google hanya membuat akun Peserta baru. Akun Pengajar dan Admin harus sudah dibuat oleh Admin EDUVIA.');
                }

                $user = User::create([
                    'name' => $googleUser->getName() ?: Str::before($email, '@'),
                    'email' => $email,
                    'password' => Str::random(64),
                    'role' => 'participant',
                ]);
                $user->forceFill(['google_id' => $googleId, 'email_verified_at' => now()])->save();

                return $user;
            });
        } catch (AuthenticationException $exception) {
            return redirect()->route($this->loginRoute($expectedRole))->withErrors(['google' => $exception->getMessage()]);
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->route($this->loginRoute($expectedRole))->withErrors([
                'google' => 'Akun Google tidak dapat ditautkan. Silakan masuk dengan email dan kata sandi atau hubungi Admin.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route(match ($user->role) {
            'admin' => 'admin.dashboard',
            'teacher' => 'teacher.dashboard',
            default => 'participant.dashboard',
        });
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    private function loginRoute(string $role): string
    {
        return match ($role) {
            'admin' => 'admin.login',
            'teacher' => 'teacher.login',
            default => 'participant.login',
        };
    }
}
