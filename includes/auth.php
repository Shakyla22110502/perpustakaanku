<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

function checkRole($allowedRoles = []) {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowedRoles)) {
        header('Location: ../login.php');
        exit;
    }
}