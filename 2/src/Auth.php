<?php
class Auth
{
    public static function attempt(string $login, string $password): bool
    {
        if ($login === 'Admin' && $password === 'KorokNET') { self::loginAdmin(); return true; }
        $user = (new User(Database::connect()))->findByLogin($login);
        if ($user && password_verify($password, $user['password_hash'])) { self::login($user); return true; }
        return false;
    }
    public static function login(array $user): void { $_SESSION['user'] = ['id'=>(int)$user['id'],'login'=>$user['login'],'full_name'=>$user['full_name'],'role'=>'user']; }
    public static function loginAdmin(): void { $_SESSION['user'] = ['id'=>0,'login'=>'Admin','full_name'=>'Администратор','role'=>'admin']; }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function requireUser(): void { if(!self::user()){ header('Location: login.php'); exit; } }
    public static function requireAdmin(): void { if(!self::user() || self::user()['role']!=='admin'){ header('Location: login.php'); exit; } }
    public static function logout(): void { $_SESSION=[]; session_destroy(); }
}
