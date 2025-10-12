<?php
require_once '../classes/Post.php';
require_once '../classes/Session.php';

Session::start();

$post = new Post();
$isAdmin = Session::isLoggedIn();

// Admin sees all posts, visitors see only published
if ($isAdmin) {
    $posts = $post->getAll(50);
} else {
    $posts = $post->getPublished(10);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>MindCanvas Blog</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main id="top">
        <h1 id="latest-posts">Latest Posts</h1>
        <?php if ($isAdmin): ?>
        <div style="background-color: #e3f2fd; border-left: 4px solid #2196F3; color: #0d47a1; padding: 12px 15px; margin-bottom: 20px; border-radius: 4px;">
            <strong>👨‍💼 Admin Mode:</strong> You can see all posts including drafts. Visitors only see published posts.
        </div>
        <?php endif; ?>
        <div class="posts-grid" id="posts-section">
            <?php foreach ($posts as $p): ?>
                <article class="post-card" style="<?php echo $p['status'] == 'draft' ? 'border: 2px solid #ffc107; position: relative;' : ''; ?>">
                    <?php if ($isAdmin && $p['status'] == 'draft'): ?>
                        <div style="position: absolute; top: 10px; right: 10px; background-color: #ffc107; color: #333; padding: 4px 10px; border-radius: 15px; font-size: 0.75em; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                             DRAFT
                        </div>
                    <?php endif; ?>
                    <?php if ($p['featured_image']): ?>
                        <img src="<?php echo $p['featured_image']; ?>" alt="<?php echo $p['title']; ?>">
                    <?php endif; ?>
                    <h2><a href="/MindCanvas/public/post.php?id=<?php echo $p['id']; ?>"><?php echo $p['title']; ?></a></h2>
                    <p><?php echo $p['excerpt']; ?></p>
                    <small>By <?php echo $p['author_name']; ?> on <?php echo date('M d, Y', strtotime($p['created_at'])); ?></small>
                </article>
            <?php endforeach; ?>
        </div>
        
        <!-- Back to Top Button -->
        <a href="#top" class="back-to-top" style="position: fixed; bottom: 30px; right: 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s ease; opacity: 0.8;">
            <i class="fas fa-arrow-up"></i>
        </a>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>
</html>