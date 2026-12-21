<?php
// GasPrint | Bagian Raisya


use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware role. Contoh pemakaian: ->middleware(['auth', 'role:kasir'])
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Tamu yang membuka halaman khusus login diarahkan ke /login.
        $middleware->redirectGuestsTo('/login');

        // User yang sudah login lalu membuka /login atau /register diarahkan ke /dashboard.
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
