<?php
require_once 'koneksi.php';

// Fetch Berita
$berita_result = $conn->query("SELECT * FROM news ORDER BY news_publish_date DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Desa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Hero Section Enhancements */
        .hero {
            position: relative;
            background: url('assets/kantor_desa_sandik.png') center/cover no-repeat;
            color: white;
            padding: 150px 0;
            text-align: center;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(17, 28, 68, 0.9) 0%, rgba(0, 156, 148, 0.7) 100%);
        }
        .hero .container {
            position: relative;
            z-index: 1;
        }
        .hero h1 {
            font-size: 3.5rem;
            text-shadow: 0 4px 15px rgba(0,0,0,0.3);
            margin-bottom: 20px;
        }
        
        /* Navbar Enhancements */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-soft);
            padding: 15px 0;
            transition: var(--transition);
        }
        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 800;
            font-size: 1.6rem;
        }
        .nav-link {
            color: var(--text-main) !important;
            font-weight: 600;
            margin: 0 10px;
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 50%;
            background-color: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        /* Features Section */
        .feature-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            height: 100%;
            border: 1px solid #f1f5f9;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-color);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(0, 156, 148, 0.1);
            color: var(--primary-color);
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        /* Footer */
        .footer {
            background: var(--dark-bg);
            color: #cbd5e1;
            padding: 40px 0 20px;
        }
        .footer-brand {
            color: var(--white);
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
    </style>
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="peta_desa.php">Peta Desa</a></li>
                    <li class="nav-item"><a class="nav-link" href="lowongan.php">Lowongan</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <?php if(isLoggedIn()): ?>
                            <?php if(isStaff()): ?>
                                <a href="dashboard.php" class="btn btn-primary-custom px-4"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
                            <?php else: ?>
                                <a href="layanan_warga.php" class="btn btn-primary-custom px-4"><i class="bi bi-person-fill me-2"></i>Layanan Warga</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="dropdown">
                                <button class="btn btn-primary-custom dropdown-toggle px-4" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:15px;">
                                    <li><a class="dropdown-item py-2 fw-semibold" href="login_warga.php"><i class="bi bi-person me-2 text-primary"></i>Portal Warga</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2 fw-semibold" href="login.php"><i class="bi bi-shield-lock me-2 text-warning"></i>Portal Petugas</a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container animate-fade-in">
            <h1 class="fw-bold">Selamat Datang di SIDesa</h1>
            <p class="lead mb-5" style="max-width: 800px; margin: 0 auto; color: #e2e8f0;">Digitalisasi Tata Kelola Desa dan Layanan Publik. Mewujudkan desa yang lebih mandiri, transparan, dan terintegrasi untuk kesejahteraan bersama.</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="login_warga.php" class="btn btn-warning px-5 py-3 rounded-pill fw-bold" style="color: #6a3e03;"><i class="bi bi-file-text-fill me-2"></i>Buat Surat Online</a>
                <a href="#fitur" class="btn btn-outline-light px-5 py-3 rounded-pill fw-bold">Jelajahi Fitur</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase tracking-wide">Layanan Kami</h6>
                <h2 class="fw-bold" style="color: var(--dark-bg);">Fasilitas Sistem Informasi Desa</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-file-earmark-text"></i></div>
                        <h5 class="fw-bold mb-3">Layanan Administrasi</h5>
                        <p class="text-muted">Pengajuan surat menyurat secara online tanpa perlu datang fisik ke kantor desa. Lebih cepat dan efisien.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-map"></i></div>
                        <h5 class="fw-bold mb-3">Peta Interaktif</h5>
                        <p class="text-muted">Jelajahi wilayah desa, fasilitas umum, dan batas administrasi dengan mudah melalui peta digital.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-briefcase"></i></div>
                        <h5 class="fw-bold mb-3">Info Lowongan Kerja</h5>
                        <p class="text-muted">Dapatkan informasi peluang kerja terbaru yang tersedia di sekitar desa maupun perusahaan mitra.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase tracking-wide">Informasi</h6>
                    <h2 class="fw-bold" style="color: var(--dark-bg);">Kabar Desa Terbaru</h2>
                </div>
                <a href="#" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua</a>
            </div>
            
            <div class="row g-4">
                <?php if($berita_result && $berita_result->num_rows > 0): ?>
                    <?php while($row = $berita_result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; overflow:hidden;">
                            <img src="https://images.unsplash.com/photo-1577563908411-50cb98976fea?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Berita" style="height:200px; object-fit:cover;">
                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <span class="badge bg-light text-primary"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($row['news_publish_date'])) ?></span>
                                </div>
                                <h5 class="fw-bold text-dark mb-3"><?= htmlspecialchars($row['news_title']) ?></h5>
                                <p class="text-muted" style="font-size: 0.95rem;"><?= htmlspecialchars(substr($row['news_content'], 0, 100)) ?>...</p>
                                <a href="#" class="text-primary text-decoration-none fw-bold mt-auto d-inline-block">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted py-5">Belum ada kabar terbaru.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="footer-brand"><i class="bi bi-buildings-fill me-2 text-primary"></i>SIDesa</div>
                    <p class="mb-4 pe-lg-5">Sistem Informasi Desa bertujuan untuk mewujudkan desa yang mandiri, sejahtera, dan terintegrasi secara digital untuk pelayanan masyarakat yang lebih baik.</p>
                </div>
                <div class="col-lg-3">
                    <h5 class="text-white fw-bold mb-4">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Profil Desa</a></li>
                        <li class="mb-2"><a href="peta_desa.php" class="text-decoration-none text-muted">Peta Desa</a></li>
                        <li class="mb-2"><a href="lowongan.php" class="text-decoration-none text-muted">Lowongan Kerja</a></li>
                        <li class="mb-2"><a href="login_warga.php" class="text-decoration-none text-muted">Layanan Mandiri Warga</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-white fw-bold mb-4">Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="bi bi-geo-alt-fill text-primary me-3 fs-5"></i> <span>Jl. Raya Sandik, Kantor Desa<br>Kecamatan Batu Layar, Lombok Barat, NTB 83355</span></li>
                        <li class="mb-3 d-flex"><i class="bi bi-telephone-fill text-primary me-3 fs-5"></i> <span>+62 812-3456-7890</span></li>
                        <li class="mb-3 d-flex"><i class="bi bi-envelope-fill text-primary me-3 fs-5"></i> <span>info@sidesa.id</span></li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1)">
            <div class="text-center pt-3 pb-2">
                <p class="mb-0">&copy; <?= date('Y') ?> Sistem Informasi Desa. Dibuat dengan dedikasi tinggi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
