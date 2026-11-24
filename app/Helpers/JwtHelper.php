<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - AUTH & JWT SECURITY
 * HELPER / SERVICE: JWT & AUTHENTICATION (app/Helpers/JwtHelper.php)
 * ==============================================================================
 * Fungsi:
 * 1. Base64Url Encoding & Decoding standar RFC 7519
 * 2. Generate JSON Web Token (HS256 - HMAC-SHA256)
 * 3. Verifikasi Keaslian & Masa Berlaku Token JWT
 * 4. Ekstraksi Bearer Token dari Header HTTP Authorization
 * 5. Verifikasi Kredensial Pengguna (Database / JSON Storage)
 * ==============================================================================
 */

namespace App\Helpers;

class JwtHelper
{
    /**
     * Kunci Rahasia (Secret Key) untuk tanda tangan digital HMAC-SHA256
     */
    private static string $secretKey = 'chileorent_jwt_secret_key_pertemuan_11_2026';

    /**
     * Encode data ke format Base64Url (URL-safe Base64 tanpa padding =)
     */
    public static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Decode data dari format Base64Url kembali ke string asli
     */
    public static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $padLen = 4 - $remainder;
            $data .= str_repeat('=', $padLen);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * ==========================================================================
     * TASK 01: GENERATE JWT TOKEN
     * ==========================================================================
     * Format JWT: {Header}.{Payload}.{Signature}
     * Header    : Algoritma HS256, Type JWT
     * Payload   : Klaim user (sub, email, role, iat, exp)
     * Signature : hash_hmac('sha256', header.payload, secretKey)
     */
    public static function generateToken(array $payload, int $expirySeconds = 3600, ?string $customSecret = null): string
    {
        $secret = $customSecret ?? self::$secretKey;

        // 1. JWT Header
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];
        $base64UrlHeader = self::base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));

        // 2. JWT Payload (Tambahkan Issued At & Expiration)
        $now = time();
        $defaultClaims = [
            'iat' => $now,
            'exp' => $now + $expirySeconds,
            'iss' => 'chileorent-auth-server'
        ];
        $mergedPayload = array_merge($defaultClaims, $payload);
        $base64UrlPayload = self::base64UrlEncode(json_encode($mergedPayload, JSON_UNESCAPED_SLASHES));

        // 3. JWT Signature (HMAC-SHA256)
        $signature = hash_hmac('sha256', "{$base64UrlHeader}.{$base64UrlPayload}", $secret, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        // 4. Gabungkan ketiga bagian dengan pemisah titik
        return "{$base64UrlHeader}.{$base64UrlPayload}.{$base64UrlSignature}";
    }

    /**
     * ==========================================================================
     * TASK 02: VERIFY JWT TOKEN
     * ==========================================================================
     * Memeriksa:
     * 1. Struktur token (harus terdiri dari 3 segmen: header.payload.signature)
     * 2. Header & algoritma (harus HS256)
     * 3. Validitas Signature (HMAC-SHA256 hash matching)
     * 4. Masa kedaluwarsa token (Claim 'exp' > waktu sekarang)
     *
     * @return array|null Mengembalikan payload jika valid, atau null jika invalid/expired
     */
    public static function verifyToken(?string $token, ?string $customSecret = null): ?array
    {
        if (empty($token) || !is_string($token)) {
            return null;
        }

        $parts = explode('.', trim($token));
        if (count($parts) !== 3) {
            return null;
        }

        [$headerB64, $payloadB64, $signatureB64] = $parts;
        $secret = $customSecret ?? self::$secretKey;

        // Verifikasi Header
        $headerJson = self::base64UrlDecode($headerB64);
        $header = json_decode($headerJson, true);
        if (!$header || ($header['alg'] ?? '') !== 'HS256') {
            return null;
        }

        // Verifikasi Signature
        $expectedSignature = hash_hmac('sha256', "{$headerB64}.{$payloadB64}", $secret, true);
        $expectedSignatureB64 = self::base64UrlEncode($expectedSignature);

        if (!hash_equals($expectedSignatureB64, $signatureB64)) {
            return null; // Token diubah / signature tidak cocok!
        }

        // Verifikasi Payload & Expiry
        $payloadJson = self::base64UrlDecode($payloadB64);
        $payload = json_decode($payloadJson, true);
        if (!is_array($payload)) {
            return null;
        }

        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return null; // Token sudah kedaluwarsa!
        }

        return $payload;
    }

    /**
     * Mengambil Bearer Token dari HTTP Request Headers
     */
    public static function getBearerToken(): ?string
    {
        $header = null;

        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $header = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        } elseif (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            foreach ($headers as $key => $val) {
                if (strcasecmp($key, 'Authorization') === 0) {
                    $header = $val;
                    break;
                }
            }
        }

        if (empty($header)) {
            return null;
        }

        // Format yang dicari: Bearer <token>
        if (preg_match('/Bearer\s+(\S+)/i', $header, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * ==========================================================================
     * TASK 01: VERIFIKASI PENGGUNA (VERIFY USER IN DATABASE)
     * ==========================================================================
     */
    public static function getUsers(): array
    {
        $filePath = __DIR__ . '/../../data/users.json';
        if (file_exists($filePath)) {
            $content = file_get_contents($filePath);
            $data = json_decode($content, true);
            if (is_array($data)) {
                return $data;
            }
        }

        // Fallback default users
        return [
            [
                'id'       => 1,
                'name'     => 'Mahasiswa Tester',
                'email'    => 'user@example.com',
                'password' => 'password',
                'role'     => 'user'
            ],
            [
                'id'       => 2,
                'name'     => 'Admin Chileorent',
                'email'    => 'admin@chileorent.com',
                'password' => 'password',
                'role'     => 'admin'
            ]
        ];
    }

    /**
     * Memeriksa kredensial login sesuai testing slide:
     * - Email benar & password benar -> success: true
     * - Password salah -> success: false, status: 'wrong_password'
     * - User tidak ditemukan -> success: false, status: 'not_found'
     */
    public static function authenticate(string $email, string $password): array
    {
        $users = self::getUsers();
        $targetUser = null;

        foreach ($users as $user) {
            if (strcasecmp($user['email'], trim($email)) === 0) {
                $targetUser = $user;
                break;
            }
        }

        // 1. Skenario: User tidak ditemukan
        if (!$targetUser) {
            return [
                'success' => false,
                'status'  => 'not_found',
                'message' => 'User tidak ditemukan.'
            ];
        }

        // 2. Skenario: Periksa Password
        $passwordMatches = ($password === $targetUser['password']) ||
            (password_verify($password, $targetUser['password']));

        if (!$passwordMatches) {
            return [
                'success' => false,
                'status'  => 'wrong_password',
                'message' => 'Password salah.'
            ];
        }

        // 3. Skenario: Email & Password Benar
        unset($targetUser['password']); // Keamanan: jangan sertakan password di return
        return [
            'success' => true,
            'status'  => 'ok',
            'message' => 'Autentikasi berhasil.',
            'user'    => $targetUser
        ];
    }
}
