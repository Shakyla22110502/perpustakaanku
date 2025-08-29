<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['anggota']);

$username = $_SESSION['username'];
$role = $_SESSION['role'];
$nama = $_SESSION['nama'] ?? 'Tidak tersedia';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #3f51b5, #5a55ae);
            color: white;
            min-height: 100vh;
        }
        .profile-container {
            background-color: white;
            color: #333;
            max-width: 600px;
            margin: 70px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0,0,0,0.2);
        }
        .profile-container h2 {
            font-weight: bold;
            margin-bottom: 30px;
        }
        .list-group-item {
            font-size: 1.1rem;
        }
        .back-btn {
            margin-top: 25px;
        }
    </style>
</head>
<body>

<div class="container profile-container">
    <h2><i class="bi bi-person-circle"></i> Profil Akun</h2>

    <ul class="list-group">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong><i class="bi bi-person"></i> Username:</strong>
            <span><?= htmlspecialchars($username) ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong><i class="bi bi-people"></i> Role:</strong>
            <span><?= ucfirst($role) ?></span>
        </li>
    </ul>

    <a href="dashboard.php" class="btn btn-outline-primary back-btn"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
</div>

</body>
</html>
