<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
checkRole(['petugas']);
$page_title = 'Pengembalian Buku';

// Proses pengembalian buku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kembalikan'])) {
    $peminjaman_id = $_POST['peminjaman_id'];
    
    $stmt = $pdo->prepare("UPDATE peminjaman SET status = 'dikembalikan', tanggal_kembali = CURDATE() WHERE id = ?");
    $stmt->execute([$peminjaman_id]);
    
    // Update stok buku
    $stmt = $pdo->prepare("UPDATE buku b JOIN peminjaman p ON b.id = p.buku_id SET b.jumlah = b.jumlah + 1 WHERE p.id = ?");
    $stmt->execute([$peminjaman_id]);
    
    $_SESSION['success'] = "Buku berhasil dikembalikan!";
    header('Location: peminjaman.php');
    exit;
}

// Ambil data peminjaman yang masih aktif
$stmt = $pdo->query("SELECT p.*, u.nama as nama_peminjam, b.judul as judul_buku 
                     FROM peminjaman p
                     JOIN users u ON p.user_id = u.id
                     JOIN buku b ON p.buku_id = b.id
                     WHERE p.status = 'dipinjam'
                     ORDER BY p.tanggal_pinjam DESC");
$peminjaman = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - LibraTech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --primary-dark: #3f37c9;
        --secondary: #3a0ca3;
        --accent: #f72585;
        --success: #4cc9f0;
        --warning: #f8961e;
        --light: #f8f9fa;
        --dark: #212529;
        --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        --gradient-light: linear-gradient(135deg, rgba(67,97,238,0.1) 0%, rgba(58,12,163,0.1) 100%);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: var(--dark);
        background-color: #f5f7fb;
    }

    /* Header Styles */
    .main-header {
        background: white;
        padding: 0 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        height: 70px;
    }

    .branding {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .branding img.logo {
        height: 40px;
    }

    .branding h1 {
        color: #3a0ca3;
        font-size: 1.5rem;
        margin: 0;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .profile-pic {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #eee;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        font-size: 0.9rem;
    }

    .user-role {
        font-size: 0.75rem;
        color: #666;
    }

    .logout-btn {
        color: #666;
        padding: 8px;
        border-radius: 50%;
        transition: all 0.2s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .logout-btn:hover {
        background: #f8f9fa;
        color: #f72585;
    }

    /* Navigation Styles */
    .main-nav {
        background: white;
        padding: 0 30px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .main-nav ul {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        max-width: 1200px;
        margin: 0 auto;
    }

    .main-nav li {
        position: relative;
    }

    .main-nav a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 15px 20px;
        color: #555;
        text-decoration: none;
        transition: all 0.2s;
    }

    .main-nav a:hover {
        color: #4361ee;
    }

    .main-nav li.active a {
        color: #3a0ca3;
        font-weight: 500;
    }

    .main-nav li.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: #4361ee;
    }

    /* Main Content */
    .main-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px;
    }

    /* Book Management Styles */
    .book-management {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin-top: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .book-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        position: relative;
    }

    .book-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: var(--gradient);
        border-radius: 2px;
    }

    .book-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
        background: var(--gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .book-subtitle {
        color: #666;
        font-size: 1rem;
        font-weight: 300;
    }

    .book-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
    }

    .book-table thead {
        background: var(--gradient);
        color: white;
        position: sticky;
        top: 0;
    }

    .book-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .book-table td {
        padding: 12px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .book-table tr:last-child td {
        border-bottom: none;
    }

    .book-table tr:hover {
        background-color: rgba(67, 97, 238, 0.03);
    }

    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-success {
        background: #4cc9f0;
        color: white;
    }

    .btn-success:hover {
        background: #3aa8cc;
    }

    /* Alert Styles */
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .alert-success {
        background-color: rgba(76, 201, 240, 0.1);
        border-left: 4px solid var(--success);
        color: #0c5460;
    }

    .alert-close {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: inherit;
        cursor: pointer;
        padding: 0 0 0 10px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #666;
    }

    .empty-state i {
        font-size: 3rem;
        color: #ddd;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: #555;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        .header-content {
            padding: 0 20px;
        }
        
        .main-nav {
            padding: 0 20px;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .book-management {
            padding: 20px;
        }
        
        .book-title {
            font-size: 1.8rem;
        }
        
        .book-table th, 
        .book-table td {
            padding: 10px 12px;
            font-size: 0.85rem;
        }
    }

    @media (max-width: 576px) {
        .branding h1 {
            display: none;
        }
        
        .user-details {
            display: none;
        }
        
        .book-table {
            display: block;
            overflow-x: auto;
        }
        
        .main-nav ul {
            flex-direction: column;
        }
        
        .main-nav li.active::after {
            display: none;
        }
    }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <div class="branding">
                <h1>PETUGAS PERPUSTAKAAN</h1>
            </div>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=4361ee&color=fff" 
                     alt="User" class="profile-pic">
                <div class="user-details">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['nama']) ?></span>
                    <span class="user-role">Petugas Perpustakaan</span>
                </div>
                <a href="../includes/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="buku.php"><i class="fas fa-book"></i> Manajemen Buku</a></li>
            <li class="active"><a href="peminjaman.php"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="book-management">
            <div class="book-header">
                <h1 class="book-title">Pengembalian Buku</h1>
                <p class="book-subtitle">Kelola pengembalian buku perpustakaan</p>
            </div>

            <!-- Success Message -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <div><?= $_SESSION['success'] ?></div>
                    <button class="alert-close">&times;</button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="book-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($peminjaman)): ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-book-open"></i>
                                        <h3>Tidak ada peminjaman aktif</h3>
                                        <p>Semua buku telah dikembalikan</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($peminjaman as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['nama_peminjam']) ?></td>
                                <td><?= htmlspecialchars($p['judul_buku']) ?></td>
                                <td><?= date('d/m/Y', strtotime($p['tanggal_pinjam'])) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="peminjaman_id" value="<?= $p['id'] ?>">
                                        <button type="submit" name="kembalikan" class="btn btn-success">
                                            <i class="fas fa-check"></i> Kembalikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
    // Close alert message
    document.querySelectorAll('.alert-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.alert').style.display = 'none';
        });
    });

    // Auto close success message after 5 seconds
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.display = 'none';
        }, 5000);
    }

    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.createElement('button');
        menuToggle.className = 'menu-toggle';
        menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
        document.querySelector('.header-content').prepend(menuToggle);
        
        const mainNav = document.querySelector('.main-nav');
        
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mainNav.contains(e.target) && e.target !== menuToggle && !menuToggle.contains(e.target)) {
                mainNav.classList.remove('active');
            }
        });
    });
    </script>
</body>
</html>