<?php
$current_uri = $_SERVER['REQUEST_URI'];
?>
<aside class="admin-sidebar">
    <nav class="admin-nav">
        <ul>
            <li class="<?php echo strpos($current_uri, 'admin/index.php') !== false ? 'active' : ''; ?>">
                <a href="/mindcanvas-blog/admin/index.php">
                    <span class="icon">📊</span> Dashboard
                </a>
            </li>
            <li class="<?php echo strpos($current_uri, 'posts') !== false ? 'active' : ''; ?>">
                <a href="/mindcanvas-blog/admin/posts/index.php">
                    <span class="icon">📝</span> Posts
                </a>
            </li>
            <li>
                <a href="/mindcanvas-blog/admin/posts/create.php">
                    <span class="icon">➕</span> New Post
                </a>
            </li>
            <li>
                <a href="/mindcanvas-blog/public/index.php" target="_blank">
                    <span class="icon">🌐</span> View Site
                </a>
            </li>
            <li>
                <a href="/mindcanvas-blog/admin/logout.php">
                    <span class="icon">🚪</span> Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>