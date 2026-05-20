<?php
class Auth
{
    public static function login(array $user): void
    {
        $_SESSION['user'] = ['id' => $user['id'], 'login' => $user['login'], 'full_name' => $user['full_name'], 'role' => 'user'];
    }

    public static function loginAdmin(): void
    {
        $_SESSION['user'] = ['id' => 0, 'login' => 'Admin', 'full_name' => 'Администратор', 'role' => 'admin'];
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function requireUser(): void
    {
        if (!self::user()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        if (!self::user() || self::user()['role'] !== 'admin') {
            header('Location: login.php');
            exit;
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
