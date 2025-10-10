
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - MindCanvas Admin</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="admin-content">
        <h1>Edit Post</h1>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($postData['title']); ?>" required>
            </div>
            <div class="form-group">
                <label>Excerpt</label>
                <textarea name="excerpt" rows="3"><?php echo htmlspecialchars($postData['excerpt']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" rows="10" required><?php echo htmlspecialchars($postData['content']); ?></textarea>
            </div>
            
            <?php if (!empty($postData['featured_image'])): ?>
            <div class="form-group">
                <label>Current Featured Image</label>
                <div style="margin: 10px 0;">
                    <img src="<?php echo htmlspecialchars($postData['featured_image']); ?>" alt="Current featured image" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                </div>
            </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label><i class="fas fa-upload"></i> Upload New Featured Image</label>
                <input type="file" name="featured_image" accept="image/*">
                <small style="color: #64748b; display: block; margin-top: 0.5rem;">
                    <i class="fas fa-info-circle"></i> Or use URL below (Max: 5MB, Formats: JPG, PNG, GIF, WebP)
                </small>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-link"></i> Or Featured Image URL</label>
                <input type="text" name="featured_image_url" placeholder="https://example.com/image.jpg">
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="draft" <?php echo $postData['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo $postData['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>