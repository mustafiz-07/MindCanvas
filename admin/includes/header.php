<?php
// Use __DIR__ to reliably build path to project classes regardless of include caller
require_once __DIR__ . '/../../classes/Session.php';
Session::start();
Session::requireLogin();

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>MindCanvas Admin</title>
    <link rel="stylesheet" href="/mindcanvas-blog/assets/css/admin.css">
</head>
<body>
    <div class="admin-header">
        <div class="admin-container">
            <h1>MindCanvas Admin Panel</h1>
            <div class="admin-user">
                <span>Welcome, <?php echo Session::get('username'); ?></span>
                <a href="/mindcanvas-blog/admin/logout.php" class="btn btn-sm">Logout</a>
            </div>
        </div>
    </div>
    <?php include 'sidebar.php'; ?>
    <div class="admin-main">