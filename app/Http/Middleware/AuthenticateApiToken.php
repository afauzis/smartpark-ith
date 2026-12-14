<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Authenticate an incoming API request using a SHA-256 Bearer token.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if ($plainToken === null || trim($plainToken) === '') {
            return response()->json([
                'message' => 'Sesi login tidak ditemukan. Silakan masuk terlebih dahulu.',
            ], 401);
        }

        $tokenHash = hash('sha256', trim($plainToken));
        $user = User::query()->where('api_token_hash', $tokenHash)->first();

        if ($user === null) {
            return response()->json([
                'message' => 'Sesi login sudah berakhir. Silakan masuk kembali.',
            ], 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(static fn (): User => $user);

        return $next($request);
    }
}
