<?php
// GasPrint | Bagian Raisya


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi halaman berdasarkan role user.
 * Pemakaian di route: ->middleware(['auth', 'role:admin'])
 * Boleh lebih dari satu role: 'role:kasir,admin'
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect('/login');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($request->routeIs('pesanan.create') && $request->isMethod('GET')) {
                return response()->view('auth.switch');
            }
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
