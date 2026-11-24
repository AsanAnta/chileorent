<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - STANDALONE JWT LOGIN RUNNER
 * TASK 01: IMPLEMENT JWT LOGIN (api/login.php)
 * ==============================================================================
 * Endpoint: POST /api/login.php (atau index.php?api=login)
 * Request Body:
 * {
 *   "email": "user@example.com",
 *   "password": "password"
 * }
 * Response 200 OK:
 * {
 *   "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
 *   "token_type": "bearer"
 * }
 * Response 401 Unauthorized:
 * {
 *   "message": "Password salah." atau "User tidak ditemukan."
 * }
 * ==============================================================================
 */

if (!headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
}

// Handle preflight OPTIONS request
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../app/Helpers/JwtHelper.php';
use App\Helpers\JwtHelper;

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Jika method GET, tampilkan petunjuk endpoint dan akun testing
if ($method === 'GET') {
    http_response_code(200);
    echo json_encode([
        'service'     => 'Chileorent JWT Authentication Service (Pertemuan 11)',
        'endpoint'    => 'POST /api/login.php',
        'description' => 'Kirimkan email dan password untuk mendapatkan access_token JWT.',
        'test_credentials' => [
            [
                'email'    => 'user@example.com',
                'password' => 'password',
                'role'     => 'Mahasiswa Tester (Sesuai Slide)'
            ],
            [
                'email'    => 'admin@chileorent.com',
                'password' => 'password',
                'role'     => 'Admin Chileorent'
            ]
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === 'POST') {
    // Tangkap data input (JSON raw body atau $_POST form-data)
    $rawInput = file_get_contents('php://input');
    $jsonInput = json_decode($rawInput, true);
    $dataInput = is_array($jsonInput) ? $jsonInput : $_POST;

    $email    = trim($dataInput['email'] ?? '');
    $password = (string)($dataInput['password'] ?? '');

    // Validasi kelengkapan form
    if ($email === '' || $password === '') {
        http_response_code(400);
        echo json_encode([
            'message' => 'Email dan password wajib diisi.'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // TASK 01: Verifikasi User di Database
    $auth = JwtHelper::authenticate($email, $password);

    if (!$auth['success']) {
        // Jika password salah atau user tidak ditemukan
        http_response_code(401);
        echo json_encode([
            'message' => $auth['message'],
            'status'  => $auth['status']
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    $user = $auth['user'];

    // TASK 01: Generate JWT Token (HS256)
    $token = JwtHelper::generateToken([
        'sub'   => $user['id'],
        'email' => $user['email'],
        'name'  => $user['name'],
        'role'  => $user['role'] ?? 'user'
    ], 3600); // 1 jam masa aktif

    // TASK 01: Kembalikan JSON Response persis format slide
    http_response_code(200);
    echo json_encode([
        'access_token' => $token,
        'token_type'   => 'bearer',
        'user'         => $user
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Method selain GET/POST tidak diizinkan
http_response_code(405);
echo json_encode([
    'message' => 'Method Not Allowed. Gunakan POST untuk login.'
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
