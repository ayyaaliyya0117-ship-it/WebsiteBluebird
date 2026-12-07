<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\PengemudiMiddleware;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            PreventBackHistory::class,
        ]);

        // Daftarkan nama middleware "admin", "pengemudi", dan "prevent.back"
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'pengemudi' => PengemudiMiddleware::class,
            'prevent.back' => PreventBackHistory::class,
        ]);

        // Belum login -> ke halaman login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Sudah login -> arahkan sesuai role
        $middleware->redirectUsersTo(
            fn (Request $request) => $request->user()?->role === 'admin'
                ? route('admin.dashboard')
                : route('dashboard')
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            if ($response->getStatusCode() === 419 && $request->is('logout')) {
                return Auth::check()
                    ? redirect()->route('home')
                    : redirect()->route('login');
            }

            return $response;
        });
    })->create();