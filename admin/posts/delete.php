<?php
require_once '../auth_guard.php';
require_once '../../classes/Post.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $post = new Post();
    if ($post->delete($id)) {
        header('Location: index.php?success=3');
    } else {
        header('Location: index.php?error=1');
    }
} else {
    header('Location: index.php');
}

exit();
?>