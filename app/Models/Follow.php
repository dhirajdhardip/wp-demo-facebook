<?php
namespace App\Models;

use PDO;

class Follow {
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

    public static function toggle(int $followerId, int $followingId): bool {
        if ($followerId === $followingId) {
            return false; // Can't follow yourself
        }

        $pdo = self::connect();
        
        // Check if follow exists
        $stmt = $pdo->prepare('SELECT id FROM follows WHERE follower_id = ? AND following_id = ?');
        $stmt->execute([$followerId, $followingId]);
        
        if ($stmt->fetch()) {
            // Unfollow
            $stmt = $pdo->prepare('DELETE FROM follows WHERE follower_id = ? AND following_id = ?');
            return $stmt->execute([$followerId, $followingId]);
        } else {
            // Follow
            $stmt = $pdo->prepare('INSERT INTO follows (follower_id, following_id) VALUES (?, ?)');
            return $stmt->execute([$followerId, $followingId]);
        }
    }

    public static function isFollowing(int $followerId, int $followingId): bool {
        $stmt = self::connect()->prepare('SELECT id FROM follows WHERE follower_id = ? AND following_id = ? LIMIT 1');
        $stmt->execute([$followerId, $followingId]);
        return (bool)$stmt->fetch();
    }

    public static function getFollowerCount(int $userId): int {
        $stmt = self::connect()->prepare('SELECT COUNT(*) as count FROM follows WHERE following_id = ?');
        $stmt->execute([$userId]);
        return (int)$stmt->fetch()['count'];
    }

    public static function getFollowingCount(int $userId): int {
        $stmt = self::connect()->prepare('SELECT COUNT(*) as count FROM follows WHERE follower_id = ?');
        $stmt->execute([$userId]);
        return (int)$stmt->fetch()['count'];
    }

    public static function getSuggestedUsers(int $currentUserId, int $limit = 5): array {
        $sql = "
            SELECT u.id, u.name, u.profile_image,
                   COUNT(DISTINCT f.id) as follower_count
            FROM users u
            LEFT JOIN follows f ON u.id = f.following_id
            WHERE u.id != ? 
            AND u.id NOT IN (
                SELECT following_id FROM follows WHERE follower_id = ?
            )
            GROUP BY u.id, u.name, u.profile_image
            ORDER BY follower_count DESC
            LIMIT " . (int)$limit . "
        ";
        $stmt = self::connect()->prepare($sql);
        $stmt->execute([$currentUserId, $currentUserId]);
        return $stmt->fetchAll();
    }
}