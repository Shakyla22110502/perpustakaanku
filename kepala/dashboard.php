<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
checkRole(['kepala']);
$page_title = 'Dashboard Kepala Perpustakaan';

// Get statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
$stmt->execute();
$total_users = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM buku");
$stmt->execute();
$total_books = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'");
$stmt->execute(); 
$total_loans = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE DATE(tanggal_pinjam) = CURDATE()");
$stmt->execute();
$today_loans = $stmt->fetchColumn();

// Get recent loans
$stmt = $pdo->prepare("SELECT p.*, u.nama as nama_peminjam, b.judul as judul_buku 
                      FROM peminjaman p
                      JOIN users u ON p.user_id = u.id
                      JOIN buku b ON p.buku_id = b.id
                      ORDER BY p.tanggal_pinjam DESC
                      LIMIT 5");
$stmt->execute();
$recent_loans = $stmt->fetchAll();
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
        --danger: #ef233c;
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

    /* Welcome Banner */
    .welcome-banner {
        background: var(--gradient);
        border-radius: 12px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(67, 97, 238, 0.3);
    }

    .welcome-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    @media (min-width: 768px) {
        .welcome-content {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .welcome-text h1 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .welcome-text p {
        opacity: 0.9;
    }

    .quick-action-btn {
        background: white;
        color: var(--primary-dark);
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    }

    .quick-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (min-width: 640px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        font-size: 1.25rem;
        color: white;
    }

    .stat-icon.primary {
        background: var(--primary);
    }

    .stat-icon.success {
        background: var(--success);
    }

    .stat-icon.warning {
        background: var(--warning);
    }

    .stat-icon.danger {
        background: var(--danger);
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #666;
        margin-bottom: 4px;
    }

    .stat-change {
        font-size: 0.75rem;
        display: flex;
        align-items: center;
    }

    .stat-change.positive {
        color: #10b981;
    }

    .stat-change.negative {
        color: #ef4444;
    }

    /* Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 1024px) {
        .content-grid {
            grid-template-columns: 2fr 1fr;
        }
    }

    /* Card Styles */
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark);
    }

    .card-body {
        padding: 20px;
    }

    /* Table Styles */
    .table-container {
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background: #f8f9fa;
        padding: 12px 16px;
        text-align: left;
        font-weight: 500;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #666;
    }

    .table td {
        padding: 12px 16px;
        border-bottom: 1px solid #eee;
        font-size: 0.875rem;
    }

    .table tr:last-child td {
        border-bottom: none;
    }

    .table tr:hover td {
        background: #f8f9fa;
    }

    /* Badge Styles */
    .badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    /* Quick Action Styles */
    .quick-action-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 12px;
    }

    .quick-action-item:hover {
        transform: translateX(5px);
    }

    .quick-action-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 1rem;
    }

    .quick-action-text {
        flex: 1;
    }

    .quick-action-arrow {
        color: #999;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fade-in {
        animation: fadeIn 0.5s ease forwards;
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
        
        .welcome-banner {
            padding: 16px;
        }
        
        .card-body {
            padding: 16px;
        }
    }

    @media (max-width: 576px) {
        .branding h1 {
            display: none;
        }
    
        .user-details {
            display: none;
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
            <li class="active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="../petugas/buku.php"><i class="fas fa-book"></i> Manajemen Buku</a></li>
            <li><a href="../petugas/peminjaman.php"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Manajemen User</a></li>
            <li><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <!-- Welcome Banner -->
        <div class="welcome-banner fade-in">
            <div class="welcome-content">
                <div class="welcome-text">
                    <h1>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h1>
                    <p>Anda login sebagai Kepala Perpustakaan</p>
                </div>
                <button class="quick-action-btn">
                    <i class="fas fa-bolt"></i>
                    <span>Quick Actions</span>
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Total Users -->
            <div class="stat-card fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center">
                    <div class="stat-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $total_users ?></div>
                        <div class="stat-label">Total Pengguna</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up mr-1"></i> 12% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Total Books -->
            <div class="stat-card fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center">
                    <div class="stat-icon success">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $total_books ?></div>
                        <div class="stat-label">Total Buku</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up mr-1"></i> 8% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Active Loans -->
            <div class="stat-card fade-in" style="animation-delay: 0.3s">
                <div class="flex items-center">
                    <div class="stat-icon warning">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $total_loans ?></div>
                        <div class="stat-label">Buku Dipinjam</div>
                        <div class="stat-change negative">
                            <i class="fas fa-arrow-down mr-1"></i> 3% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Today's Loans -->
            <div class="stat-card fade-in" style="animation-delay: 0.4s">
                <div class="flex items-center">
                    <div class="stat-icon danger">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $today_loans ?></div>
                        <div class="stat-label">Pinjaman Hari Ini</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up mr-1"></i> 22% dari kemarin
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Loans -->
            <div class="card fade-in" style="animation-delay: 0.5s">
                <div class="card-header">
                    <h2 class="card-title">Peminjaman Terbaru</h2>
                    <a href="laporan.php" class="text-sm text-primary hover:underline">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_loans as $loan): ?>
                                <tr>
                                    <td><?= htmlspecialchars($loan['nama_peminjam']) ?></td>
                                    <td><?= htmlspecialchars($loan['judul_buku']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></td>
                                    <td>
                                        <span class="badge <?= $loan['status'] === 'dipinjam' ? 'badge-warning' : 'badge-success' ?>">
                                            <?= ucfirst($loan['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card fade-in" style="animation-delay: 0.6s">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div class="card-body">
                    <a href="users.php" class="quick-action-item" style="background: #f0f7ff; color: #1d4ed8;">
                        <div class="flex items-center">
                            <div class="quick-action-icon" style="background: #dbeafe; color: #1d4ed8;">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span>Tambah Pengguna</span>
                        </div>
                        <i class="fas fa-chevron-right quick-action-arrow"></i>
                    </a>
                    
                    <a href="laporan.php" class="quick-action-item" style="background: #f0f9ff; color: #0369a1;">
                        <div class="flex items-center">
                            <div class="quick-action-icon" style="background: #e0f2fe; color: #0369a1;">
                                <i class="fas fa-file-export"></i>
                            </div>
                            <span>Generate Laporan</span>
                        </div>
                        <i class="fas fa-chevron-right quick-action-arrow"></i>
                    </a>
                </div>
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
        
        const sideNav = document.querySelector('.main-nav');
        
        menuToggle.addEventListener('click', function() {
            sideNav.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!sideNav.contains(e.target) && e.target !== menuToggle && !menuToggle.contains(e.target)) {
                sideNav.classList.remove('active');
            }
        });
    });

    // Quick action button functionality
    document.querySelector('.quick-action-btn').addEventListener('click', function() {
        document.querySelector('.quick-actions-card').scrollIntoView({
            behavior: 'smooth'
        });
    });
    </script>
</body>
</html>