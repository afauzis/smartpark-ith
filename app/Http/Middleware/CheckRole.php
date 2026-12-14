<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request and verify user role permissions.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Autentikasi diperlukan.',
                ], 401);
            }

            return redirect('/login');
        }

        $user = auth()->user();

        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Akses ditolak! Fitur ini khusus untuk Admin SPARK ITH.',
                ], 403);
            }

            abort(403, 'Akses ditolak! Kamu tidak punya izin ke halaman ini.');
        }

        return $next($request);
    }
}
