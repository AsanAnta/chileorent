<?php
/**
 * ==============================================================================
 * ROUTER UNTUK PHP BUILT-IN SERVER (php -S localhost:8000 router.php)
 * ==============================================================================
 * Mengarahkan URL bersih RESTful API (/api/login, /api/programs, /api/programs/{id})
 * ke index.php (seperti server.php / .htaccess di Laravel), sembari tetap melayani
 * file statis (.html, .js, .css, storage/programs/*) secara langsung.
 *
 * Jika dijalankan di port 3000 (frontend), akses "/" otomatis membuka programs.html.
 * ==============================================================================
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$host = $_SERVER['HTTP_HOST'] ?? '';

if ($path === '/' && str_contains($host, ':3000')) {
    header('Content-Type: text/html; charset=UTF-8');
    readfile(__DIR__ . '/programs.html');
    return true;
}

$fullPath = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $path);

// Layani file statis atau file PHP eksisting secara langsung (kecuali folder root)
if ($path !== '/' && is_file($fullPath)) {
    return false;
}

// Teruskan semua route lain (termasuk /api/login, /api/programs, /api/programs/{id}) ke Front Controller
require __DIR__ . '/index.php';
