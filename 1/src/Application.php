<?php
class Application
{
    public function __construct(private PDO $db) {}

    public function create(int $userId, array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO applications (user_id, course_name, desired_start_date, payment_method) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$userId, $data['course_name'], $data['desired_start_date'], $data['payment_method']]);
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function all(?string $status = null): array
    {
        if ($status) {
            $stmt = $this->db->prepare('SELECT a.*, u.full_name, u.phone, u.email FROM applications a JOIN users u ON u.id = a.user_id WHERE a.status = ? ORDER BY a.created_at DESC');
            $stmt->execute([$status]);
        } else {
            $stmt = $this->db->query('SELECT a.*, u.full_name, u.phone, u.email FROM applications a JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC');
        }
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['Новая', 'Идет обучение', 'Обучение завершено'];
        if (!in_array($status, $allowed, true)) return false;
        $stmt = $this->db->prepare('UPDATE applications SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }
}
