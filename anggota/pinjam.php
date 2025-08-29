<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['anggota']);
$page_title = 'Pinjam Buku';

// Process book loan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pinjam'])) {
    $buku_id = $_POST['buku_id'];
    
    // Check book availability
    $stmt = $pdo->prepare("SELECT jumlah FROM buku WHERE id = ?");
    $stmt->execute([$buku_id]);
    $book = $stmt->fetch();
    
    if ($book && $book['jumlah'] > 0) {
        // Reduce book stock
        $stmt = $pdo->prepare("UPDATE buku SET jumlah = jumlah - 1 WHERE id = ?");
        $stmt->execute([$buku_id]);
        
        // Record loan
        $stmt = $pdo->prepare("INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, status) VALUES (?, ?, CURDATE(), 'dipinjam')");
        $stmt->execute([$_SESSION['user_id'], $buku_id]);
        
        header('Location: pinjam.php?success=1');
        exit;
    } else {
        $error = "Buku tidak tersedia atau stok habis.";
    }
}

// Get available books
$stmt = $pdo->query("SELECT * FROM buku WHERE jumlah > 0 ORDER BY judul");
$buku = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pinjam Buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        background: linear-gradient(to right, #3f51b5, #5a55ae);
        color: white;
        min-height: 100vh;
    }
    .container-box {
        background-color: white;
        color: #333;
        padding: 30px;
        margin-top: 50px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0,0,0,0.2);
    }
    .card-book {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 15px;
        background-color: #f8f9fa;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .card-book img {
        border-radius: 10px;
        height: 180px;
        object-fit: cover;
    }
    .btn-pinjam {
        background-color: #3f51b5;
        color: white;
    }
  </style>
</head>
<body>

<div class="container container-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book"></i> Pinjam Buku</h2>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Buku berhasil dipinjam.</div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($buku as $book): ?>
        <div class="col-md-4 mb-4">
            <div class="card-book">
                <h5><?= htmlspecialchars($book['judul']) ?></h5>
                <p class="mb-1 text-muted">Pengarang: <?= htmlspecialchars($book['pengarang']) ?></p>
                <p class="mb-2">Stok: <?= $book['jumlah'] ?></p>
                <form method="POST">
                    <input type="hidden" name="buku_id" value="<?= $book['id'] ?>">
                    <button type="submit" name="pinjam" class="btn btn-pinjam btn-sm w-100">
                        <i class="bi bi-book-half"></i> Pinjam
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (count($buku) === 0): ?>
        <div class="col-12">
            <div class="alert alert-info">Tidak ada buku yang tersedia untuk dipinjam saat ini.</div>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
