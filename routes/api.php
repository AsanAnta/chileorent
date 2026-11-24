<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - API ROUTES (routes/api.php)
 * ==============================================================================
 * TASK 01: IMPLEMENT JWT LOGIN
 * TASK 02: PROTECT PROGRAM API
 * ==============================================================================
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Middleware\JwtMiddleware;

/**
 * ==============================================================================
 * TASK 01: PUBLIC AUTH ROUTE (JWT LOGIN)
 * ==============================================================================
 * Endpoint: POST /api/login
 * Request : { "email": "user@example.com", "password": "password" }
 * Response: { "access_token": "...", "token_type": "bearer" }
 */
Route::post('/login', [AuthController::class, 'login']);

/**
 * ==============================================================================
 * TASK 02: PROTECTED PROGRAM API ROUTES
 * ==============================================================================
 * Dilindungi menggunakan JWT Middleware.
 * Header yang dibutuhkan: Authorization: Bearer <access_token>
 *
 * Endpoints:
 * - GET    /api/programs       (Ambil semua program)
 * - POST   /api/programs       (Buat program baru dengan validasi)
 * - GET    /api/programs/{id}  (Ambil detail program)
 * - PUT    /api/programs/{id}  (Ubah data program dengan validasi)
 * - DELETE /api/programs/{id}  (Hapus program dari database)
 */
Route::middleware([JwtMiddleware::class])->group(function () {
    Route::apiResource('programs', ProgramController::class);
});
