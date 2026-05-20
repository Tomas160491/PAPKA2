<?php
class Review
{
    public function __construct(private PDO $db) {}

    public function create(int $userId, ?int $applicationId, int $rating, string $text): bool
    {
        $stmt = $this->db->prepare('INSERT INTO reviews (user_id, application_id, rating, text) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$userId, $applicationId ?: null, $rating, $text]);
    }
}
