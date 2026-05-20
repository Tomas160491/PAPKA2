<?php
class User
{
    public function __construct(private PDO $db) {}

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO users (login, password_hash, full_name, phone, email) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([
            $data['login'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['full_name'],
            $data['phone'],
            $data['email'],
        ]);
    }

    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}
