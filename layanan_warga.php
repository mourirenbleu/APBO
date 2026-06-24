<?php
require_once 'koneksi.php';

if (!isLoggedIn() || isStaff()) {
    header("Location: login_warga.php");
    exit;
}

$id_penduduk = $_SESSION['penduduk_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajukan_surat'])) {
    $jenis_surat = $conn->real_escape_string($_POST['jenis_surat']);
    $keperluan = $conn->real_escape_string($_POST['keperluan']);
    
    // Generate nomor surat otomatis
    $tahun = date('Y');
    $bulan = date('m');
    $rand = rand(100, 999);
    $nomor_surat = "$rand/SK/$bulan/$tahun";
    
    $nama_penduduk = $_SESSION['nama'];
    $tanggal = date('Y-m-d');
    
    $query = "INSERT INTO letter (letter_number, letter_type, user_id, letter_purpose, letter_status, letter_date) 
              VALUES ('$nomor_surat', '$jenis_surat', '$id_penduduk', '$keperluan', 'Menunggu', '$tanggal')";
              
    if ($conn->query($query)) {
        $msg = "Pengajuan surat berhasil dikirim!";
        $msg_type = "success";
    } else {
        $msg = "Gagal mengajukan surat.";
        $msg_type = "danger";
    }
}

// Fetch Riwayat Surat
$riwayat_surat = $conn->query("SELECT * FROM letter WHERE user_id = '$id_penduduk' ORDER BY letter_id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Mandiri Warga - SIDesa</title>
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
                    <li class="nav-item ms-lg-3">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle rounded-pill fw-semibold border" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle text-primary me-2"></i> <?= htmlspecialchars($_SESSION['nama']) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:15px;">
                                <li><a class="dropdown-item text-danger py-2 fw-semibold" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 animate-fade-in">
        <div class="row g-4">
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div class="glass-card p-4">
                    <div class="text-center mb-4">
                        <div style="width: 80px; height: 80px; border-radius:50%; background: #009C94; color:white; font-size:2.5rem; display:flex; align-items:center; justify-content:center; margin:0 auto;">
                            <i class="bi bi-person"></i>
                        </div>
                        <h4 class="fw-bold mt-3"><?= htmlspecialchars($_SESSION['nama']) ?></h4>
                        <span class="badge bg-light text-dark border">NIK: <?= htmlspecialchars($_SESSION['nik']) ?></span>
                    </div>
                    <hr>
                    <h6 class="fw-bold text-muted mb-3">Panduan Layanan</h6>
                    <ul class="list-unstyled text-muted" style="font-size:0.9rem;">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pilih jenis surat yang dibutuhkan.</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Isi keperluan dengan jelas.</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pantau status surat di tabel riwayat.</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Ambil surat fisik di kantor desa jika status "Selesai" (atau cetak mandiri jika diizinkan).</li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-8">
                
                <?php if(isset($msg)): ?>
                    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show rounded-4" role="alert">
                        <?= $msg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Form Pengajuan -->
                <div class="glass-card p-4 mb-4 border-top border-primary border-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-file-earmark-plus-fill text-primary me-2"></i>Buat Pengajuan Surat Baru</h5>
                    <form method="POST" action="">
                        <input type="hidden" name="ajukan_surat" value="1">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted">Jenis Surat</label>
                                <select name="jenis_surat" class="form-select" style="border-radius:10px; padding:12px;" required>
                                    <option value="">-- Pilih Surat --</option>
                                    <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                                    <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
                                    <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                                    <option value="Surat Pengantar SKCK">Surat Pengantar SKCK</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold text-muted">Keperluan / Keterangan Tambahan</label>
                                <textarea name="keperluan" class="form-control" rows="3" style="border-radius:10px;" required placeholder="Misal: Persyaratan Melamar Kerja"></textarea>
                            </div>
                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-primary-custom px-4"><i class="bi bi-send-fill me-2"></i>Kirim Pengajuan</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Riwayat Surat -->
                <div class="table-wrapper">
                    <h5 class="fw-bold mb-4"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pengajuan Saya</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>No Surat</th>
                                    <th>Jenis Surat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($riwayat_surat->num_rows > 0): ?>
                                    <?php while($row = $riwayat_surat->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($row['letter_date'])) ?></td>
                                        <td class="fw-semibold text-dark"><?= $row['letter_number'] ?></td>
                                        <td><?= $row['letter_type'] ?></td>
                                        <td>
                                            <?php
                                                $status = strtolower($row['letter_status']);
                                                echo "<span class='badge-status $status'>{$row['letter_status']}</span>";
                                            ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat pengajuan surat.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
