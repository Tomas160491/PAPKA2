<?php
class Review
{
    public function __construct(private PDO $db) {}
    public function create(int $userId, ?int $applicationId, string $text, int $rating = 5): bool
    {
        $stmt=$this->db->prepare('INSERT INTO reviews (user_id, application_id, rating, text) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$userId, $applicationId ?: null, $rating, $text]);
    }
    public function forUser(int $userId): array
    {
        $stmt=$this->db->prepare('SELECT r.*, a.course_name FROM reviews r LEFT JOIN applications a ON a.id = r.application_id WHERE r.user_id = ? ORDER BY r.created_at DESC');
        $stmt->execute([$userId]); return $stmt->fetchAll();
    }
}
