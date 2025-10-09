<?php
// General Configuration File

// Site Settings
define('SITE_NAME', 'MindCanvas');
define('SITE_URL', 'http://localhost/mindcanvas-blog');
define('ADMIN_EMAIL', 'admin@mindcanvas.com');

// Database Settings
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'mindcanvas_blog');

// Path Settings
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/assets/images/uploads/');
define('UPLOAD_URL', '/assets/images/uploads/');

// Security Settings
define('SESSION_LIFETIME', 3600); // 1 hour
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Pagination
define('POSTS_PER_PAGE', 10);

// Time Zone
date_default_timezone_set('UTC');
