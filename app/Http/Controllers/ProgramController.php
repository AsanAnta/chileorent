<?php
/**
 * ==============================================================================
 * PERTEMUAN 10: WEB PROGRAMMING - CONTROLLER, VALIDATION & RESTFUL API
 * ==============================================================================
 * Task 01: Move CRUD into Controller (index, create, store, edit, update, destroy)
 * Task 02: Add Request & Validation (required|max:100, required)
 * Task 03: Build RESTful Program API (GET, POST, PUT, DELETE with JSON response)
 * ==============================================================================
 */

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController
{
    /**
     * ==========================================================================
     * TASK 01 & TASK 03: READ / GET (All Programs)
     * Endpoint API: GET /api/programs
     * ==========================================================================
     */
    public function index(Request $request = null)
    {
        // Eloquent: Mengambil semua data dari database
        $programs = Program::orderBy('id', 'asc')->get();

        // TASK 03: Respon JSON untuk API (Postman / Fetch API)
        if ($request && ($request->wantsJson() || $request->is('api/*'))) {
            return response()->json([
                'data' => $programs
            ], 200);
        }

        return view('programs.index', compact('programs'));
    }

    /**
     * ==========================================================================
     * TASK 01: FORM CREATE
     * ==========================================================================
     */
    public function create()
    {
        return view('programs.create');
    }

    /**
     * ==========================================================================
     * TASK 01, TASK 02 & TASK 03: CREATE / POST (Store Program)
     * Endpoint API: POST /api/programs
     * Validasi: nama (required|max:100), deskripsi (required)
     * ==========================================================================
     */
    public function store(Request $request)
    {
        // TASK 02: Validasi input data sesuai aturan di slide
        $request->validate([
            'nama'      => 'required|max:100',
            'deskripsi' => 'required'
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'nama.max'           => 'Nama maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.'
        ]);

        // Simpan ke database menggunakan Eloquent
        $program = Program::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        // TASK 03: Respon JSON untuk REST API (Status 200 / 201)
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Berhasil',
                'data'    => $program
            ], 200);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan ke database!');
    }

    /**
     * ==========================================================================
     * TASK 03: READ / GET SINGLE (Detail Program berdasarkan ID)
     * Endpoint API: GET /api/programs/{id}
     * ==========================================================================
     */
    public function show($id, Request $request = null)
    {
        $program = Program::findOrFail($id);

        if ($request && ($request->wantsJson() || $request->is('api/*'))) {
            return response()->json([
                'data' => $program
            ], 200);
        }

        return view('programs.edit', compact('program'));
    }

    /**
     * ==========================================================================
     * TASK 01: FORM EDIT
     * ==========================================================================
     */
    public function edit($id)
    {
        $program = Program::findOrFail($id);

        return view('programs.edit', compact('program'));
    }

    /**
     * ==========================================================================
     * TASK 01, TASK 02 & TASK 03: UPDATE / PUT / PATCH (Update Program)
     * Endpoint API: PUT /api/programs/{id}
     * Validasi: nama (required|max:100), deskripsi (required)
     * ==========================================================================
     */
    public function update(Request $request, $id)
    {
        // TASK 02: Validasi input data sesuai aturan di slide
        $request->validate([
            'nama'      => 'required|max:100',
            'deskripsi' => 'required'
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'nama.max'           => 'Nama maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.'
        ]);

        // Update data di database menggunakan Eloquent
        $program = Program::findOrFail($id);
        $program->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        // TASK 03: Respon JSON untuk REST API
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Berhasil',
                'data'    => $program
            ], 200);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil diperbarui di database!');
    }

    /**
     * ==========================================================================
     * TASK 01 & TASK 03: DELETE (Hapus Program)
     * Endpoint API: DELETE /api/programs/{id}
     * ==========================================================================
     */
    public function destroy($id, Request $request = null)
    {
        $program = Program::findOrFail($id);
        $program->delete();

        // TASK 03: Respon JSON untuk REST API
        if ($request && ($request->wantsJson() || $request->is('api/*'))) {
            return response()->json([
                'message' => 'Program berhasil dihapus'
            ], 200);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil dihapus dari database!');
    }
}
