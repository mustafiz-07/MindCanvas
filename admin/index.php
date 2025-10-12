<?php
require_once 'auth_guard.php'; 
require_once '../classes/Post.php';

$post = new Post();
$posts = $post->getAll(20);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - MindCanvas Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
   
    <div class="dashboard">
        <h1>Welcome, <?php echo Session::get('username'); ?></h1>
        <div class="stats">
            <div class="stat-card">
                <h3>Total Posts</h3>
                <p><?php echo count($posts); ?></p>
            </div>
        </div>
        <a href="posts/create.php" class="btn btn-primary">Create New Post</a>
        <a href="posts/index.php" class="btn">Manage Posts</a>
    </div>
</body>
</html>