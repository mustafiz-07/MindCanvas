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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - MindCanvas Admin</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="create-page" id="top">
    <div class="create-post-container">
        <div class="create-post-box">
            <div class="create-post-header">
                <i class="fas fa-pen-fancy"></i>
                <h1>Create New Post</h1>
                <p>Share your thoughts with the world</p>
                <div style="margin-top: 10px; font-size: 0.85em; display: flex; justify-content: center; align-items: center;">
                       <a href="#form-content" style="color: #2563eb; text-decoration: none; margin-right: 15px;"><i class="fas fa-file-alt" style="font-size: 1em;"></i> Jump to Content</a>
                    <a href="#form-image" style="color: #2563eb; text-decoration: none; margin-right: 15px;"><i class="fas fa-image" style="font-size: 1em;"></i> Jump to Image</a>
                    <a href="#form-submit" style="color: #2563eb; text-decoration: none;"><i class="fas fa-check" style="font-size: 1em;"></i> Jump to Submit</a>
                </div>
            </div>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title"><i class="fas fa-heading"></i> Post Title</label>
                    <input type="text" id="title" name="title" placeholder="Enter an engaging title" required>
                </div>

                <div class="form-group">
                    <label for="excerpt"><i class="fas fa-align-left"></i> Excerpt</label>
                    <textarea id="excerpt" name="excerpt" placeholder="Brief summary of your post" rows="3"></textarea>
                </div>

                <div class="form-group" id="form-content">
                    <label for="content"><i class="fas fa-file-alt"></i> Post Content</label>
                    <textarea id="content" name="content" placeholder="Write your amazing content here..." rows="12" required></textarea>
                </div>

                <div class="form-group" id="form-image">
                    <label for="featured_image"><i class="fas fa-upload"></i> Upload Featured Image</label>
                    <input type="file" id="featured_image" name="featured_image" accept="image/*">
                    <small style="color: #64748b; display: block; margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i> Or use URL below (Max: 5MB, Formats: JPG, PNG, GIF, WebP)
                    </small>
                </div>

                <div class="form-group">
                    <label for="featured_image_url"><i class="fas fa-link"></i> Or Featured Image URL</label>
                    <input type="text" id="featured_image_url" name="featured_image_url" placeholder="https://example.com/image.jpg">
                </div>

                <div class="form-group">
                    <label for="status"><i class="fas fa-toggle-on"></i> Status</label>
                    <select id="status" name="status">
                        <option value="draft">📝 Draft</option>
                        <option value="published">✅ Published</option>
                    </select>
                </div>

                <div class="form-actions" id="form-submit">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Create Post
                    </button>
                    <a href="index.php" class="btn btn-secondary" style="text-decoration: none; color: white;">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <a href="#top" class="btn" style="text-decoration: none; color: white; background: #64748b; margin-left: 10px;">
                        <i class="fas fa-arrow-up"></i> Back to Top
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Back to Top Button (Fixed) -->
    <a href="#top" class="back-to-top" style="position: fixed; bottom: 30px; right: 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s ease; opacity: 0.8; z-index: 1000;">
        <i class="fas fa-arrow-up"></i>
    </a>
    
    <script src="../../assets/js/script.js"></script>
</body>
</html>

