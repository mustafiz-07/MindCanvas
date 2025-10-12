<?php
require_once '../auth_guard.php'; 
require_once '../../classes/Post.php';

$post = new Post();
$posts = $post->getAll(50);
$page_title = 'Manage Posts';
require_once '../includes/header.php';

$success = isset($_GET['success']) ? $_GET['success'] : null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Posts - MindCanvas Admin</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <div class="admin-content">
        <h1>Manage Posts</h1>
        <?php if ($success == '1'): ?>
            <div class="alert alert-success">Post created successfully!</div>
        <?php elseif ($success == '2'): ?>
            <div class="alert alert-success">Post updated successfully!</div>
        <?php elseif ($success == '3'): ?>
            <div class="alert alert-success">Post deleted successfully!</div>
        <?php endif; ?>

        <a href="create.php" class="btn btn-primary">Create New Post</a>

        <table class="posts-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['title']); ?></td>
                    <td><?php echo htmlspecialchars($p['author_name']); ?></td>
                    <td><span class="badge badge-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                        <a href="delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                        <a href="../../public/post.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-view" target="_blank">View</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>