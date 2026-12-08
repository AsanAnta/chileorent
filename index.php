<?php
/**
 * ==============================================================================
 * PERTEMUAN 7: WEB PROGRAMMING - MODEL VIEW CONTROLLER (MVC)
 * ==============================================================================
 * File        : index.php (Front Controller & Router)
 * Tema        : Chileorent - Marketplace Sewa & Solusi Alih Fungsi Kostum Cosplay
 *
 * Capaian Praktikum Pertemuan 7:
 * - Task 01: Design the MVC Structure
 *   [x] Model ditentukan      : Model/Chileorent.php
 *   [x] View ditentukan       : View/chileorent-page.php
 *   [x] Controller ditentukan : Controller/ChileorentController.php
 *   [x] Tanggung jawab masing-masing jelas:
 *       - Model      : Mengelola data kostum, profil, dan aturan bisnis platform.
 *       - View       : Menampilkan antarmuka pengguna (HTML/UI responsif).
 *       - Controller : Menangani request pengguna, memanggil model, dan mengirim data ke view.
 *
 * - Task 02: Build the Controller (REQUEST -> CONTROLLER)
 *   [x] Controller berjalan
 *   [x] Request diterima (GET/POST params)
 *   [x] Method dapat dijalankan: index(), show(), process()
 *   [x] Model dapat dipanggil
 *   [x] View dapat ditampilkan
 *
 * - Task 03: Connect Model, Controller & View (MODEL -> CONTROLLER -> VIEW)
 *   [x] Data berasal dari Model
 *   [x] Controller memproses data
 *   [x] Data dikirim ke View
 *   [x] View menampilkan data
 *   [x] Tidak ada error
 * ==============================================================================
 */

// 1. Memuat Komponen Model & Controller
require_once __DIR__ . '/Model/Chileorent.php';
require_once __DIR__ . '/Controller/ChileorentController.php';

// 2. Request Handling: Menangkap Parameter Request dari Pengguna
// Dukungan Clean RESTful URL (/api/login, /api/programs, /api/programs/{id}) untuk Sprint 11
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$trimmedPath = trim($requestPath, '/');

if ($trimmedPath === 'api/login') {
    require __DIR__ . '/api/login.php';
    exit;
}
if ($trimmedPath === 'api/programs') {
    require __DIR__ . '/api/programs.php';
    exit;
}
if (preg_match('#^api/programs/([^/]+)$#', $trimmedPath, $matches)) {
    $_GET['id'] = $matches[1];
    require __DIR__ . '/api/programs.php';
    exit;
}

// Dukungan Route API via Query Parameter (Pertemuan 10 & 11)
if (isset($_GET['api'])) {
    if ($_GET['api'] === 'login') {
        require __DIR__ . '/api/login.php';
        exit;
    }
    if ($_GET['api'] === 'programs') {
        require __DIR__ . '/api/programs.php';
        exit;
    }
}

$action = strtolower($_GET['action'] ?? 'index');
$id     = $_GET['id'] ?? null;

// 3. Router: Menginisialisasi Controller
$controller = new ChileorentController();

// 4. Dispatcher: Menjalankan Method Controller Sesuai Request
switch ($action) {
    // Pertemuan 11: JWT Login Endpoint (Task 01)
    case 'api_login':
        require __DIR__ . '/api/login.php';
        exit;

    // Pertemuan 10 & 11: Protected RESTful Program API Endpoint (Task 02)
    case 'api_programs':
        require __DIR__ . '/api/programs.php';
        exit;

    // Pertemuan 9 & 10: CRUD Program Management
    case 'crud':
        $controller->crudIndex();
        break;

    case 'create':
        $controller->crudCreate();
        break;

    case 'store':
        $controller->crudStore();
        break;

    case 'edit':
        $controller->crudEdit($id);
        break;

    case 'update':
        $controller->crudUpdate($id);
        break;

    case 'destroy':
        $controller->crudDestroy($id);
        break;

    // Pertemuan 7: Native MVC Actions
    case 'show':
        $controller->show($id);
        break;

    case 'process':
        $controller->process();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}
