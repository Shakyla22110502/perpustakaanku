<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole(['petugas']);
?>

<?php include '../includes/header.php'; ?>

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

body {
    font-family: 'Poppins', sans-serif;
    color: var(--dark);
    min-height: 100vh;
    background-color: #f5f7fb;
    overflow-x: hidden;
}

/* Sidebar styling */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 250px;
    background: white;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    transition: all 0.3s;
    transform: translateX(0);
    padding: 0 15px;
}

.sidebar-header {
    padding: 20px 15px;
    background: var(--gradient);
    color: white;
    text-align: center;
    margin: 0 -15px 15px -15px;
}

.sidebar-header h3 {
    margin: 0;
    font-weight: 600;
    font-size: 1.3rem;
}

.sidebar-menu {
    padding: 0 0 20px 0;
}

.sidebar-menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin-bottom: 8px;
}

.sidebar-menu li a {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: #555;
    text-decoration: none;
    transition: all 0.3s;
    border-left: 3px solid transparent;
    border-radius: 6px;
}

.sidebar-menu li a:hover,
.sidebar-menu li a.active {
    background: rgba(67, 97, 238, 0.1);
    color: var(--primary);
    border-left: 3px solid var(--primary);
}

.sidebar-menu li a i {
    margin-right: 12px;
    width: 20px;
    text-align: center;
    font-size: 1.1rem;
}

/* Main content area */
.main-content {
    margin-left: 250px;
    padding: 20px 0;
}

/* Top navbar */
.top-navbar {
    background: white;
    padding: 15px 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
}

.user-info {
    display: flex;
    align-items: center;
}

.user-info img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
}

.user-info .user-details small {
    display: block;
    color: #777;
    font-size: 0.8rem;
}

/* Dashboard styling */
.dashboard-container {
    background: white;
    border-radius: 10px;
    padding: 20px 30px; /* Diubah dari 30px menjadi 20px atas-bawah */
    margin: 20px auto; /* Diubah dari 30px menjadi 20px atas-bawah */
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    animation: fadeInUp 0.6s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dashboard-header {
    text-align: center;
    margin-bottom: 20px; /* Diubah dari 40px menjadi 20px */
    padding-bottom: 20px;
    background: var(--gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    position: relative;
}

.dashboard-header::after {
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

.dashboard-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    letter-spacing: -0.5px;
}

.dashboard-subtitle {
    color: #666;
    font-size: 1.1rem;
    font-weight: 300;
}

.dashboard-card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 25px;
    text-align: center;
    box-shadow: 0 10px 20px rgba(67, 97, 238, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    border: none;
    z-index: 1;
}

.dashboard-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--gradient);
}

.dashboard-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--gradient-light);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: -1;
}

.dashboard-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(67, 97, 238, 0.2);
}

.dashboard-card:hover::after {
    opacity: 1;
}

.dashboard-card h3 {
    font-size: 3rem;
    color: var(--primary-dark);
    margin-bottom: 10px;
    font-weight: 700;
    position: relative;
    display: inline-block;
}

.dashboard-card h3::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 3px;
    background: var(--primary-light);
    border-radius: 3px;
}

.dashboard-card p {
    margin: 0;
    color: #666;
    font-size: 1.1rem;
    font-weight: 500;
}

.dashboard-card i {
    font-size: 3rem;
    margin-bottom: 20px;
    background: var(--gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    display: inline-block;
}

.welcome-alert {
    background: white;
    border-radius: 12px;
    padding: 20px 25px;
    color: var(--dark);
    margin-top: 40px;
    display: flex;
    align-items: center;
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
    border-left: 5px solid var(--primary);
    transition: all 0.3s ease;
}

.welcome-alert:hover {
    transform: translateX(5px);
    box-shadow: 0 8px 25px rgba(67, 97, 238, 0.15);
}

.welcome-alert i {
    font-size: 2.5rem;
    margin-right: 20px;
    background: var(--gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.welcome-alert-content h4 {
    font-size: 1.3rem;
    margin-bottom: 5px;
    color: var(--primary-dark);
}

.welcome-alert-content p {
    margin: 0;
    color: #666;
    font-size: 0.95rem;
}

.welcome-alert-content strong {
    color: var(--primary);
}

/* Floating animation */
@keyframes floating {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

.floating {
    animation: floating 3s ease-in-out infinite;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 250px;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0;
    }
    
    .dashboard-container {
        padding: 20px;
        margin: 20px auto;
    }
    
    .dashboard-title {
        font-size: 2rem;
    }
    
    .dashboard-card {
        padding: 20px;
    }
    
    .dashboard-card h3 {
        font-size: 2.5rem;
    }
    
    .welcome-alert {
        flex-direction: column;
        text-align: center;
    }
    
    .welcome-alert i {
        margin-right: 0;
        margin-bottom: 15px;
    }
}

/* Toggle button for mobile */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--primary);
    cursor: pointer;
}

@media (max-width: 768px) {
    .menu-toggle {
        display: block;
    }
}
</style>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h3>Perpustakaan Digital</h3>
    </div>
    <div class="sidebar-menu">
        <ul>
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="buku.php"><i class="fas fa-book"></i> Manajemen Buku</a></li>
            <li><a href="peminjaman.php"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
            <li><a href="anggota.php"><i class="fas fa-users"></i> Anggota</a></li>
            <li><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li><a href="../includes/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <!-- <button class="menu-toggle">
            <i class="fas fa-bars"></i>
        </button> -->
        <div class="user-info">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=4361ee&color=fff" alt="User">
            <div class="user-details">
                <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
                <small>Petugas Perpustakaan</small>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard Petugas</h1>
            <p class="dashboard-subtitle">Manajemen Sistem Perpustakaan Digital</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="dashboard-card">
                    <i class="fas fa-book floating"></i>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM buku");
                    $total_buku = $stmt->fetchColumn();
                    ?>
                    <h3><?= number_format($total_buku) ?></h3>
                    <p>Total Koleksi Buku</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dashboard-card">
                    <i class="fas fa-exchange-alt floating"></i>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'");
                    $total_peminjaman = $stmt->fetchColumn();
                    ?>
                    <h3><?= number_format($total_peminjaman) ?></h3>
                    <p>Peminjaman Aktif</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="dashboard-card">
                    <i class="fas fa-users floating"></i>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                    $total_anggota = $stmt->fetchColumn();
                    ?>
                    <h3><?= number_format($total_anggota) ?></h3>
                    <p>Anggota Terdaftar</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dashboard-card">
                    <i class="fas fa-clock floating"></i>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE tanggal_kembali < CURDATE() AND status = 'dipinjam'");
                    $total_terlambat = $stmt->fetchColumn();
                    ?>
                    <h3><?= number_format($total_terlambat) ?></h3>
                    <p>Keterlambatan</p>
                </div>
            </div>
        </div>

        <div class="welcome-alert">
            <i class="fas fa-user-cog floating"></i>
            <div class="welcome-alert-content">
                <h4>Selamat Bekerja, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>!</h4>
                <p>Anda login sebagai <strong>Petugas Perpustakaan</strong> | Terakhir login: <?= date('d F Y H:i') ?></p>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle sidebar on mobile
document.querySelector('.menu-toggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});
</script>

<?php include '../includes/footer.php'; ?>