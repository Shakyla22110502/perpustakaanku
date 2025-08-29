<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
checkRole(['petugas']);
$page_title = 'Manajemen Buku';

// Handle Add Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_buku'])) {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $isbn = $_POST['isbn'] ?? null;
    $jumlah = $_POST['jumlah'];

    $stmt = $pdo->prepare("INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, isbn, jumlah) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$judul, $pengarang, $penerbit, $tahun_terbit, $isbn, $jumlah]);

    $_SESSION['success'] = "Buku berhasil ditambahkan";
    header('Location: buku.php');
    exit;
}

// Handle Update Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_buku'])) {
    $id = $_POST['book_id'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $isbn = $_POST['isbn'] ?? null;
    $jumlah = $_POST['jumlah'];

    $stmt = $pdo->prepare("UPDATE buku SET judul = ?, pengarang = ?, penerbit = ?, tahun_terbit = ?, isbn = ?, jumlah = ? WHERE id = ?");
    $stmt->execute([$judul, $pengarang, $penerbit, $tahun_terbit, $isbn, $jumlah, $id]);

    $_SESSION['success'] = "Buku berhasil diperbarui";
    header('Location: buku.php');
    exit;
}

// Handle Delete Book
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $stmt = $pdo->prepare("DELETE FROM buku WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['success'] = "Buku berhasil dihapus";
    header('Location: buku.php');
    exit;
}

// Get Book Data
$stmt = $pdo->query("SELECT * FROM buku ORDER BY judul");
$buku = $stmt->fetchAll();

// Get Single Book for Edit
$edit_book = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_book = $stmt->fetch();
}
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

    .add-book-btn {
        background: var(--gradient);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
    }

    .add-book-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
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

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        margin: 0 3px;
    }

    .action-btn:hover {
        background: var(--primary);
        color: white;
        transform: scale(1.1);
    }

    .action-btn.delete {
        background: rgba(247, 37, 133, 0.1);
        color: var(--accent);
    }

    .action-btn.delete:hover {
        background: var(--accent);
        color: white;
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-container {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        transform: translateY(20px);
        transition: transform 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .modal-overlay.active .modal-container {
        transform: translateY(0);
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary-dark);
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #999;
        cursor: pointer;
        padding: 5px;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 15px;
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

    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-outline {
        background: transparent;
        border: 1px solid #ddd;
        color: #555;
    }

    .btn-outline:hover {
        background: #f5f5f5;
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
        
        .action-btn {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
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
        
        .add-book-btn span {
            display: none;
        }
        
        .add-book-btn i {
            margin-right: 0;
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
            <li class="active"><a href="buku.php"><i class="fas fa-book"></i> Manajemen Buku</a></li>
            <li><a href="peminjaman.php"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="book-management">
            <div class="book-header">
                <h1 class="book-title">Manajemen Buku</h1>
                <p class="book-subtitle">Kelola koleksi buku perpustakaan dengan mudah</p>
            </div>

            <!-- Success Message -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <div><?= $_SESSION['success'] ?></div>
                    <button class="alert-close">&times;</button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <div class="flex justify-end mb-6">
                <button id="openModalBtn" class="add-book-btn">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Buku</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="book-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($buku)): ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-book-open"></i>
                                        <h3>Tidak ada buku tersedia</h3>
                                        <p>Mulai tambahkan buku pertama Anda</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($buku as $book): ?>
                            <tr>
                                <td class="font-medium text-gray-700"><?= $book['id'] ?></td>
                                <td><?= htmlspecialchars($book['judul']) ?></td>
                                <td><?= htmlspecialchars($book['pengarang']) ?></td>
                                <td><?= htmlspecialchars($book['penerbit']) ?></td>
                                <td class="text-center"><?= $book['tahun_terbit'] ?></td>
                                <td class="text-center"><?= $book['jumlah'] ?></td>
                                <td class="text-center">
                                    <a href="buku.php?edit=<?= $book['id'] ?>" class="action-btn edit-btn">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="buku.php?delete=<?= $book['id'] ?>" class="action-btn delete delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Book Modal -->
    <div class="modal-overlay <?= isset($_GET['edit']) ? 'active' : '' ?>" id="bookModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 class="modal-title"><?= isset($edit_book) ? 'Edit Buku' : 'Tambah Buku Baru' ?></h3>
                <button class="modal-close" id="closeModalBtn">&times;</button>
            </div>
            <form method="POST" action="buku.php">
                <div class="modal-body">
                    <?php if (isset($edit_book)): ?>
                        <input type="hidden" name="book_id" value="<?= $edit_book['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="judul" class="form-control" 
                               value="<?= isset($edit_book) ? htmlspecialchars($edit_book['judul']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" 
                               value="<?= isset($edit_book) ? htmlspecialchars($edit_book['pengarang']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" 
                               value="<?= isset($edit_book) ? htmlspecialchars($edit_book['penerbit']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" 
                               value="<?= isset($edit_book) ? $edit_book['tahun_terbit'] : '' ?>" 
                               required min="1900" max="<?= date('Y') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">ISBN (opsional)</label>
                        <input type="text" name="isbn" class="form-control" 
                               value="<?= isset($edit_book) ? htmlspecialchars($edit_book['isbn']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" 
                               value="<?= isset($edit_book) ? $edit_book['jumlah'] : '1' ?>" 
                               required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" id="cancelBtn">Batal</button>
                    <button type="submit" name="<?= isset($edit_book) ? 'update_buku' : 'tambah_buku' ?>" class="btn btn-primary">
                        <?= isset($edit_book) ? 'Update' : 'Simpan' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Modal functionality
    const modal = document.getElementById('bookModal');
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    function openModal() {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
        
        // Remove edit parameter from URL
        if (window.location.href.includes('edit=')) {
            history.replaceState(null, null, window.location.pathname);
        }
    }

    // Open modal if in edit mode
    <?php if (isset($_GET['edit'])): ?>
        window.addEventListener('load', openModal);
    <?php endif; ?>

    openModalBtn.addEventListener('click', openModal);
    closeModalBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // Close modal when clicking outside
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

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