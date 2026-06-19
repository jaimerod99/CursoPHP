<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_user(): void {
    if (empty($_SESSION['user_id'])) {
        header("Location: ../views/auth/login.php");
        exit;
    }
}
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        header("Location: ../views/admin/login.php");
        exit;
    }
}
