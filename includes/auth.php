
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function requireLogin() {
    if (!currentUser()) {
        header('Location: ../login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();

    if (currentUser()['role'] !== 'admin') {
        http_response_code(403);
        exit('403 - Access Denied');
    }
}
