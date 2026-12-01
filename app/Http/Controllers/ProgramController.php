<?php
/**
 * ==============================================================================
 * PERTEMUAN 10 & 12: WEB PROGRAMMING - CONTROLLER, VALIDATION, REST API & UPLOAD
 * ==============================================================================
 * Task 01 (P10): Move CRUD into Controller (index, create, store, edit, update, destroy)
 * Task 02 (P10): Add Request & Validation (required|max:100, required)
 * Task 03 (P10): Build RESTful Program API (GET, POST, PUT, DELETE with JSON response)
 * Task 02 (P12): Build File Upload ($file = $request->file('image'); $file->store('programs', 'public'))
 * Task 03 (P12): Add File Validation ('image' => 'required|image|max:2048')
 * ==============================================================================
 */

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        // TASK 02 (P10) & TASK 03 (P12): Validasi teks dan file upload gambar
        $request->validate([
            'nama'      => 'required|max:100',
            'deskripsi' => 'required',
            'image'     => 'required|image|max:2048',
        ], [
            'nama.required'      => 'Nama program wajib diisi.',
            'nama.max'           => 'Nama program maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi program wajib diisi.',
            'image.required'     => 'Gambar program wajib diunggah. Silakan pilih file gambar terlebih dahulu.',
            'image.image'        => 'File yang diunggah harus berupa gambar valid (JPG, JPEG, PNG, GIF, WEBP).',
            'image.max'          => 'Ukuran gambar tidak boleh lebih besar dari 2048 KB (2 MB).',
        ]);

        // TASK 02 (P12): Ambil file dari request multipart/form-data dan simpan ke storage/app/public/programs
        $file = $request->file('image');
        $path = $file->store('programs', 'public');

        // Simpan ke database menggunakan Eloquent
        $program = Program::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'image'     => $path,
        ]);

        // TASK 03: Respon JSON untuk REST API (Status 200 / 201)
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Berhasil',
                'data'    => $program
            ], 200);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program dan gambar berhasil ditambahkan ke database!');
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
        // TASK 02 (P10) & TASK 03 (P12): Validasi teks & file gambar (opsional saat edit)
        $request->validate([
            'nama'      => 'required|max:100',
            'deskripsi' => 'required',
            'image'     => 'nullable|image|max:2048',
        ], [
            'nama.required'      => 'Nama program wajib diisi.',
            'nama.max'           => 'Nama program maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi program wajib diisi.',
            'image.image'        => 'File yang diunggah harus berupa gambar valid (JPG, JPEG, PNG, GIF, WEBP).',
            'image.max'          => 'Ukuran gambar tidak boleh lebih besar dari 2048 KB (2 MB).',
        ]);

        // Update data di database menggunakan Eloquent
        $program = Program::findOrFail($id);
        $path    = $program->image;

        if ($request->hasFile('image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }
            $file = $request->file('image');
            $path = $file->store('programs', 'public');
        }

        $program->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'image'     => $path,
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
     * TASK 01 & TASK 03: DELETE (Hapus Program beserta File Gambar di Storage)
     * Endpoint API: DELETE /api/programs/{id}
     * ==========================================================================
     */
    public function destroy($id, Request $request = null)
    {
        $program = Program::findOrFail($id);

        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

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
