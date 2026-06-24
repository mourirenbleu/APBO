<?php
require_once 'koneksi.php';

if (!isLoggedIn() || !isStaff()) {
    header("Location: login.php");
    exit;
}

// Get counts
$count_penduduk = $conn->query("SELECT COUNT(*) as total FROM user")->fetch_assoc()['total'];
$count_kk = $conn->query("SELECT COUNT(*) as total FROM family_card")->fetch_assoc()['total'];
$count_surat = $conn->query("SELECT COUNT(*) as total FROM letter")->fetch_assoc()['total'];
$count_menunggu = $conn->query("SELECT COUNT(*) as total FROM letter WHERE letter_status='Menunggu'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIDesa</title>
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
                    <a href="dashboard.php" class="nav-link sidebar-link active"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="penduduk.php" class="nav-link sidebar-link"><i class="bi bi-people-fill"></i> Data Penduduk</a>
                </li>
                <li class="nav-item">
                    <a href="surat.php" class="nav-link sidebar-link">
                        <i class="bi bi-file-earmark-text-fill"></i> Layanan Surat
                        <?php if($count_menunggu > 0): ?>
                            <span class="badge bg-danger ms-auto rounded-pill"><?= $count_menunggu ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if($_SESSION['role'] == 'operator'): ?>
                <li class="nav-item">
                    <a href="kelola_informasi.php" class="nav-link sidebar-link"><i class="bi bi-newspaper"></i> Kelola Informasi</a>
                </li>
                <?php endif; ?>
                
                <?php if($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item">
                    <a href="laporan.php" class="nav-link sidebar-link"><i class="bi bi-bar-chart-fill"></i> Laporan Sistem</a>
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
                <h5 class="m-0 text-secondary fw-bold">Overview Dashboard</h5>
                <div class="text-dark fw-bold d-flex align-items-center">
                    <div class="bg-light rounded-circle p-2 me-2 text-primary"><i class="bi bi-person-circle"></i></div>
                    <?= htmlspecialchars($_SESSION['nama']) ?>
                </div>
            </div>

            <div class="row g-4 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="col-md-3">
                    <div class="stat-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-2">Total Penduduk</h6>
                                <h2 class="mb-0 fw-bold" style="color: var(--text-main);"><?= $count_penduduk ?></h2>
                            </div>
                            <div class="stat-icon"><i class="bi bi-people"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card p-4" style="--primary-color: #f59e0b;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-2">Kartu Keluarga</h6>
                                <h2 class="mb-0 fw-bold" style="color: var(--text-main);"><?= $count_kk ?></h2>
                            </div>
                            <div class="stat-icon" style="color: #f59e0b; background: rgba(245, 158, 11, 0.1);"><i class="bi bi-card-heading"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card p-4" style="--primary-color: #3b82f6;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-2">Total Surat</h6>
                                <h2 class="mb-0 fw-bold" style="color: var(--text-main);"><?= $count_surat ?></h2>
                            </div>
                            <div class="stat-icon" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1);"><i class="bi bi-envelope-paper"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card p-4" style="--primary-color: #ef4444;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-2">Menunggu Proses</h6>
                                <h2 class="mb-0 fw-bold" style="color: var(--text-main);"><?= $count_menunggu ?></h2>
                            </div>
                            <div class="stat-icon" style="color: #ef4444; background: rgba(239, 68, 68, 0.1);"><i class="bi bi-hourglass-split"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5 g-4 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="col-lg-8">
                    <div class="glass-card p-4 h-100">
                        <h5 class="fw-bold mb-4">Grafik Layanan (Dummy)</h5>
                        <div style="height: 300px; background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 15px; display:flex; align-items:center; justify-content:center; color:#94a3b8;">
                            Area Grafik
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="glass-card p-4 h-100">
                        <h5 class="fw-bold mb-4">Aktivitas Terbaru</h5>
                        <ul class="list-unstyled text-muted">
                            <li class="mb-3 border-bottom pb-2">
                                <div class="fw-semibold text-dark">Surat Keterangan Domisili</div>
                                <small>Oleh: Ahmad Fauzi - 1 Jam yang lalu</small>
                            </li>
                            <li class="mb-3 border-bottom pb-2">
                                <div class="fw-semibold text-dark">Update Data Penduduk</div>
                                <small>Oleh: Admin - 3 Jam yang lalu</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
