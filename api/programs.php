<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - PROTECTED RESTFUL API ENDPOINT
 * TASK 02: PROTECT PROGRAM API (api/programs.php)
 * ==============================================================================
 * Alur Kerja JWT Middleware:
 * 1. Menerima Request (GET, POST, PUT, DELETE)
 * 2. Cek Header Authorization: Bearer <token>
 * 3. Tanpa token   -> Ditolak: HTTP 401 Unauthorized {"message": "Unauthorized"}
 * 4. Token invalid -> Ditolak: HTTP 401 Unauthorized {"message": "Token invalid"}
 * 5. Token valid   -> Diterima: HTTP 200 OK & lanjut proses database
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

require_once __DIR__ . '/../app/Helpers/JwtHelper.php';
require_once __DIR__ . '/../app/Helpers/ProgramImageHelper.php';
require_once __DIR__ . '/../Model/Chileorent.php';
use App\Helpers\JwtHelper;
use App\Helpers\ProgramImageHelper;

/**
 * Helper konsisten untuk memformat payload Program API beserta public URL gambar (Task 04)
 */
function formatProgramPayload(array $item): array
{
    if (!isset($item['name']) && isset($item['nama'])) {
        $item['name'] = $item['nama'];
    }
    $imagePath = $item['image'] ?? null;
    $item['image']     = $imagePath;
    $item['image_url'] = $imagePath ? 'storage/' . ltrim($imagePath, '/') : null;
    return $item;
}

/**
 * ==============================================================================
 * TASK 02: JWT MIDDLEWARE AUTHENTICATION CHECK
 * ==============================================================================
 */
$bearerToken = JwtHelper::getBearerToken();

// Target 1: Tanpa token -> ditolak (Slide 02 & Slide 03)
if (empty($bearerToken)) {
    http_response_code(401);
    echo json_encode([
        'message' => 'Unauthorized'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Target 2: Token invalid / expired -> ditolak (Slide 02 & Slide 03)
$jwtUser = JwtHelper::verifyToken($bearerToken);
if (!$jwtUser) {
    http_response_code(401);
    echo json_encode([
        'message' => 'Token invalid'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Target 3: Token valid -> Diterima (Lolos ke Controller / Data Model)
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
     * GET: Ambil Semua Program ATAU Detail Satu Program (Task 02 & Task 03)
     * ==========================================================================
     */
    case 'GET':
        if (!empty($id)) {
            $item = $model->getDatabaseProgramById($id);
            if ($item) {
                http_response_code(200);
                echo json_encode([
                    'data' => formatProgramPayload($item)
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode([
                    'message' => "Program dengan ID #{$id} tidak ditemukan."
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
        } else {
            $programs  = $model->getDatabasePrograms();
            $formatted = array_map('formatProgramPayload', $programs);

            http_response_code(200);
            echo json_encode([
                'data' => $formatted
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    /**
     * ==========================================================================
     * POST: Simpan Program Baru + Upload & Validasi Gambar (Task 02 & Task 03 P12)
     * Mendukung multipart/form-data (file 'image') dengan validasi required|image|max:2048
     * ==========================================================================
     */
    case 'POST':
        $nama      = trim($dataInput['nama'] ?? ($dataInput['name'] ?? ''));
        $deskripsi = trim($dataInput['deskripsi'] ?? ($dataInput['description'] ?? ''));
        $errors    = [];

        // Validasi nama (required|max:100)
        if ($nama === '') {
            $errors['nama'][] = "Nama program wajib diisi.";
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'][] = "Nama program maksimal 100 karakter.";
        }

        // Validasi deskripsi (required)
        if ($deskripsi === '') {
            $errors['deskripsi'][] = "Deskripsi program wajib diisi.";
        }

        // Task 02 & Task 03 (Pertemuan 12): Validasi & simpan file 'image' (required|image|max:2048)
        $uploadResult = ProgramImageHelper::validateAndStore($_FILES['image'] ?? null, true);
        if (!$uploadResult['ok']) {
            $errors['image'][] = $uploadResult['error'];
        }

        if (!empty($errors)) {
            if (!empty($uploadResult['path'])) {
                ProgramImageHelper::deleteStoredImage($uploadResult['path']);
            }
            http_response_code(422);
            echo json_encode([
                'message' => 'The given data was invalid.',
                'errors'  => $errors
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $newProgram = $model->createDatabaseProgram([
            'nama'      => $nama,
            'deskripsi' => $deskripsi,
            'image'     => $uploadResult['path'],
        ]);

        http_response_code(200);
        echo json_encode([
            'message' => 'Berhasil',
            'data'    => formatProgramPayload($newProgram)
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    /**
     * ==========================================================================
     * PUT / PATCH: Update Program + Opsional Ganti Gambar (Task 02 & Task 03 P12)
     * ==========================================================================
     */
    case 'PUT':
    case 'PATCH':
        if (empty($id)) {
            http_response_code(400);
            echo json_encode([
                'message' => 'ID Program wajib disertakan pada query parameter ?id={id} atau payload.'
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

        $nama      = trim($dataInput['nama'] ?? ($dataInput['name'] ?? ''));
        $deskripsi = trim($dataInput['deskripsi'] ?? ($dataInput['description'] ?? ''));
        $errors    = [];

        // Validasi nama (required|max:100)
        if ($nama === '') {
            $errors['nama'][] = "Nama program wajib diisi.";
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'][] = "Nama program maksimal 100 karakter.";
        }

        // Validasi deskripsi (required)
        if ($deskripsi === '') {
            $errors['deskripsi'][] = "Deskripsi program wajib diisi.";
        }

        // Gambar bersifat opsional saat update, namun jika diunggah tetap wajib valid (image|max:2048)
        $uploadResult = ProgramImageHelper::validateAndStore($_FILES['image'] ?? null, false);
        if (!$uploadResult['ok']) {
            $errors['image'][] = $uploadResult['error'];
        }

        if (!empty($errors)) {
            if (!empty($uploadResult['path'])) {
                ProgramImageHelper::deleteStoredImage($uploadResult['path']);
            }
            http_response_code(422);
            echo json_encode([
                'message' => 'The given data was invalid.',
                'errors'  => $errors
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $finalImagePath = $existing['image'] ?? null;
        if (!empty($uploadResult['path'])) {
            ProgramImageHelper::deleteStoredImage($finalImagePath);
            $finalImagePath = $uploadResult['path'];
        }

        $model->updateDatabaseProgram($id, [
            'nama'      => $nama,
            'deskripsi' => $deskripsi,
            'image'     => $finalImagePath,
        ]);

        $updatedProgram = $model->getDatabaseProgramById($id);

        http_response_code(200);
        echo json_encode([
            'message' => 'Berhasil diperbarui',
            'data'    => formatProgramPayload($updatedProgram)
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    /**
     * ==========================================================================
     * DELETE: Hapus Program dari Database & File Gambar di Storage
     * ==========================================================================
     */
    case 'DELETE':
        if (empty($id)) {
            http_response_code(400);
            echo json_encode([
                'message' => 'ID Program wajib disertakan untuk operasi DELETE (?id={id}).'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $existing = $model->getDatabaseProgramById($id);
        $deleted  = $model->deleteDatabaseProgram($id);
        if ($deleted) {
            ProgramImageHelper::deleteStoredImage($existing['image'] ?? null);
            http_response_code(200);
            echo json_encode([
                'message' => "Program #{$id} berhasil dihapus dari database dan storage."
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                'message' => "Program dengan ID #{$id} tidak ditemukan atau sudah terhapus."
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'message' => "Method {$method} tidak didukung oleh Program API."
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;
}
