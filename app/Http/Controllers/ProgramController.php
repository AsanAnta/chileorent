<?php
/**
 * ==============================================================================
 * PERTEMUAN 9: WEB PROGRAMMING - DATABASE & ELOQUENT CRUD
 * TASK 03: BUILD PROGRAM CRUD CONTROLLER (ProgramController.php)
 * ==============================================================================
 * Integrasi Laravel, Migration, Database, Model, Eloquent dan CRUD
 * menjadi fitur Program Management.
 *
 * Alur Keseluruhan:
 * USER -> LARAVEL -> MODEL -> ELOQUENT -> DATABASE -> DATA -> VIEW -> USER
 *
 * Checklist Task 03:
 * [x] Create berhasil
 * [x] Read berhasil
 * [x] Update berhasil
 * [x] Delete berhasil
 * [x] Data tersimpan di database
 * [x] Data ditampilkan kembali
 * [x] Tidak menggunakan data hard-code
 * [x] Tampilan tetap Chileorent (tema yang diangkat)
 * ==============================================================================
 */

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController
{
    /**
     * READ: Menampilkan daftar seluruh program dari database
     */
    public function index()
    {
        // Eloquent: Mengambil semua data dari tabel 'programs'
        $programs = Program::orderBy('id', 'asc')->get();

        return view('programs.index', compact('programs'));
    }

    /**
     * CREATE: Menampilkan form tambah program baru
     */
    public function create()
    {
        return view('programs.create');
    }

    /**
     * CREATE (Action): Menyimpan data program baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        // Eloquent: Menyimpan data baru ke database (Task 02: Program::create())
        Program::create($validated);

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan ke database!');
    }

    /**
     * UPDATE: Menampilkan form edit program dengan data lama terisi
     */
    public function edit($id)
    {
        // Eloquent: Mengambil satu data berdasarkan ID (Task 02: Program::find())
        $program = Program::findOrFail($id);

        return view('programs.edit', compact('program'));
    }

    /**
     * UPDATE (Action): Menyimpan perubahan data program ke database
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $program = Program::findOrFail($id);
        $program->update($validated);

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil diperbarui di database!');
    }

    /**
     * DELETE: Menghapus data program dari database
     */
    public function destroy($id)
    {
        $program = Program::findOrFail($id);
        $program->delete();

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil dihapus dari database!');
    }
}
