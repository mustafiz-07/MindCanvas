<nav class="main-navigation">
    <ul>
        <li><a href="/MindCanvas/">Home</a></li>
        <li><a href="/MindCanvas/#about">About</a></li>
        <li><a href="/MindCanvas/search">Search</a></li>
        <?php
        require_once __DIR__ . '/../classes/Session.php';
        Session::start();
        if (Session::isLoggedIn()): 
            $role = Session::get('role');
        ?>
            <?php if ($role === 'admin' || $role === 'editor'): ?>
                <li><a href="/MindCanvas/admin/">Admin Dashboard</a></li>
                <li><a href="/MindCanvas/admin/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="/MindCanvas/admin/login.php">Admin Login</a></li>
            <?php endif; ?>
        <?php else: ?>
            <li><a href="/MindCanvas/admin/login.php">Admin Login</a></li>
        <?php endif; ?>
    </ul>
</nav>