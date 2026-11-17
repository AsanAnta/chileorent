<?php
/**
 * ==============================================================================
 * PERTEMUAN 9: WEB PROGRAMMING - ROUTES CONFIGURATION
 * TASK 02 & TASK 03: ROUTES (routes/web.php)
 * ==============================================================================
 */

use Illuminate\Support\Facades\Route;
use App\Models\Program;
use App\Http\Controllers\ProgramController;

// Redirect root to programs management
Route::get('/', function () {
    return redirect()->route('programs.index');
});

/**
 * ==============================================================================
 * TASK 02: UJI ELOQUENT QUERY
 * ==============================================================================
 */
Route::get('/test-eloquent', function () {
    // 1. Menyimpan data baru (Program::create())
    $newProgram = Program::create([
        'nama'      => 'Konsinyasi Titip Sewa Kostum Cosplay',
        'deskripsi' => 'Program kemitraan titip sewa kostum eks-rental dan koleksi cosplayer dengan pembagian hasil transparan 70:30.'
    ]);

    // 2. Mengambil semua data (Program::all())
    $allPrograms = Program::all();

    // 3. Mengambil satu data (Program::find(1))
    $singleProgram = Program::find(1);

    return response()->json([
        'status'         => 'success',
        'message'        => 'Uji Eloquent Task 02 Berhasil!',
        'created_sample' => $newProgram,
        'single_sample'  => $singleProgram,
        'total_data'     => $allPrograms->count(),
        'all_programs'   => $allPrograms
    ]);
});

/**
 * ==============================================================================
 * TASK 03: CRUD PROGRAM MANAGEMENT ROUTES
 * ==============================================================================
 */
Route::prefix('programs')->name('programs.')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('index');
    Route::get('/create', [ProgramController::class, 'create'])->name('create');
    Route::post('/', [ProgramController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProgramController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProgramController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProgramController::class, 'destroy'])->name('destroy');
});
