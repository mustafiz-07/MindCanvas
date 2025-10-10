<?php
require_once '../auth_guard.php';
require_once '../../classes/Post.php';



function uploadImage($file) {
    $target_dir = __DIR__ . "/../../assets/images/uploads/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return '';
    }
    
    if ($file["size"] > 5000000) {
        return '';
    }
    
   
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($file_extension, $allowed)) {
        return '';
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return '../assets/images/uploads/' . $new_filename;
    }
    
    return '';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post = new Post();
    
   
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
        $featured_image = uploadImage($_FILES['featured_image']);
    } elseif (!empty($_POST['featured_image_url'])) {
      
        $featured_image = $_POST['featured_image_url'];
    }
    
    $data = [
        'title' => $_POST['title'],
        'slug' => strtolower(str_replace(' ', '-', $_POST['title'])),
        'content' => $_POST['content'],
        'excerpt' => $_POST['excerpt'],
        'author_id' => Session::getUserId(),
        'status' => $_POST['status'],
        'featured_image' => $featured_image
    ];

    if ($post->create($data)) {
        header('Location: index.php?success=1');
        exit();
    }
}
?>