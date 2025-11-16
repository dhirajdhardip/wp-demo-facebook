<?php
namespace App\Models;

use PDO;

class Like {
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

    public static function toggle(int $userId, int $postId): bool {
        $pdo = self::connect();
        
        // Check if like exists
        $stmt = $pdo->prepare('SELECT id FROM likes WHERE user_id = ? AND post_id = ?');
        $stmt->execute([$userId, $postId]);
        
        if ($stmt->fetch()) {
            // Unlike
            $stmt = $pdo->prepare('DELETE FROM likes WHERE user_id = ? AND post_id = ?');
            return $stmt->execute([$userId, $postId]);
        } else {
            // Like
            $stmt = $pdo->prepare('INSERT INTO likes (user_id, post_id) VALUES (?, ?)');
            return $stmt->execute([$userId, $postId]);
        }
    }

    public static function getLikeCount(int $postId): int {
        $stmt = self::connect()->prepare('SELECT COUNT(*) as count FROM likes WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int)$stmt->fetch()['count'];
    }

    public static function isLikedByUser(int $userId, int $postId): bool {
        $stmt = self::connect()->prepare('SELECT id FROM likes WHERE user_id = ? AND post_id = ? LIMIT 1');
        $stmt->execute([$userId, $postId]);
        return (bool)$stmt->fetch();
    }
}