<?php
$page_title = isset($page_title) ? $page_title : 'Sistem Perpustakaan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="<?php echo isset($_SESSION['user_id']) ? 'sidebar-open' : ''; ?>">
    <?php if (isset($_SESSION['user_id'])): ?>
    <header class="header">
        <div class="header-container container">
            <button class="sidebar-toggle md:hidden mr-2">
                <i class="fas fa-bars"></i>
            </button>
            
            <a href="../index.php" class="logo">
                <img src="../assets/images/logo.png" alt="Logo">
                <span>LibraTech</span>
            </a>
            
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <button class="notification-btn p-2 rounded-full hover:bg-gray-100">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-0 right-0 h-2 w-2 rounded-full bg-red-500"></span>
                    </button>
                </div>
                
                <div class="relative">
                    <button class="user-menu-btn flex items-center space-x-2">
                        <div class="h-8 w-8 rounded-full bg-primary-light flex items-center justify-center text-white font-bold">
                            <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                        </div>
                        <span class="hidden md:inline"><?php echo $_SESSION['nama']; ?></span>
                        <i class="fas fa-chevron-down text-xs hidden md:inline"></i>
                    </button>
                    
                    <div class="user-menu absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="../logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <aside class="sidebar">
        <div class="sidebar-menu">
            <div class="px-4 py-3 border-b border-gray-200">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Menu Utama</div>
            </div>
            
            <a href="../<?php echo $_SESSION['role']; ?>/dashboard.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <?php if ($_SESSION['role'] === 'kepala'): ?>
                <a href="../kepala/users.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Manajemen User</span>
                </a>
                <a href="../kepala/laporan.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
            
            <?php elseif ($_SESSION['role'] === 'petugas'): ?>
                <a href="../petugas/buku.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'buku.php' ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i>
                    <span>Manajemen Buku</span>
                </a>
                <a href="../petugas/peminjaman.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'peminjaman.php' ? 'active' : ''; ?>">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Peminjaman</span>
                </a>
            
            <?php elseif ($_SESSION['role'] === 'anggota'): ?>
                <a href="../anggota/pinjam.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'pinjam.php' ? 'active' : ''; ?>">
                    <i class="fas fa-book-open"></i>
                    <span>Pinjam Buku</span>
                </a>
                <a href="../anggota/riwayat.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'riwayat.php' ? 'active' : ''; ?>">
                    <i class="fas fa-history"></i>
                    <span>Riwayat</span>
                </a>
            <?php endif; ?>
        </div>
    </aside>
    
    <main class="main-content">
        <div class="container">
<?php endif; ?>