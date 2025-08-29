<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['kepala']);

// Filter laporan
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$query = "SELECT p.*, u.nama as nama_peminjam, b.judul as judul_buku 
          FROM peminjaman p
          JOIN users u ON p.user_id = u.id
          JOIN buku b ON p.buku_id = b.id";

if ($filter === 'dipinjam') {
    $query .= " WHERE p.status = 'dipinjam'";
} elseif ($filter === 'dikembalikan') {
    $query .= " WHERE p.status = 'dikembalikan'";
}

if (!empty($search)) {
    $query .= (strpos($query, 'WHERE') !== false ? ' AND' : ' WHERE') . " (u.nama LIKE :search OR b.judul LIKE :search)";
}

$query .= " ORDER BY p.tanggal_pinjam DESC";

$stmt = $pdo->prepare($query);

if (!empty($search)) {
    $stmt->bindValue(':search', "%$search%");
}

$stmt->execute();
$peminjaman = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - LibraTech</title>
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

    /* Report Management Styles */
    .report-management {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin-top: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .report-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        position: relative;
    }

    .report-header::after {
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

    .report-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
        background: var(--gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .report-subtitle {
        color: #666;
        font-size: 1rem;
        font-weight: 300;
    }

    /* Filter Styles */
    .filter-container {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 250px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: #555;
        font-weight: 500;
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.95rem;
        transition: border 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    .input-group {
        display: flex;
    }

    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group-append {
        display: flex;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-danger {
        background: var(--accent);
        color: white;
        margin-left: 5px;
    }

    .btn-danger:hover {
        background: #d91a6d;
    }

    /* Table Styles */
    .report-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
    }

    .report-table thead {
        background: var(--gradient);
        color: white;
        position: sticky;
        top: 0;
    }

    .report-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .report-table td {
        padding: 12px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .report-table tr:last-child td {
        border-bottom: none;
    }

    .report-table tr:hover {
        background-color: rgba(67, 97, 238, 0.03);
    }

    .badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-warning {
        background-color: var(--warning);
        color: white;
    }

    .badge-success {
        background-color: var(--success);
        color: white;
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
        
        .report-management {
            padding: 20px;
        }
        
        .report-title {
            font-size: 1.8rem;
        }
        
        .report-table th, 
        .report-table td {
            padding: 10px 12px;
            font-size: 0.85rem;
        }
        
        .filter-container {
            flex-direction: column;
            gap: 15px;
        }
        
        .filter-group {
            min-width: 100%;
        }
    }

    @media (max-width: 576px) {
        .branding h1 {
            display: none;
        }
        
        .user-details {
            display: none;
        }
        
        .report-table {
            display: block;
            overflow-x: auto;
        }
        
        .main-nav ul {
            flex-direction: column;
        }
        
        .main-nav li.active::after {
            display: none;
        }
        
        .input-group {
            flex-direction: column;
        }
        
        .input-group .form-control {
            border-radius: 6px;
            margin-bottom: 5px;
        }
        
        .input-group-append {
            justify-content: flex-end;
        }
        
        .btn {
            border-radius: 6px !important;
        }
    }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <div class="branding">
                <h1>KEPALA PERPUSTAKAAN</h1>
            </div>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=4361ee&color=fff" 
                     alt="User" class="profile-pic">
                <div class="user-details">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['nama']) ?></span>
                    <span class="user-role">Kepala Perpustakaan</span>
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
            <li><a href="peminjaman.php"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
            <li><a href="anggota.php"><i class="fas fa-users"></i> Data Anggota</a></li>
            <li class="active"><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="report-management">
            <div class="report-header">
                <h1 class="report-title">Laporan Peminjaman</h1>
                <p class="report-subtitle">Rekap data peminjaman buku perpustakaan</p>
            </div>

            <div class="filter-container">
                <form method="GET" class="filter-group">
                    <label class="form-label">Filter Status:</label>
                    <select name="filter" class="form-control" onchange="this.form.submit()">
                        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Semua</option>
                        <option value="dipinjam" <?= $filter === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="dikembalikan" <?= $filter === 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                    </select>
                </form>
                
                <form method="GET" class="filter-group">
                    <label class="form-label">Cari (Nama/Judul Buku):</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($search)): ?>
                                <a href="laporan.php" class="btn btn-danger">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($peminjaman)): ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-book-open"></i>
                                        <h3>Tidak ada data peminjaman</h3>
                                        <p>Tidak ditemukan data peminjaman yang sesuai</p>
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
                                <td><?= $p['tanggal_kembali'] ? date('d/m/Y', strtotime($p['tanggal_kembali'])) : '-' ?></td>
                                <td>
                                    <span class="badge <?= $p['status'] === 'dipinjam' ? 'badge-warning' : 'badge-success' ?>">
                                        <?= ucfirst($p['status']) ?>
                                    </span>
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