<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureParticipant;
use App\Http\Middleware\EnsureTeacher;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureAdmin::class, 'teacher' => EnsureTeacher::class, 'participant' => EnsureParticipant::class]);
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('participant', 'participant/*') ? route('participant.login') : route('admin.login'));
        $middleware->redirectUsersTo(fn (Request $request) => match ($request->user()?->role) {
            'admin' => route('admin.dashboard'),
            'teacher' => route('teacher.dashboard'),
            'participant' => route('participant.dashboard'),
            default => route('home'),
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
