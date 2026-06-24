<?php
require_once 'koneksi.php';

if (!isLoggedIn() || !isStaff() || $_SESSION['role'] != 'operator') {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Informasi - SIDesa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar" style="width: 260px; position: fixed; z-index: 1000;">
            <div class="sidebar-header">
                <a href="index.php" class="text-decoration-none">
                    <h4><i class="bi bi-buildings-fill me-2 text-primary"></i>SIDesa</h4>
                </a>
            </div>
            <hr class="border-secondary mb-0">
            <div class="text-center py-3 text-muted" style="font-size: 0.85rem;">
                Login sebagai: <strong class="text-white"><?= strtoupper($_SESSION['role']) ?></strong>
            </div>
            <ul class="nav flex-column mt-2">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link sidebar-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="penduduk.php" class="nav-link sidebar-link"><i class="bi bi-people-fill"></i> Data Penduduk</a>
                </li>
                <li class="nav-item">
                    <a href="surat.php" class="nav-link sidebar-link"><i class="bi bi-file-earmark-text-fill"></i> Layanan Surat</a>
                </li>
                <?php if($_SESSION['role'] == 'operator'): ?>
                <li class="nav-item">
                    <a href="kelola_informasi.php" class="nav-link sidebar-link active"><i class="bi bi-newspaper"></i> Kelola Informasi</a>
                </li>
                <?php endif; ?>
                <li class="nav-item mt-5">
                    <a href="logout.php" class="nav-link sidebar-link text-danger"><i class="bi bi-box-arrow-left"></i> Keluar</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content" style="margin-left: 260px;">
            <div class="top-header animate-fade-in">
                <h5 class="m-0 text-secondary fw-bold">Manajemen Informasi Publik</h5>
                <div class="text-dark fw-bold d-flex align-items-center">
                    <div class="bg-light rounded-circle p-2 me-2 text-primary"><i class="bi bi-person-circle"></i></div>
                    <?= htmlspecialchars($_SESSION['nama']) ?>
                </div>
            </div>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s;">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0"><i class="bi bi-newspaper me-2 text-primary"></i>Kelola Berita & Lowongan</h5>
                    <button class="btn btn-primary-custom" onclick="alert('Fitur tambah berita akan segera hadir!')"><i class="bi bi-plus-circle me-2"></i>Tambah Info Baru</button>
                </div>
                <div class="p-5 text-center">
                    <i class="bi bi-journal-text text-muted mb-3" style="font-size: 3rem;"></i>
                    <h4 class="fw-bold text-dark">Modul Kelola Informasi Dalam Pengembangan</h4>
                    <p class="text-muted">Halaman ini nantinya akan digunakan oleh Operator untuk mengelola postingan Berita Desa dan Lowongan Pekerjaan yang tampil di halaman depan untuk Publik.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
