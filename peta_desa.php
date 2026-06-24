<?php
require_once 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Desa - SIDesa</title>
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
                    <li class="nav-item"><a class="nav-link active" href="peta_desa.php">Peta Desa</a></li>
                    <li class="nav-item"><a class="nav-link" href="lowongan.php">Lowongan</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="index.php" class="btn btn-outline-primary rounded-pill px-4">Kembali</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 animate-fade-in">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase tracking-wide">Peta Interaktif</h6>
            <h2 class="fw-bold" style="color: var(--dark-bg);">Jelajahi Wilayah Desa Kami</h2>
            <p class="text-muted">Temukan fasilitas umum, batas administrasi, dan lokasi penting lainnya di desa.</p>
        </div>

        <div class="glass-card p-2" style="height: 600px;">
            <!-- Using an embedded Google Map as an interactive map representation -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15843.518880228026!2d107.60495355!3d-6.90389335!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1714032152345!5m2!1sen!2sid" 
                width="100%" 
                height="100%" 
                style="border:0; border-radius: 15px;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        
        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div style="width:50px; height:50px; background: rgba(0, 156, 148, 0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color: var(--primary-color); font-size:1.5rem; margin-right:15px;">
                        <i class="bi bi-bank"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Kantor Desa</h6>
                        <small class="text-muted">Pusat Layanan Administrasi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div style="width:50px; height:50px; background: rgba(245, 158, 11, 0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color: var(--secondary-color); font-size:1.5rem; margin-right:15px;">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Puskesmas</h6>
                        <small class="text-muted">Fasilitas Kesehatan Utama</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div style="width:50px; height:50px; background: rgba(220, 38, 38, 0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color: #dc2626; font-size:1.5rem; margin-right:15px;">
                        <i class="bi bi-book"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Sekolah</h6>
                        <small class="text-muted">Fasilitas Pendidikan Tingkat Dasar</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
