<?php
require_once '../classes/Post.php';
require_once '../classes/Session.php';

Session::start();

$post = new Post();
$id = $_GET['id'] ?? 0;
$postData = $post->getById($id);

// Check if post exists
if (!$postData) {
    header('HTTP/1.0 404 Not Found');
    echo "Post not found";
    exit();
}

// Check if user is admin
$isAdmin = Session::isLoggedIn();

// If not admin and post is draft, show 404
if (!$isAdmin && $postData['status'] != 'published') {
    header('HTTP/1.0 404 Not Found');
    echo "Post not found";
    exit();
}

$page_title = $postData['title'];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($postData['title']); ?> - MindCanvas Blog</title>
    <meta name="description" content="<?php echo htmlspecialchars($postData['excerpt']); ?>">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main class="single-post" id="top">
        <?php if ($isAdmin && $postData['status'] == 'draft'): ?>
        <div style="background-color: #fff3cd; border: 2px solid #ffc107; color: #856404; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">
            <strong>⚠️ DRAFT MODE - ADMIN PREVIEW</strong>
            <p style="margin: 5px 0 0 0; font-size: 0.9em;">This post is not published yet. Only admins can see this.</p>
            <a href="../admin/posts/edit.php?id=<?php echo $postData['id']; ?>" style="color: #856404; text-decoration: underline; font-weight: bold;">✏️ Edit Post</a>
        </div>
        <?php endif; ?>
        
        <article id="article-content">
            <header class="post-header" id="post-header">
                <h1><?php echo htmlspecialchars($postData['title']); ?></h1>
                <div class="post-meta">
                    <span class="author">By <?php echo htmlspecialchars($postData['author_name']); ?></span>
                    <span class="date"><?php echo date('F j, Y', strtotime($postData['created_at'])); ?></span>
                    <?php if ($isAdmin): ?>
                        <span class="badge" style="background-color: <?php echo $postData['status'] == 'draft' ? '#ffc107' : '#28a745'; ?>; color: <?php echo $postData['status'] == 'draft' ? '#333' : 'white'; ?>; padding: 4px 12px; border-radius: 20px; font-size: 0.85em; margin-left: 10px;">
                            <?php echo $postData['status'] == 'draft' ? ' Draft' : 'Published'; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </header>

            <?php if ($postData['featured_image']): ?>
                <div class="featured-image">
                    <img src="<?php echo htmlspecialchars($postData['featured_image']); ?>" alt="<?php echo htmlspecialchars($postData['title']); ?>">
                </div>
            <?php endif; ?>

            <div class="post-content">
                <?php echo nl2br(htmlspecialchars($postData['content'])); ?>
            </div>

            <footer class="post-footer" id="post-footer">
                <p>Last updated: <?php echo date('F j, Y', strtotime($postData['updated_at'])); ?></p>
                <a href="index.php#posts-section" class="btn">← Back to All Posts</a>
                <a href="#top" class="btn" style="margin-left: 10px;">↑ Back to Top</a>
            </footer>
        </article>
        
        <!-- Back to Top Button (Fixed) -->
        <a href="#top" class="back-to-top" style="position: fixed; bottom: 30px; right: 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s ease; opacity: 0.8; z-index: 1000;">
            <i class="fas fa-arrow-up"></i>
        </a>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>
</html>