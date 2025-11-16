<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use App\Models\Follow;

class FeedController extends Controller {
    
    private function requireAuth() {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }
        return $user;
    }

    public function index() {
        $user = $this->requireAuth();
        
        $posts = Post::getAllWithUserInfo($user['id']);
        $suggestedUsers = Follow::getSuggestedUsers($user['id'], 5);
        
        $this->view('feed.php', [
            'user' => $user,
            'posts' => $posts,
            'suggestedUsers' => $suggestedUsers
        ]);
    }

    public function createPost() {
        $user = $this->requireAuth();
        
        $content = trim($_POST['content'] ?? '');
        
        if (empty($content)) {
            header('Location: /feed?error=empty');
            exit;
        }

        $imagePath = null;
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/posts/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $uploadPath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $imagePath = '/uploads/posts/' . $filename;
            }
        }

        Post::create($user['id'], $content, $imagePath);
        
        header('Location: /feed?success=posted');
        exit;
    }

    public function toggleLike() {
        $user = $this->requireAuth();
        
        $postId = (int)($_POST['post_id'] ?? 0);
        
        if ($postId > 0) {
            Like::toggle($user['id'], $postId);
        }
        
        // Return JSON for AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'likeCount' => Like::getLikeCount($postId),
                'isLiked' => Like::isLikedByUser($user['id'], $postId)
            ]);
            exit;
        }
        
        header('Location: /feed');
        exit;
    }

    public function addComment() {
        $user = $this->requireAuth();
        
        $postId = (int)($_POST['post_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');
        
        if ($postId > 0 && !empty($content)) {
            Comment::create($user['id'], $postId, $content);
        }
        
        // Return JSON for AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            $comments = Comment::getByPostId($postId);
            echo json_encode([
                'success' => true,
                'comments' => $comments,
                'commentCount' => count($comments)
            ]);
            exit;
        }
        
        header('Location: /feed');
        exit;
    }

    public function toggleFollow() {
        $user = $this->requireAuth();
        
        $followingId = (int)($_POST['following_id'] ?? 0);
        
        if ($followingId > 0) {
            Follow::toggle($user['id'], $followingId);
        }
        
        // Return JSON for AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'isFollowing' => Follow::isFollowing($user['id'], $followingId),
                'followerCount' => Follow::getFollowerCount($followingId)
            ]);
            exit;
        }
        
        header('Location: /feed');
        exit;
    }

    public function getComments() {
        $user = $this->requireAuth();
        
        $postId = (int)($_GET['post_id'] ?? 0);
        
        if ($postId > 0) {
            $comments = Comment::getByPostId($postId);
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'comments' => $comments]);
            exit;
        }
        
        header('Content-Type: application/json');
        echo json_encode(['success' => false]);
        exit;
    }
}