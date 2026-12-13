<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { }

    public function boot(): void
    {
        $loginRateLimit = function (Request $request) {
            $email = Str::lower((string) $request->input('email'));
            return Limit::perMinute(5)->by(Str::transliterate($email.'|'.$request->ip()));
        };
        RateLimiter::for('admin-login', $loginRateLimit);
        RateLimiter::for('teacher-login', $loginRateLimit);
        RateLimiter::for('participant-login', $loginRateLimit);
        RateLimiter::for('participant-register', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
        RateLimiter::for('participant-enroll-code', function (Request $request) {
            $sessionRoute = $request->route('session');
            $sessionId = is_object($sessionRoute) ? $sessionRoute->getKey() : $sessionRoute;
            $key = implode('|', ['enroll-code', $request->user()?->id, $sessionId, $request->ip()]);
            return [Limit::perMinute(5)->by($key), Limit::perHour(20)->by($key)];
        });
    }
}
