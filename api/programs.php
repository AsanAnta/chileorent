<?php
/**
 * ==============================================================================
 * PERTEMUAN 10: WEB PROGRAMMING - RESTFUL API ENDPOINT
 * TASK 02 & TASK 03: LIVE RESTFUL API RUNNER (api/programs.php)
 * ==============================================================================
 * Mendukung metode HTTP standar RESTful:
 * - GET    /api/programs.php          -> Mengambil seluruh data program
 * - GET    /api/programs.php?id={id}  -> Mengambil satu detail program
 * - POST   /api/programs.php          -> Membuat program baru dengan validasi
 * - PUT    /api/programs.php?id={id}  -> Mengubah program dengan validasi
 * - DELETE /api/programs.php?id={id}  -> Menghapus program dari database
 * ==============================================================================
 */

if (!headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
}

// Handle preflight OPTIONS request
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../Model/Chileorent.php';
$model = new Chileorent();

// Deteksi Method HTTP Sebenarnya (Mendukung _method override untuk form HTML/Postman)
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// Tangkap Payload JSON atau Form-Data
$rawInput = file_get_contents('php://input');
$jsonInput = json_decode($rawInput, true);
$dataInput = is_array($jsonInput) ? $jsonInput : $_POST;

// Tangkap ID jika ada di query string atau payload
$id = $_GET['id'] ?? ($dataInput['id'] ?? null);

switch ($method) {
    /**
     * ==========================================================================
     * GET: Ambil Semua Program ATAU Detail Satu Program (Task 03)
     * ==========================================================================
     */
    case 'GET':
        if (!empty($id)) {
            $item = $model->getDatabaseProgramById($id);
            if ($item) {
                http_response_code(200);
                echo json_encode([
                    'data' => $item
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode([
                    'message' => "Program dengan ID #{$id} tidak ditemukan."
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
        } else {
            $programs = $model->getDatabasePrograms();
            http_response_code(200);
            echo json_encode([
                'data' => $programs
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    /**
     * ==========================================================================
     * POST: Simpan Program Baru dengan Validasi (Task 02 & Task 03)
     * ==========================================================================
     */
    case 'POST':
        $nama      = trim($dataInput['nama'] ?? '');
        $deskripsi = trim($dataInput['deskripsi'] ?? '');
        $errors    = [];

        // TASK 02: Validasi nama (required|max:100)
        if ($nama === '') {
            $errors['nama'][] = "Nama wajib diisi.";
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'][] = "Nama maksimal 100 karakter.";
        }

        // TASK 02: Validasi deskripsi (required)
        if ($deskripsi === '') {
            $errors['deskripsi'][] = "Deskripsi wajib diisi.";
        }

        // Jika validasi gagal, kembalikan HTTP 422 Unprocessable Entity
        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode([
                'message' => 'The given data was invalid.',
                'errors'  => $errors
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Simpan ke database persisten
        $created = $model->createDatabaseProgram([
            'nama'      => $nama,
            'deskripsi' => $deskripsi
        ]);

        http_response_code(200);
        echo json_encode([
            'message' => 'Berhasil',
            'data'    => $created
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    /**
     * ==========================================================================
     * PUT / PATCH: Update Program dengan Validasi (Task 02 & Task 03)
     * ==========================================================================
     */
    case 'PUT':
    case 'PATCH':
        if (empty($id)) {
            http_response_code(400);
            echo json_encode([
                'message' => 'Parameter ID program wajib disertakan (contoh: ?id=1).'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $existing = $model->getDatabaseProgramById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                'message' => "Program dengan ID #{$id} tidak ditemukan."
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $nama      = trim($dataInput['nama'] ?? '');
        $deskripsi = trim($dataInput['deskripsi'] ?? '');
        $errors    = [];

        // Validasi input
        if ($nama === '') {
            $errors['nama'][] = "Nama wajib diisi.";
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'][] = "Nama maksimal 100 karakter.";
        }

        if ($deskripsi === '') {
            $errors['deskripsi'][] = "Deskripsi wajib diisi.";
        }

        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode([
                'message' => 'The given data was invalid.',
                'errors'  => $errors
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $model->updateDatabaseProgram($id, [
            'nama'      => $nama,
            'deskripsi' => $deskripsi
        ]);

        $updated = $model->getDatabaseProgramById($id);
        http_response_code(200);
        echo json_encode([
            'message' => 'Berhasil',
            'data'    => $updated
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    /**
     * ==========================================================================
     * DELETE: Hapus Program dari Database (Task 03)
     * ==========================================================================
     */
    case 'DELETE':
        if (empty($id)) {
            http_response_code(400);
            echo json_encode([
                'message' => 'Parameter ID program wajib disertakan (contoh: ?id=1).'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $deleted = $model->deleteDatabaseProgram($id);
        if ($deleted) {
            http_response_code(200);
            echo json_encode([
                'message' => 'Program berhasil dihapus'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                'message' => "Program dengan ID #{$id} tidak ditemukan atau gagal dihapus."
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'message' => "Metode HTTP {$method} tidak didukung."
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;
}
