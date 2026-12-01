<?php
/**
 * ==============================================================================
 * PERTEMUAN 12: WEB PROGRAMMING - FILE UPLOAD & STORAGE
 * TASK 01: DATABASE - ADD IMAGE FIELD (add_image_to_programs_table)
 * ==============================================================================
 * Tujuan:
 * Menambahkan kolom 'image' (nullable) pada tabel 'programs' untuk menyimpan
 * path gambar program yang diunggah ke storage.
 * ==============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk menambahkan kolom 'image' pada tabel 'programs'.
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('image')->nullable()->after('deskripsi');
        });
    }

    /**
     * Batalkan migration (hapus kolom 'image' dari tabel 'programs').
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
