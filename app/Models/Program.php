<?php
/**
 * ==============================================================================
 * PERTEMUAN 9: WEB PROGRAMMING - DATABASE & ELOQUENT CRUD
 * TASK 02: BUILD PROGRAM MODEL (app/Models/Program.php)
 * ==============================================================================
 * Tujuan:
 * Menghubungkan tabel programs dengan Laravel menggunakan Eloquent Model.
 *
 * Struktur:
 * Database -> programs -> Model -> Program -> Eloquent
 * ==============================================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    /**
     * Nama tabel di database (default: 'programs')
     */
    protected $table = 'programs';

    /**
     * Atribut yang dapat diisi secara mass-assignment (Create & Update)
     * Task 01 (Pertemuan 12): Menambahkan 'image' agar path gambar dapat disimpan oleh model
     */
    protected $fillable = [
        'nama',
        'deskripsi',
        'image'
    ];
}
