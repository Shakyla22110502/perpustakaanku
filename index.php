<?php
session_start();

if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

switch ($_SESSION['role']) {
    case 'kepala':
        header('Location: kepala/dashboard.php');
        break;
    case 'petugas':
        header('Location: petugas/dashboard.php');
        break;
    case 'anggota':
        header('Location: anggota/dashboard.php');
        break;
    default:
        echo "Role tidak dikenali.";
}
exit;
