<?php
require_once '../classes/Post.php';

$post = new Post();
$keyword = $_GET['q'] ?? '';
$results = [];

if ($keyword) {
    $results = $post->search($keyword);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search<?php echo $keyword ? ' - ' . htmlspecialchars($keyword) : ''; ?> - MindCanvas Blog</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main class="search-page">
        <div class="search-container">
            <h1>Search Posts</h1>
            <form method="GET" class="search-form">
                <input type="text" name="q" placeholder="Search for posts..." value="<?php echo htmlspecialchars($keyword); ?>" required>
                <button type="submit">Search</button>
            </form>

            <?php if ($keyword): ?>
                <h2>Search Results for "<?php echo htmlspecialchars($keyword); ?>"</h2>
                
                <?php if (count($results) > 0): ?>
                    <p class="results-count">Found <?php echo count($results); ?> result(s)</p>
                    <div class="posts-grid">
                        <?php foreach ($results as $p): ?>
                            <article class="post-card">
                                <?php if ($p['featured_image']): ?>
                                    <img src="<?php echo htmlspecialchars($p['featured_image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
                                <?php endif; ?>
                                <h2><a href="/MindCanvas/public/post.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></h2>
                                <p><?php echo htmlspecialchars($p['excerpt']); ?></p>
                                <small>By <?php echo htmlspecialchars($p['author_name']); ?> on <?php echo date('M d, Y', strtotime($p['created_at'])); ?></small>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="no-results">No posts found matching your search.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>
</html>