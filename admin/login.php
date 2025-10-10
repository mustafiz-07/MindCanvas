<?php
require_once '../classes/Session.php';
require_once '../classes/User.php';

Session::start();

if (Session::isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = new User();
    if ($user->authenticate($username, $password)) {
        Session::set('user_id', $user->id);
        Session::set('username', $user->username);
        Session::set('role', $user->role);
        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>