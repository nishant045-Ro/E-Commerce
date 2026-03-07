<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

if (isLoggedIn()) {
    session_destroy();
    header('Location: ' . SITE_URL . 'index.php');
    exit;
} else {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}
?>
