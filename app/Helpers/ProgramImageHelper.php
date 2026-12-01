<?php
/**
 * ==============================================================================
 * PERTEMUAN 12: WEB PROGRAMMING - FILE UPLOAD & STORAGE HELPER
 * ==============================================================================
 * Menyatukan logika Task 02 (Upload) & Task 03 (File Validation) untuk digunakan
 * secara konsisten oleh Controller Web (ChileorentController) dan REST API
 * (api/programs.php) tanpa duplikasi kode.
 *
 * Aturan Validasi (Task 03):
 * - required : Tolak request tanpa file (jika wajib)
 * - image    : Tolak file selain gambar (JPG, JPEG, PNG, GIF, WEBP)
 * - max:2048 : Tolak file dengan ukuran > 2048 KB (2 MB)
 * ==============================================================================
 */

namespace App\Helpers;

class ProgramImageHelper
{
    /**
     * Batas ukuran maksimum file gambar sesuai aturan Laravel: max:2048 (2048 KB)
     */
    public const MAX_SIZE_KB    = 2048;
    public const MAX_SIZE_BYTES = 2048 * 1024; // 2.097.152 bytes

    /**
     * Mapping MIME type gambar yang diizinkan ke ekstensi aman
     */
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    /**
     * Direktori storage publik relatif terhadap root project
     * Menghasilkan URL publik: storage/programs/<namafile>
     */
    public static function getStorageBaseDir(): string
    {
        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage';
    }

    /**
     * Memvalidasi dan menyimpan file gambar yang diunggah ke storage/programs.
     *
     * @param  array|null $file     Data dari $_FILES['image']
     * @param  bool       $required Apakah file wajib diisi (true pada Create, false pada Update)
     * @return array{ok: bool, path: ?string, error: ?string}
     */
    public static function validateAndStore(?array $file, bool $required = true): array
    {
        $hasFile = is_array($file)
            && isset($file['error'])
            && $file['error'] !== UPLOAD_ERR_NO_FILE;

        // 1. Validasi keberadaan file (required)
        if (!$hasFile) {
            if ($required) {
                return [
                    'ok'    => false,
                    'path'  => null,
                    'error' => 'Gambar program wajib diunggah. Silakan pilih file gambar terlebih dahulu.',
                ];
            }

            return [
                'ok'    => true,
                'path'  => null,
                'error' => null,
            ];
        }

        // 2. Tangani error upload bawaan PHP (mis. ukuran melebihi upload_max_filesize / post_max_size)
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            return [
                'ok'    => false,
                'path'  => null,
                'error' => 'Ukuran file gambar terlalu besar. Maksimal ukuran file yang diperbolehkan adalah 2048 KB (2 MB).',
            ];
        }

        if ($file['error'] !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !file_exists($file['tmp_name'])) {
            return [
                'ok'    => false,
                'path'  => null,
                'error' => 'Gagal memproses file yang diunggah. Pastikan file gambar valid dan coba kembali.',
            ];
        }

        // 3. Validasi ukuran maksimum <= 2048 KB (max:2048)
        $fileSize = (int) ($file['size'] ?? filesize($file['tmp_name']));
        if ($fileSize <= 0) {
            return [
                'ok'    => false,
                'path'  => null,
                'error' => 'File yang diunggah kosong atau rusak.',
            ];
        }

        if ($fileSize > self::MAX_SIZE_BYTES) {
            $sizeKb = round($fileSize / 1024, 1);
            return [
                'ok'    => false,
                'path'  => null,
                'error' => "Ukuran file ({$sizeKb} KB) melebihi batas maksimal 2048 KB (2 MB).",
            ];
        }

        // 4. Validasi tipe gambar sesungguhnya (bukan sekadar ekstensi nama file)
        $mimeType = self::detectMimeType($file['tmp_name']);
        if (!isset(self::ALLOWED_MIME_TYPES[$mimeType]) || @getimagesize($file['tmp_name']) === false) {
            return [
                'ok'    => false,
                'path'  => null,
                'error' => 'File yang diunggah harus berupa gambar valid (JPG, JPEG, PNG, GIF, atau WEBP). File selain gambar ditolak.',
            ];
        }

        // 5. Simpan ke storage/programs/ (setara $file->store('programs', 'public'))
        $targetDir = self::getStorageBaseDir() . DIRECTORY_SEPARATOR . 'programs';
        if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            return [
                'ok'    => false,
                'path'  => null,
                'error' => 'Direktori penyimpanan storage/programs tidak dapat dibuat.',
            ];
        }

        $extension = self::ALLOWED_MIME_TYPES[$mimeType];
        $filename  = 'program_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $extension;
        $targetAbs = $targetDir . DIRECTORY_SEPARATOR . $filename;

        $saved = is_uploaded_file($file['tmp_name'])
            ? move_uploaded_file($file['tmp_name'], $targetAbs)
            : rename($file['tmp_name'], $targetAbs);

        if (!$saved) {
            // Fallback copy jika rename lintas partisi gagal saat CLI test
            $saved = @copy($file['tmp_name'], $targetAbs);
        }

        if (!$saved) {
            return [
                'ok'    => false,
                'path'  => null,
                'error' => 'Terjadi kesalahan saat menyimpan file gambar ke storage.',
            ];
        }

        return [
            'ok'    => true,
            'path'  => 'programs/' . $filename,
            'error' => null,
        ];
    }

    /**
     * Menghapus file gambar lama dari storage secara aman ketika data diupdate atau dihapus.
     */
    public static function deleteStoredImage(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        // Pastikan path berada di dalam folder programs/ agar aman dari path traversal
        $cleanPath = ltrim(str_replace(['\\', '..'], ['/', ''], $relativePath), '/');
        if (!str_starts_with($cleanPath, 'programs/')) {
            return;
        }

        $fullPath = self::getStorageBaseDir() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * Mendeteksi MIME type file menggunakan Fileinfo atau getimagesize fallback
     */
    private static function detectMimeType(string $tmpPath): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = finfo_file($finfo, $tmpPath);
                finfo_close($finfo);
                if (is_string($mime)) {
                    return strtolower($mime);
                }
            }
        }

        $info = @getimagesize($tmpPath);
        return isset($info['mime']) ? strtolower((string) $info['mime']) : 'application/octet-stream';
    }
}
