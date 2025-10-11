<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MindCanvas - A Creative Blogging Platform">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>MindCanvas Blog</title>
    <link rel="stylesheet" href="/mindcanvas-blog/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <h1 class="site-logo"><a href="/mindcanvas-blog/public/index.php">MindCanvas</a></h1>
                <?php include 'navigation.php'; ?>
            </div>
        </div>
    </header>