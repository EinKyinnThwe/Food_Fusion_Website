<?php
session_start();
require_once 'include/config.php';

$user = null;
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if ($userId) {
    try {
        $stmt = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            session_destroy();
            header("Location: login.php?error=User+not+found");
            exit;
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("
        SELECT cp.id, cp.title, cp.description, cp.image_url, cp.created_at, u.first_name, u.last_name 
        FROM community_posts cp 
        JOIN users u ON cp.userid = u.id 
        ORDER BY cp.created_at DESC
    ");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $post_comments = [];
    foreach ($posts as $post) {
        $stmt = $pdo->prepare("
            SELECT c.id, c.comment, c.created_at, u.first_name, u.last_name 
            FROM comments c 
            JOIN users u ON c.userid = u.id 
            WHERE c.postid = ? 
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$post['id']]);
        $post_comments[$post['id']] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch like status for posts (only for logged-in users)
    $post_likes = [];
    foreach ($posts as $post) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
        $stmt->execute([$post['id']]);
        $post_likes[$post['id']] = $stmt->fetchColumn();

        if ($userId) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ? AND user_id = ?");
            $stmt->execute([$post['id'], $userId]);
            $post_likes[$post['id'] . '_liked'] = $stmt->fetchColumn() > 0;
        } else {
            $post_likes[$post['id'] . '_liked'] = false; // Default to not liked for unauthenticated users
        }
    }
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Community Cookbook</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#E63946',
                        secondary: '#1D3557',
                        olive: '#7A9E7E',
                        beige: '#F1FAEE',
                        golden: '#F4A261',
                        charcoal: '#1D3557',
                        softwhite: '#FFFFFF',
                        lightgray: '#E5E5E5'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .post-content img {
            max-height: 400px;
            object-fit: cover;
            width: 100%;
        }
        .comment-input:focus {
            outline: none;
        }
    </style>
</head>

<body class="bg-[#FAFAFA] min-h-screen">
    <?php include("include/header.php"); ?>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <header class="text-center mb-12 mt-12">
            <h1 class="text-4xl font-bold text-primary mb-3">Community Cookbook – Share, Inspire, Connect</h1>
            <p class="text-gray-600">Post your cooking experiences or recipes, and join the conversation!</p>
        </header>

        <!-- Error/Success Messages -->
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <!-- Post Form (only for logged-in users) -->
        <?php if ($userId): ?>
            <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                <form id="post-form" class="space-y-4">
                    <div>
                        <input type="text" name="title" placeholder="Title of your recipe" class="w-full px-4 py-2 text-gray-700 border border-gray-200 rounded focus:border-primary focus:outline-none" required>
                    </div>
                    <div>
                        <textarea name="description" placeholder="Share your recipe or cooking experience..." class="w-full px-4 py-2 text-gray-700 border border-gray-200 rounded focus:border-primary focus:outline-none min-h-[120px]" required></textarea>
                    </div>
                    <div id="image-preview" class="hidden relative mb-4">
                        <img src="" alt="Preview" class="max-h-[400px] rounded-lg object-contain">
                        <button type="button" id="remove-image" class="absolute top-2 right-2 w-8 h-8 bg-black bg-opacity-50 rounded-full text-white flex items-center justify-center hover:bg-opacity-70">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="file" name="image" id="image-input" accept="image/*" class="hidden">
                        <button type="button" id="add-photo-btn" class="flex items-center gap-2 px-4 py-2 text-gray-600 border border-gray-200 rounded-button hover:bg-gray-50">
                            <i class="ri-image-line"></i>
                            Add Photo
                        </button>
                        <button type="submit" class="px-6 py-2 text-white bg-secondary rounded-button hover:bg-opacity-90">Post</button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-lg shadow-sm p-6 mb-8 text-center">
                <p class="text-gray-600">Please <a href="login.php" class="text-primary underline">log in</a> to share your recipes and join the conversation!</p>
            </div>
        <?php endif; ?>

        <!-- Posts -->
        <div id="posts-container" class="space-y-6">
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="bg-white rounded-lg shadow-sm overflow-hidden" data-postid="<?php echo $post['id']; ?>">
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                    <i class="ri-user-line text-gray-400"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-primary"><?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo date('g:i A', strtotime($post['created_at'] . ' -2 hours')); ?> (<?php echo date('F j, Y', strtotime($post['created_at'])); ?>)</p>
                                </div>
                            </div>
                            <h2 class="text-xl font-semibold mb-3"><?php echo htmlspecialchars($post['title']); ?></h2>
                            <div class="post-content">
                                <p class="text-gray-700 mb-4"><?php echo htmlspecialchars($post['description']); ?></p>
                                <?php if ($post['image_url']): ?>
                                    <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="rounded-lg mb-4">
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-4">
                                <button class="flex items-center gap-2 text-gray-500 hover:text-secondary like-btn" data-postid="<?php echo $post['id']; ?>">
                                    <i class="ri-heart-<?php echo $post_likes[$post['id'] . '_liked'] ? 'fill text-secondary' : 'line'; ?>"></i>
                                    <span class="like-count"><?php echo $post_likes[$post['id']]; ?></span>
                                </button>
                                <button class="flex items-center gap-2 text-gray-500 hover:text-secondary comment-btn" data-postid="<?php echo $post['id']; ?>">
                                    <i class="ri-message-2-line"></i>
                                    <span class="comment-count"><?php echo count($post_comments[$post['id']]); ?> comments</span>
                                </button>
                            </div>
                        </div>
                        <div class="border-t hidden comments-wrapper" data-postid="<?php echo $post['id']; ?>">
                            <div class="p-6">
                                <div class="comments-section" data-postid="<?php echo $post['id']; ?>">
                                    <?php if (!empty($post_comments[$post['id']])): ?>
                                        <?php foreach ($post_comments[$post['id']] as $comment): ?>
                                            <div class="flex gap-4 mb-6" data-commentid="<?php echo $comment['id']; ?>">
                                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                                                    <i class="ri-user-line text-gray-400"></i>
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-baseline gap-2 mb-1">
                                                        <h4 class="font-medium text-primary"><?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?></h4>
                                                        <span class="text-sm text-gray-500"><?php echo date('g:i A', strtotime($comment['created_at'] . ' -2 hours')); ?> (<?php echo date('F j, Y', strtotime($comment['created_at'])); ?>)</span>
                                                    </div>
                                                    <p class="text-gray-700"><?php echo htmlspecialchars($comment['comment']); ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <form class="flex gap-4 comment-form" data-postid="<?php echo $post['id']; ?>">
                                    <input type="hidden" name="postid" value="<?php echo $post['id']; ?>">
                                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                                        <i class="ri-user-line text-gray-400"></i>
                                    </div>
                                    <div class="flex-1 flex gap-2">
                                        <input type="text" name="comment" placeholder="Add a comment..." class="comment-input flex-1 px-4 py-2 text-gray-700 bg-gray-50 rounded-full" required>
                                        <button type="submit" class="px-4 py-2 text-white bg-secondary rounded-button hover:bg-opacity-90 whitespace-nowrap">Post</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-gray-500">No posts available.</p>
            <?php endif; ?>
        </div>
    </div>

    <script id="mobile-menu-script">
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    const icon = mobileMenuButton.querySelector('i');
                    icon.className = mobileMenu.classList.contains('hidden') ? 'ri-menu-line ri-lg' : 'ri-close-line ri-lg';
                });
            }
        });
    </script>

    <script id="interaction-handler">
        document.addEventListener('DOMContentLoaded', function() {
            const postsContainer = document.getElementById('posts-container');

            // Toggle comments visibility
            postsContainer.addEventListener('click', function(e) {
                if (e.target.closest('.comment-btn')) {
                    const button = e.target.closest('.comment-btn');
                    const postId = button.dataset.postid;
                    const commentsWrapper = document.querySelector(`.comments-wrapper[data-postid="${postId}"]`);
                    commentsWrapper.classList.toggle('hidden');
                }
            });

            // Like button handling for posts
            postsContainer.addEventListener('click', function(e) {
                if (e.target.closest('.like-btn')) {
                    const button = e.target.closest('.like-btn');
                    const postId = button.dataset.postid;
                    fetch('like_post.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'post_id=' + encodeURIComponent(postId)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const countSpan = button.querySelector('.like-count');
                            countSpan.textContent = data.likes;
                            const icon = button.querySelector('i');
                            icon.classList.toggle('ri-heart-line', !data.liked);
                            icon.classList.toggle('ri-heart-fill', data.liked);
                            icon.classList.toggle('text-secondary', data.liked);
                        } else {
                            showMessage(data.error || 'Failed to like post', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showMessage('Error liking post', 'error');
                    });
                }
            });

            // Handle comment submission
            postsContainer.addEventListener('submit', function(e) {
                if (e.target.matches('.comment-form')) {
                    e.preventDefault();
                    const form = e.target;
                    const postId = form.dataset.postid;
                    const commentInput = form.querySelector('.comment-input');
                    const commentText = commentInput.value.trim();
                    if (commentText) {
                        const formData = new FormData(form);
                        fetch('add_comment.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const comment = data.comment;
                                const commentsSection = form.previousElementSibling;
                                const newComment = document.createElement('div');
                                newComment.className = 'flex gap-4 mb-6';
                                newComment.dataset.commentid = comment.id;
                                newComment.innerHTML = `
                                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                                        <i class="ri-user-line text-gray-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-baseline gap-2 mb-1">
                                            <h4 class="font-medium text-primary">${comment.first_name} ${comment.last_name}</h4>
                                            <span class="text-sm text-gray-500">${new Date(comment.created_at).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' })} (${new Date(comment.created_at).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })})</span>
                                        </div>
                                        <p class="text-gray-700">${comment.comment}</p>
                                    </div>
                                `;
                                commentsSection.prepend(newComment);
                                commentInput.value = '';
                                const commentCountSpan = form.closest('article').querySelector('.comment-count');
                                const currentCount = parseInt(commentCountSpan.textContent) || 0;
                                commentCountSpan.textContent = `${currentCount + 1} comments`;
                                showMessage('Comment added successfully!', 'success');
                            } else {
                                showMessage(data.error || 'Failed to add comment', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showMessage('Error adding comment', 'error');
                        });
                    }
                }
            });

            // Show success/error messages
            function showMessage(message, type) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `border px-4 py-3 rounded mb-4 ${
                    type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'
                }`;
                messageDiv.textContent = message;
                document.querySelector('.max-w-4xl').insertBefore(messageDiv, document.querySelector('.bg-white.rounded-lg.shadow-sm.p-6.mb-8') || postsContainer);
                setTimeout(() => messageDiv.remove(), 3000);
            }

            // Handle post submission only if logged in
            <?php if ($userId): ?>
                const addPhotoBtn = document.getElementById('add-photo-btn');
                const imageInput = document.getElementById('image-input');
                const imagePreview = document.getElementById('image-preview');
                const previewImg = imagePreview.querySelector('img');
                const removeImageBtn = document.getElementById('remove-image');
                const postForm = document.getElementById('post-form');

                // Handle image upload
                addPhotoBtn.addEventListener('click', () => {
                    imageInput.click();
                });

                imageInput.addEventListener('input', (e) => {
                    const file = e.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            previewImg.src = e.target.result;
                            imagePreview.classList.remove('hidden');
                        };
                        reader.readAsDataURL(file);
                    }
                });

                removeImageBtn.addEventListener('click', () => {
                    imagePreview.classList.add('hidden');
                    imageInput.value = '';
                    previewImg.src = '';
                });

                // Handle post submission
                postForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    fetch('add_post.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const post = data.post;
                            const newPost = document.createElement('article');
                            newPost.className = 'bg-white rounded-lg shadow-sm overflow-hidden';
                            newPost.dataset.postid = post.id;
                            newPost.innerHTML = `
                                <div class="p-6">
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="ri-user-line text-gray-400"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-primary">${post.first_name} ${post.last_name}</h3>
                                            <p class="text-sm text-gray-500">${new Date(post.created_at).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' })} (${new Date(post.created_at).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })})</p>
                                        </div>
                                    </div>
                                    <h2 class="text-xl font-semibold mb-3">${post.title}</h2>
                                    <div class="post-content">
                                        <p class="text-gray-700 mb-4">${post.description}</p>
                                        ${post.image_url ? `<img src="${post.image_url}" alt="${post.title}" class="rounded-lg mb-4">` : ''}
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <button class="flex items-center gap-2 text-gray-500 hover:text-secondary like-btn" data-postid="${post.id}">
                                            <i class="ri-heart-line"></i>
                                            <span class="like-count">0</span>
                                        </button>
                                        <button class="flex items-center gap-2 text-gray-500 hover:text-secondary comment-btn" data-postid="${post.id}">
                                            <i class="ri-message-2-line"></i>
                                            <span class="comment-count">0 comments</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="border-t hidden comments-wrapper" data-postid="${post.id}">
                                    <div class="p-6">
                                        <div class="comments-section" data-postid="${post.id}"></div>
                                        <form class="flex gap-4 comment-form" data-postid="${post.id}">
                                            <input type="hidden" name="postid" value="${post.id}">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                                                <i class="ri-user-line text-gray-400"></i>
                                            </div>
                                            <div class="flex-1 flex gap-2">
                                                <input type="text" name="comment" placeholder="Add a comment..." class="comment-input flex-1 px-4 py-2 text-gray-700 bg-gray-50 rounded-full" required>
                                                <button type="submit" class="px-4 py-2 text-white bg-secondary rounded-button hover:bg-opacity-90 whitespace-nowrap">Post</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            `;
                            postsContainer.prepend(newPost);
                            postForm.reset();
                            imagePreview.classList.add('hidden');
                            showMessage('Post created successfully!', 'success');
                        } else {
                            showMessage(data.error || 'Failed to create post', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showMessage('Error creating post', 'error');
                    });
                });
            <?php endif; ?>
        });
    </script>
    <?php include("include/footer.php"); ?>
</body>
</html>