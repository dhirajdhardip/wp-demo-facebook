<?php
$title = 'Feed | AuthBoard';
ob_start();
?>

<!-- Create Post Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <form method="POST" action="/post/create" enctype="multipart/form-data" id="createPostForm">
        <div class="flex gap-4">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
            </div>
            <div class="flex-1">
                <textarea 
                    name="content" 
                    rows="3" 
                    placeholder="What's on your mind, <?= htmlspecialchars($user['name']) ?>?" 
                    class="w-full border-0 focus:ring-0 resize-none text-gray-700 placeholder-gray-400"
                    required
                ></textarea>
                
                <div id="imagePreview" class="mt-2 hidden">
                    <img src="" alt="Preview" class="max-h-48 rounded-lg">
                    <button type="button" onclick="removeImage()" class="mt-2 text-sm text-red-600 hover:text-red-700">Remove image</button>
                </div>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                    <div class="flex gap-2">
                        <label for="postImage" class="cursor-pointer flex items-center gap-2 px-4 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-sm font-medium">Photo</span>
                        </label>
                        <input type="file" id="postImage" name="image" accept="image/*" class="hidden" onchange="previewImage(event)">
                    </div>
                    
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition shadow-sm">
                        Post
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Posts Feed -->
    <div class="lg:col-span-2 space-y-6">
        <?php if (empty($posts)): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No posts yet</h3>
                <p class="text-gray-500">Be the first to share something!</p>
            </div>
        <?php endif; ?>
        
        <?php foreach ($posts as $post): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition" data-post-id="<?= $post['id'] ?>">
            <!-- Post Header -->
            <div class="p-6 pb-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                            <?= strtoupper(substr($post['user_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($post['user_name']) ?></h3>
                            <p class="text-sm text-gray-500"><?= date('M j, Y \a\t g:i A', strtotime($post['created_at'])) ?></p>
                        </div>
                    </div>
                    
                    <?php if ($post['user_id'] !== $user['id']): ?>
                    <button 
                        onclick="toggleFollow(<?= $post['user_id'] ?>)"
                        class="follow-btn px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition"
                    >
                        Follow
                    </button>
                    <?php endif; ?>
                </div>
                
                <!-- Post Content -->
                <p class="text-gray-800 mb-4 leading-relaxed"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                
                <?php if ($post['image']): ?>
                <img src="<?= htmlspecialchars($post['image']) ?>" alt="Post image" class="w-full rounded-lg mb-4">
                <?php endif; ?>
                
                <!-- Post Stats -->
                <div class="flex items-center gap-6 text-sm text-gray-500 pb-4 border-b border-gray-200">
                    <span class="like-count"><?= $post['like_count'] ?> likes</span>
                    <span class="comment-count"><?= $post['comment_count'] ?> comments</span>
                </div>
                
                <!-- Post Actions -->
                <div class="flex items-center gap-2 pt-4">
                    <button 
                        onclick="toggleLike(<?= $post['id'] ?>)"
                        class="like-btn flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-50 transition <?= $post['user_liked'] ? 'text-red-600' : 'text-gray-600' ?>"
                    >
                        <svg class="w-5 h-5 <?= $post['user_liked'] ? 'fill-current' : '' ?>" fill="<?= $post['user_liked'] ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="font-medium"><?= $post['user_liked'] ? 'Liked' : 'Like' ?></span>
                    </button>
                    
                    <button 
                        onclick="toggleComments(<?= $post['id'] ?>)"
                        class="flex-1 flex items-center justify-center gap-2 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <span class="font-medium">Comment</span>
                    </button>
                </div>
            </div>
            
            <!-- Comments Section -->
            <div class="comments-section hidden bg-gray-50 border-t border-gray-200 p-6">
                <div class="comments-list space-y-4 mb-4">
                    <!-- Comments will be loaded here -->
                </div>
                
                <form onsubmit="addComment(event, <?= $post['id'] ?>)" class="flex gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <div class="flex-1 flex gap-2">
                        <input 
                            type="text" 
                            name="content" 
                            placeholder="Write a comment..." 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        >
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                            Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- User Profile Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-2xl mb-4">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($user['name']) ?></h3>
                <p class="text-sm text-gray-500 mb-4"><?= htmlspecialchars($user['email']) ?></p>
                
                <div class="flex justify-center gap-6 py-4 border-t border-b border-gray-200">
                    <div class="text-center">
                        <div class="font-bold text-gray-900">0</div>
                        <div class="text-xs text-gray-500">Posts</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold text-gray-900">0</div>
                        <div class="text-xs text-gray-500">Followers</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold text-gray-900">0</div>
                        <div class="text-xs text-gray-500">Following</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Suggested Users -->
        <?php if (!empty($suggestedUsers)): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Suggested for you</h3>
            <div class="space-y-4">
                <?php foreach ($suggestedUsers as $suggestedUser): ?>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                            <?= strtoupper(substr($suggestedUser['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($suggestedUser['name']) ?></p>
                            <p class="text-xs text-gray-500"><?= $suggestedUser['follower_count'] ?> followers</p>
                        </div>
                    </div>
                    <button 
                        onclick="toggleFollow(<?= $suggestedUser['id'] ?>)"
                        class="follow-btn text-sm font-medium text-blue-600 hover:text-blue-700"
                    >
                        Follow
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('imagePreview');
            preview.querySelector('img').src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    document.getElementById('postImage').value = '';
    document.getElementById('imagePreview').classList.add('hidden');
}

function toggleLike(postId) {
    fetch('/post/like', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'post_id=' + postId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const postEl = document.querySelector(`[data-post-id="${postId}"]`);
            const likeBtn = postEl.querySelector('.like-btn');
            const likeCount = postEl.querySelector('.like-count');
            const svg = likeBtn.querySelector('svg');
            const span = likeBtn.querySelector('span');
            
            if (data.isLiked) {
                likeBtn.classList.add('text-red-600');
                likeBtn.classList.remove('text-gray-600');
                svg.setAttribute('fill', 'currentColor');
                svg.classList.add('fill-current');
                span.textContent = 'Liked';
            } else {
                likeBtn.classList.remove('text-red-600');
                likeBtn.classList.add('text-gray-600');
                svg.setAttribute('fill', 'none');
                svg.classList.remove('fill-current');
                span.textContent = 'Like';
            }
            
            likeCount.textContent = data.likeCount + ' likes';
        }
    });
}

