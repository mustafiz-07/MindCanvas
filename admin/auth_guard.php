<?php

require_once __DIR__ . '/../classes/Session.php';

Session::start();
Session::requireLogin();
?>