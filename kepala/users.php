<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['kepala']);

// Tambah user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = $_POST['nama'];
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $password, $nama, $role]);
    
    header('Location: users.php?success=1');
    exit;
}

// Ambil semua user
$stmt = $pdo->query("SELECT * FROM users ORDER BY role, nama");
$users = $stmt->fetchAll();

$page_title = 'Manajemen Pengguna';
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

    /* User Management Styles */
    .user-management {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin-top: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .user-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        position: relative;
    }

    .user-header::after {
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

    .user-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
        background: var(--gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .user-subtitle {
        color: #666;
        font-size: 1rem;
        font-weight: 300;
    }

    .user-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
    }

    .user-table thead {
        background: var(--gradient);
        color: white;
        position: sticky;
        top: 0;
    }

    .user-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .user-table td {
        padding: 12px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .user-table tr:last-child td {
        border-bottom: none;
    }

    .user-table tr:hover {
        background-color: rgba(67, 97, 238, 0.03);
    }

    /* Badge for Roles */
    .role-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .role-kepala {
        background-color: var(--primary-dark);
        color: white;
    }

    .role-petugas {
        background-color: var(--primary);
        color: white;
    }

    .role-anggota {
        background-color: var(--success);
        color: white;
    }

    /* Button Styles */
    .btn {
        padding: 10px 20px;
        border-radius: 5px;
        border: none;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-secondary {
        background: #f0f0f0;
        color: #555;
    }

    .btn-secondary:hover {
        background: #e0e0e0;
    }

    .btn-danger {
        background: var(--accent);
        color: white;
    }

    .btn-danger:hover {
        background: #d91a6d;
    }

    /* Alert Styles */
    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .alert-success {
        background-color: rgba(76, 201, 240, 0.2);
        color: #0d6a7e;
        border-left: 4px solid var(--success);
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1001;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        width: 90%;
        max-width: 500px;
        margin: 50px auto;
        overflow: hidden;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: var(--gradient);
        color: white;
    }

    .modal-header h2 {
        margin: 0;
        font-size: 1.5rem;
    }

    .close {
        font-size: 1.8rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.2s;
    }

    .close:hover {
        color: var(--accent);
    }

    .modal-body {
        padding: 20px;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-family: 'Poppins', sans-serif;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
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
        
        .user-management {
            padding: 20px;
        }
        
        .user-title {
            font-size: 1.8rem;
        }
        
        .user-table th, 
        .user-table td {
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
        
        .user-table {
            display: block;
            overflow-x: auto;
        }
        
        .main-nav ul {
            flex-direction: column;
        }
        
        .main-nav li.active::after {
            display: none;
        }
        
        .modal-content {
            width: 95%;
            margin: 20px auto;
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
            <li><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li class="active"><a href="users.php"><i class="fas fa-user-cog"></i> Manajemen Pengguna</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="user-management">
            <div class="user-header">
                <h1 class="user-title">Manajemen Pengguna</h1>
                <p class="user-subtitle">Kelola semua pengguna sistem perpustakaan</p>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Pengguna berhasil ditambahkan!
                </div>
            <?php endif; ?>

            <button class="btn btn-primary mb-3" onclick="document.getElementById('tambahUserModal').style.display='block'">
                <i class="fas fa-user-plus"></i> Tambah Pengguna
            </button>

            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-user-friends"></i>
                                        <h3>Tidak ada pengguna terdaftar</h3>
                                        <p>Belum ada pengguna yang terdaftar di sistem</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['nama']) ?></td>
                                <td>
                                    <span class="role-badge role-<?= $user['role'] ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Tambah User -->
    <div id="tambahUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</h2>
                <span class="close" onclick="document.getElementById('tambahUserModal').style.display='none'">&times;</span>
            </div>
            <div class="modal-body">
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" class="form-control" required>
                            <option value="kepala">Kepala Perpustakaan</option>
                            <option value="petugas">Petugas</option>
                            <option value="anggota">Anggota</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" onclick="document.getElementById('tambahUserModal').style.display='none'" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" name="tambah_user" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('tambahUserModal')) {
                document.getElementById('tambahUserModal').style.display = "none";
            }
        }
    });
    </script>
</body>
</html>