<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
checkRole(['petugas']);
$page_title = 'Data Anggota';

// Ambil semua data user yang berperan sebagai anggota
$stmt = $pdo->prepare("SELECT id, nama, username, role FROM users WHERE role = 'anggota' ORDER BY nama ASC");
$stmt->execute();
$anggota = $stmt->fetchAll();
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

    /* Member Management Styles */
    .member-management {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin-top: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .member-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        position: relative;
    }

    .member-header::after {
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

    .member-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
        background: var(--gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .member-subtitle {
        color: #666;
        font-size: 1rem;
        font-weight: 300;
    }

    .member-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
    }

    .member-table thead {
        background: var(--gradient);
        color: white;
        position: sticky;
        top: 0;
    }

    .member-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .member-table td {
        padding: 12px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .member-table tr:last-child td {
        border-bottom: none;
    }

    .member-table tr:hover {
        background-color: rgba(67, 97, 238, 0.03);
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
        
        .member-management {
            padding: 20px;
        }
        
        .member-title {
            font-size: 1.8rem;
        }
        
        .member-table th, 
        .member-table td {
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
        
        .member-table {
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
            <li><a href="peminjaman.php"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
            <li class="active"><a href="anggota.php"><i class="fas fa-users"></i> Data Anggota</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="member-management">
            <div class="member-header">
                <h1 class="member-title">Data Anggota</h1>
                <p class="member-subtitle">Daftar anggota perpustakaan</p>
            </div>

            <div class="table-responsive">
                <table class="member-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($anggota)): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <i class="fas fa-user-friends"></i>
                                        <h3>Tidak ada anggota terdaftar</h3>
                                        <p>Belum ada anggota yang terdaftar di sistem</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($anggota as $a): ?>
                            <tr>
                                <td><?= $a['id'] ?></td>
                                <td><?= htmlspecialchars($a['username']) ?></td>
                                <td><?= htmlspecialchars($a['nama']) ?></td>
                                <td><?= htmlspecialchars($a['role']) ?></td>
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