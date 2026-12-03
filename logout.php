<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verify_csrf()) {
    redirect(is_admin() ? 'applications.php' : 'login.php');
}

unset($_SESSION['admin_logged_in'], $_SESSION['csrf_token']);
session_regenerate_id(true);
flash_set('login_error', 'You have been signed out.');
redirect('login.php');
