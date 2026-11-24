<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - AUTH CONTROLLER
 * TASK 01: IMPLEMENT JWT LOGIN (app/Http/Controllers/AuthController.php)
 * ==============================================================================
 * Alur Kerja:
 * 1. Terima HTTP POST request dengan payload email dan password
 * 2. Validasi kelengkapan form/JSON
 * 3. Verifikasi User di Database / Penyimpanan
 * 4. Generate JWT Token jika kredensial benar
 * 5. Return JSON Response: { access_token, token_type: "bearer" }
 * ==============================================================================
 */

namespace App\Http\Controllers;

use App\Helpers\JwtHelper;
use Illuminate\Http\Request;

class AuthController
{
    /**
     * ==========================================================================
     * POST /api/login
     * Task 01: Implement JWT Login
     * ==========================================================================
     */
    public function login(Request $request)
    {
        // 1. Validasi Input (Email & Password wajib)
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.'
        ]);

        $email    = $request->input('email');
        $password = $request->input('password');

        // 2. Verifikasi Kredensial Pengguna di Database
        $auth = JwtHelper::authenticate($email, $password);

        // Jika kredensial salah / user tidak ditemukan -> Return 401 Unauthorized
        if (!$auth['success']) {
            return response()->json([
                'message' => $auth['message'],
                'status'  => $auth['status']
            ], 401);
        }

        $user = $auth['user'];

        // 3. Generate JWT Token (HMAC-SHA256, masa aktif 1 jam)
        $token = JwtHelper::generateToken([
            'sub'   => $user['id'],
            'email' => $user['email'],
            'name'  => $user['name'],
            'role'  => $user['role'] ?? 'user'
        ], 3600);

        // 4. Return JSON Response Sesuai Spesifikasi Slide
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'user'         => $user
        ], 200);
    }
}
