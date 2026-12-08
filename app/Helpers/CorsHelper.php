<?php
/**
 * ==============================================================================
 * SPRINT 11: HELPER CORS (app/Helpers/CorsHelper.php)
 * ==============================================================================
 * Membaca konfigurasi dari config/cors.php dan menerapkan header CORS resmi
 * (termasuk menangani Preflight OPTIONS request) untuk endpoint PHP API
 * agar frontend di http://localhost:3000 dapat memanggil http://localhost:8000.
 * ==============================================================================
 */

namespace App\Helpers;

class CorsHelper
{
    /**
     * Memuat konfigurasi CORS dari config/cors.php
     */
    public static function getConfig(): array
    {
        $configPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'cors.php';
        if (file_exists($configPath)) {
            $loaded = require $configPath;
            if (is_array($loaded)) {
                return $loaded;
            }
        }

        return [
            'allowed_origins' => ['http://localhost:3000'],
            'allowed_methods' => ['*'],
            'allowed_headers' => ['*'],
            'max_age'         => 86400,
        ];
    }

    /**
     * Memeriksa apakah origin request diizinkan oleh config/cors.php
     */
    public static function isOriginAllowed(?string $origin, array $config): bool
    {
        if (empty($origin)) {
            return false;
        }

        $allowed = $config['allowed_origins'] ?? [];
        if (in_array('*', $allowed, true) || in_array($origin, $allowed, true)) {
            return true;
        }

        foreach ($config['allowed_origins_patterns'] ?? [] as $pattern) {
            if (@preg_match($pattern, $origin) === 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * Menerapkan header CORS dan menghentikan eksekusi dengan HTTP 200 bila preflight OPTIONS.
     */
    public static function handle(): void
    {
        $config = self::getConfig();
        $origin = $_SERVER['HTTP_ORIGIN'] ?? null;

        if (!headers_sent()) {
            if (self::isOriginAllowed($origin, $config)) {
                header("Access-Control-Allow-Origin: {$origin}");
                header('Vary: Origin');
            } elseif (in_array('*', $config['allowed_origins'] ?? [], true)) {
                header('Access-Control-Allow-Origin: *');
            }

            $methods = $config['allowed_methods'] ?? ['*'];
            $methodsHeader = in_array('*', $methods, true)
                ? 'GET, POST, PUT, PATCH, DELETE, OPTIONS'
                : implode(', ', $methods);
            header("Access-Control-Allow-Methods: {$methodsHeader}");

            $headers = $config['allowed_headers'] ?? ['*'];
            $headersHeader = in_array('*', $headers, true)
                ? 'Content-Type, Authorization, X-Requested-With, Accept, Origin'
                : implode(', ', $headers);
            header("Access-Control-Allow-Headers: {$headersHeader}");

            $maxAge = (int) ($config['max_age'] ?? 86400);
            header("Access-Control-Max-Age: {$maxAge}");
        }

        // Tangani browser CORS preflight OPTIONS sebelum middleware JWT berjalan
        if (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
