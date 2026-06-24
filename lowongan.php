<?php
require_once 'koneksi.php';

// Fetch Lowongan
$lowongan_result = $conn->query("SELECT * FROM job_vacancy WHERE job_status = 'Buka' ORDER BY job_post_date DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Kerja - SIDesa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-buildings-fill me-2"></i>SIDesa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="peta_desa.php">Peta Desa</a></li>
                    <li class="nav-item"><a class="nav-link active" href="lowongan.php">Lowongan</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="index.php" class="btn btn-outline-primary rounded-pill px-4">Kembali</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 animate-fade-in">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase tracking-wide">Peluang Karir</h6>
            <h2 class="fw-bold" style="color: var(--dark-bg);">Info Lowongan Kerja Terkini</h2>
            <p class="text-muted">Temukan peluang pekerjaan yang sesuai dengan minat dan keahlian Anda di sekitar desa dan perusahaan mitra.</p>
        </div>

        <div class="row g-4">
            <?php if($lowongan_result && $lowongan_result->num_rows > 0): ?>
                <?php while($row = $lowongan_result->fetch_assoc()): ?>
                <div class="col-lg-6">
                    <div class="glass-card p-4 h-100 border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['job_position']) ?></h5>
                                <h6 class="text-primary fw-semibold"><i class="bi bi-building me-1"></i><?= htmlspecialchars($row['job_company']) ?></h6>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-2">Buka</span>
                        </div>
                        
                        <div class="mb-3">
                            <span class="text-muted me-3" style="font-size:0.9rem;"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($row['job_location']) ?></span>
                            <span class="text-muted" style="font-size:0.9rem;"><i class="bi bi-calendar-event-fill text-warning me-1"></i>Batas: <?= date('d M Y', strtotime($row['job_deadline_date'])) ?></span>
                        </div>
                        
                        <p class="text-muted" style="font-size:0.95rem; line-height: 1.6;">
                            <?= nl2br(htmlspecialchars($row['job_description'])) ?>
                        </p>
                        
                        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                            <small class="text-muted">Diposting: <?= date('d M Y', strtotime($row['job_post_date'])) ?></small>
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" onclick="alert('Silakan kunjungi kantor desa atau hubungi perusahaan terkait untuk melamar.')">Cara Melamar</button>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div style="font-size: 4rem; color: #cbd5e1;"><i class="bi bi-briefcase"></i></div>
                    <h5 class="text-muted mt-3">Belum ada lowongan kerja saat ini.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
