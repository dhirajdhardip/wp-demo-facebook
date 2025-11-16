<?php
namespace App\Models;

use PDO;

class Comment {
    private static function connect(): PDO {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $db = getenv('DB_NAME') ?: 'authboard';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    }

    public static function create(int $userId, int $postId, string $content): int {
        $stmt = self::connect()->prepare('INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $postId, $content]);
        return (int)self::connect()->lastInsertId();
    }

    public static function getByPostId(int $postId): array {
        $sql = "
            SELECT c.id, c.user_id, c.post_id, c.content, c.created_at,
                   u.name as user_name, u.profile_image
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ?
            ORDER BY c.created_at ASC
        ";
        $stmt = self::connect()->prepare($sql);
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public static function delete(int $commentId, int $userId): bool {
        $stmt = self::connect()->prepare('DELETE FROM comments WHERE id = ? AND user_id = ?');
        return $stmt->execute([$commentId, $userId]);
    }

    public static function getCommentCount(int $postId): int {
        $stmt = self::connect()->prepare('SELECT COUNT(*) as count FROM comments WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int)$stmt->fetch()['count'];
    }
}