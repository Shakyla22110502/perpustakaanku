<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['anggota']);

// Proses pengembalian buku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kembalikan'])) {
    $peminjaman_id = $_POST['peminjaman_id'];
    
    $stmt = $pdo->prepare("UPDATE peminjaman SET status = 'dikembalikan', tanggal_kembali = CURDATE() WHERE id = ? AND user_id = ?");
    $stmt->execute([$peminjaman_id, $_SESSION['user_id']]);
    
    $stmt = $pdo->prepare("UPDATE buku b JOIN peminjaman p ON b.id = p.buku_id SET b.jumlah = b.jumlah + 1 WHERE p.id = ?");
    $stmt->execute([$peminjaman_id]);
    
    header('Location: riwayat.php?success=1');
    exit;
}

// Ambil riwayat
$stmt = $pdo->prepare("SELECT p.*, b.judul AS judul_buku FROM peminjaman p 
                       JOIN buku b ON p.buku_id = b.id 
                       WHERE p.user_id = ? ORDER BY p.tanggal_pinjam DESC");
$stmt->execute([$_SESSION['user_id']]);
$riwayat = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Peminjaman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        background: linear-gradient(to right, #3f51b5, #5a55ae);
        min-height: 100vh;
        color: white;
    }
    .container-box {
        background-color: white;
        color: #333;
        padding: 30px;
        margin-top: 50px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0,0,0,0.2);
    }
    .badge {
        font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="container container-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-clock-history"></i> Riwayat Peminjaman</h3>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Buku berhasil dikembalikan!</div>
    <?php endif; ?>

    <?php if (count($riwayat) === 0): ?>
    <div class="alert alert-info">Belum ada data peminjaman.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Judul Buku</th>
                    <th>Tgl. Pinjam</th>
                    <th>Tgl. Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayat as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['judul_buku']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></td>
                    <td><?= $r['tanggal_kembali'] ? date('d/m/Y', strtotime($r['tanggal_kembali'])) : '-' ?></td>
                    <td>
                        <?php if ($r['status'] === 'dipinjam'): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Dipinjam</span>
                        <?php else: ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Dikembalikan</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($r['status'] === 'dipinjam'): ?>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="peminjaman_id" value="<?= $r['id'] ?>">
                            <button type="submit" name="kembalikan" class="btn btn-sm btn-success">
                                <i class="bi bi-arrow-90deg-left"></i> Kembalikan
                            </button>
                        </form>
                        <?php else: ?>
                            <span class="text-muted">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
