<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureCafeStaff;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'payments/midtrans/notification',
        ]);
        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'cafe_staff' => EnsureCafeStaff::class,
        ]);
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => match ($request->user()?->role) {
            User::ROLE_ADMIN => route('admin.dashboard'),
            User::ROLE_CAFE_STAFF => route('cafe-manager.menu-items.index'),
            default => route('home'),
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
