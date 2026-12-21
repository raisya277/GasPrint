<?php
// GasPrint | Bagian Raisya

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminResponse
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if ($request->expectsJson() && $response->isRedirect()) {
            foreach (['gagal','sukses'] as $key) {
                if ($message = session()->pull($key)) {
                    return response()->json(compact('message'), $key==='gagal'?422:200);
                }
            }
        }
        return $response;
    }
}
