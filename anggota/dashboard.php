<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['anggota']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Anggota</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        background: linear-gradient(to right, #3f51b5, #5a55ae);
        color: white;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }
    .dashboard-container {
        max-width: 900px;
        margin: auto;
        margin-top: 50px;
        background-color: white;
        color: #333;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0,0,0,0.2);
    }
    .card-stat {
        background-color: #f1f1f1;
        padding: 25px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .card-stat h2 {
        color: #3f51b5;
        font-size: 2.8rem;
    }
    .nav-buttons .btn {
        margin-right: 10px;
    }
    .title-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
  </style>
</head>
<body>

<div class="container dashboard-container">
    <div class="title-bar mb-4">
        <h2><i class="bi bi-house-door"></i> Dashboard Anggota</h2>
        <a href="../logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['username'] ?? $_SESSION['username']) ?></strong>!</p>

    <div class="nav-buttons my-4">
        <a href="pinjam.php" class="btn btn-primary btn-sm"><i class="bi bi-book"></i> Pinjam Buku</a>
        <a href="riwayat.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-clock-history"></i> Riwayat</a>
        <a href="profil.php" class="btn btn-outline-info btn-sm"><i class="bi bi-person"></i> Profil</a>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card-stat">
                <?php
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ? AND status = 'dipinjam'");
                $stmt->execute([$_SESSION['user_id']]);
                $total_pinjaman = $stmt->fetchColumn();
                ?>
                <h2><?= $total_pinjaman ?></h2>
                <p><i class="bi bi-book-half"></i> Buku Sedang Dipinjam</p>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card-stat">
                <?php
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $total_riwayat = $stmt->fetchColumn();
                ?>
                <h2><?= $total_riwayat ?></h2>
                <p><i class="bi bi-archive"></i> Total Riwayat</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