function toggleComments(postId) {
    const postEl = document.querySelector(`[data-post-id="${postId}"]`);
    const commentsSection = postEl.querySelector('.comments-section');
    
    if (commentsSection.classList.contains('hidden')) {
        commentsSection.classList.remove('hidden');
        loadComments(postId);
    } else {
        commentsSection.classList.add('hidden');
    }
}

function loadComments(postId) {
    fetch('/post/comments?post_id=' + postId, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const postEl = document.querySelector(`[data-post-id="${postId}"]`);
            const commentsList = postEl.querySelector('.comments-list');
            
            if (data.comments.length === 0) {
                commentsList.innerHTML = '<p class="text-gray-500 text-sm text-center py-4">No comments yet. Be the first to comment!</p>';
            } else {
                commentsList.innerHTML = data.comments.map(comment => `
                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm flex-shrink-0">
                            ${comment.user_name.charAt(0).toUpperCase()}
                        </div>
                        <div class="flex-1">
                            <div class="bg-white rounded-lg px-4 py-2 border border-gray-200">
                                <p class="font-medium text-gray-900 text-sm">${escapeHtml(comment.user_name)}</p>
                                <p class="text-gray-700 text-sm">${escapeHtml(comment.content)}</p>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 ml-4">${formatDate(comment.created_at)}</p>
                        </div>
                    </div>
                `).join('');
            }
        }
    });
}

function addComment(event, postId) {
    event.preventDefault();
    const form = event.target;
    const content = form.content.value;
    
    fetch('/post/comment', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'post_id=' + postId + '&content=' + encodeURIComponent(content)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            form.reset();
            loadComments(postId);
            
            const postEl = document.querySelector(`[data-post-id="${postId}"]`);
            const commentCount = postEl.querySelector('.comment-count');
            commentCount.textContent = data.commentCount + ' comments';
        }
    });
}

function toggleFollow(userId) {
    fetch('/user/follow', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'following_id=' + userId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Refresh page to update follow status
            location.reload();
        }
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    
    if (diff < 60) return 'Just now';
    if (diff < 3600) return Math.floor(diff / 60) + ' minutes ago';
    if (diff < 86400) return Math.floor(diff / 3600) + ' hours ago';
    return Math.floor(diff / 86400) + ' days ago';
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>