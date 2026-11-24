<?php
/**
 * ==============================================================================
 * PERTEMUAN 11: WEB PROGRAMMING - MODEL / SERVICE JWT
 * ==============================================================================
 * Wrapper Model / Service untuk JWT & User Authentication
 * ==============================================================================
 */

require_once __DIR__ . '/../app/Helpers/JwtHelper.php';
use App\Helpers\JwtHelper;

class JwtService
{
    public static function generateToken(array $payload, int $expiry = 3600): string
    {
        return JwtHelper::generateToken($payload, $expiry);
    }

    public static function verifyToken(?string $token): ?array
    {
        return JwtHelper::verifyToken($token);
    }

    public static function getBearerToken(): ?string
    {
        return JwtHelper::getBearerToken();
    }

    public static function authenticate(string $email, string $password): array
    {
        return JwtHelper::authenticate($email, $password);
    }

    public static function getUsers(): array
    {
        return JwtHelper::getUsers();
    }
}
