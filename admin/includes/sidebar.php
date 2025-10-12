<?php
$current_uri = $_SERVER['REQUEST_URI'];
?>
<aside class="admin-sidebar">
    <nav class="admin-nav">
        <ul>
            <li class="<?php echo strpos($current_uri, 'admin/index.php') !== false ? 'active' : ''; ?>">
                <a href="../index.php">
                    <span class="icon"></span> Dashboard
                </a>
            </li>
            <li class="<?php echo strpos($current_uri, 'posts') !== false ? 'active' : ''; ?>">
                <a href="../posts/index.php">
                    <span class="icon"></span> Posts
                </a>
            </li>
            <li>
                <a href="../posts/create.php">
                    <span class="icon"></span> New Post
                </a>
            </li>
            <li>
                <a href="../../public/index.php" target="_blank">
                    <span class="icon"></span> View Site
                </a>
            </li>
            <li>
                <a href="../logout.php">
                    <span class="icon"></span> Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>
