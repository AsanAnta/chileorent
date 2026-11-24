<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - JWT MIDDLEWARE
 * TASK 02: PROTECT PROGRAM API (app/Http/Middleware/JwtMiddleware.php)
 * ==============================================================================
 * Alur Kerja:
 * 1. Mencegat Request sebelum sampai ke Controller
 * 2. Cek Header Authorization: Bearer <token>
 * 3. Jika tanpa token -> Return 401 Unauthorized ("message": "Unauthorized")
 * 4. Jika token invalid/expired -> Return 401 Unauthorized ("message": "Token invalid")
 * 5. Jika token valid -> Loloskan ke Controller (Next Handler)
 * ==============================================================================
 */

namespace App\Http\Middleware;

use Closure;
use App\Helpers\JwtHelper;
use Illuminate\Http\Request;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Ambil Bearer Token dari request header
        $token = $request->bearerToken();
        if (empty($token)) {
            $token = JwtHelper::getBearerToken();
        }

        // Target: Tanpa token -> ditolak (401 Unauthorized)
        if (empty($token)) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        // Target: Token invalid -> ditolak (401 Unauthorized)
        $payload = JwtHelper::verifyToken($token);
        if (!$payload) {
            return response()->json([
                'message' => 'Token invalid'
            ], 401);
        }

        // Target: Token valid -> Lampirkan data user ke request dan teruskan
        $request->attributes->set('jwt_user', $payload);

        return $next($request);
    }
}
