<?php
/**
 * ==============================================================================
 * PERTEMUAN 10: WEB PROGRAMMING - API ROUTES (routes/api.php)
 * TASK 03: BUILD RESTFUL PROGRAM API
 * ==============================================================================
 * Endpoint API yang dihasilkan secara otomatis oleh apiResource:
 * - GET    /api/programs       -> ProgramController@index   (Ambil semua program)
 * - POST   /api/programs       -> ProgramController@store   (Buat program baru)
 * - GET    /api/programs/{id}  -> ProgramController@show    (Ambil detail program)
 * - PUT    /api/programs/{id}  -> ProgramController@update  (Ubah data program)
 * - DELETE /api/programs/{id}  -> ProgramController@destroy (Hapus data program)
 * ==============================================================================
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramController;

// Rute RESTful API Resource Program sesuai materi slide
Route::apiResource('programs', ProgramController::class);
