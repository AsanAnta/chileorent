<?php
/**
 * ==============================================================================
 * PERTEMUAN 9: WEB PROGRAMMING - DATABASE & ELOQUENT CRUD
 * TASK 01: CREATE DATABASE STRUCTURE (create_programs_table)
 * ==============================================================================
 * Tujuan:
 * Membuat struktur database untuk menyimpan data Program Chileorent (Program Prioritas).
 *
 * Struktur Tabel minimal:
 * - id          : Primary Key (auto-increment)
 * - nama        : Nama program / karakter kostum prioritas (string)
 * - deskripsi   : Rincian deskripsi program / layanan kostum (text)
 * - created_at  : Timestamp pencatatan data
 * - updated_at  : Timestamp perubahan data terakhir
 * ==============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel 'programs'.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration (drop tabel 'programs').
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
