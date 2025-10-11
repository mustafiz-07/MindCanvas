<nav class="main-navigation">
    <ul>
        <li><a href="/mindcanvas-blog/public/index.php">Home</a></li>
        <li><a href="/mindcanvas-blog/public/index.php#about">About</a></li>
        <li><a href="/mindcanvas-blog/public/search.php">Search</a></li>
        <?php
        require_once __DIR__ . '/../classes/Session.php';
        Session::start();
        if (Session::isLoggedIn()): 
            $role = Session::get('role');
        ?>
            <?php if ($role === 'admin' || $role === 'editor'): ?>
                <li><a href="/mindcanvas-blog/admin/index.php">Admin Dashboard</a></li>
                <li><a href="/mindcanvas-blog/admin/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="/mindcanvas-blog/admin/login.php">Admin Login</a></li>
            <?php endif; ?>
        <?php else: ?>
            <li><a href="/mindcanvas-blog/admin/login.php">Admin Login</a></li>
        <?php endif; ?>
    </ul>
</nav>