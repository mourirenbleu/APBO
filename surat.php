<?php
require_once 'koneksi.php';

if (!isLoggedIn() || !isStaff()) {
    header("Location: login.php");
    exit;
}

// Handle Update Status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_surat']) && isset($_POST['status_baru'])) {
    $id_surat = (int)$_POST['id_surat'];
    $status_baru = $_POST['status_baru'];
    
    $valid_status = false;
    // Authorization check logic: Admin can set to 'Selesai' or 'Ditolak', Operator to 'Diproses'
    if ($_SESSION['role'] == 'admin' && in_array($status_baru, ['Selesai', 'Ditolak'])) {
        $valid_status = true;
    } else if ($_SESSION['role'] == 'operator' && $status_baru == 'Diproses') {
        $valid_status = true;
    }
    
    if ($valid_status) {
        $status_baru_safe = $conn->real_escape_string($status_baru);
        $conn->query("UPDATE letter SET letter_status='$status_baru_safe' WHERE letter_id=$id_surat");
        header("Location: surat.php?msg=updated");
        exit;
    }
}

$surat_result = $conn->query("SELECT s.*, p.user_name as nama_penduduk, p.user_nik as nik FROM letter s LEFT JOIN user p ON s.user_id = p.user_id ORDER BY s.letter_id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Surat - SIDesa</title>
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
                    <a href="surat.php" class="nav-link sidebar-link active"><i class="bi bi-file-earmark-text-fill"></i> Layanan Surat</a>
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
                <h5 class="m-0 text-secondary fw-bold">Manajemen Surat Masuk</h5>
                <div class="text-dark fw-bold d-flex align-items-center">
                    <div class="bg-light rounded-circle p-2 me-2 text-primary"><i class="bi bi-person-circle"></i></div>
                    <?= htmlspecialchars($_SESSION['nama']) ?>
                </div>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                    Status surat berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s;">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0"><i class="bi bi-inboxes text-primary me-2"></i>Daftar Pengajuan</h5>
                </div>
                
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>TANGGAL</th>
                                    <th>PEMOHON (NIK)</th>
                                    <th>JENIS SURAT</th>
                                    <th>KEPERLUAN</th>
                                    <th>STATUS</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($surat_result && $surat_result->num_rows > 0): ?>
                                    <?php $no=1; while($row = $surat_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['letter_date'])) ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= $row['nama_penduduk'] ?></div>
                                            <small class="text-muted"><?= $row['nik'] ?></small>
                                        </td>
                                        <td class="fw-semibold text-primary"><?= $row['letter_type'] ?></td>
                                        <td style="max-width:200px;" class="text-truncate" title="<?= htmlspecialchars($row['letter_purpose']) ?>"><?= htmlspecialchars($row['letter_purpose']) ?></td>
                                        <td>
                                            <?php
                                                $status = strtolower($row['letter_status']);
                                                echo "<span class='badge-status $status'>{$row['letter_status']}</span>";
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <!-- Form to Update Status based on role -->
                                            <form method="POST" action="" class="d-inline-flex gap-1 align-items-center">
                                                <input type="hidden" name="id_surat" value="<?= $row['letter_id'] ?>">
                                                
                                                <?php if($_SESSION['role'] == 'operator' && $row['letter_status'] == 'Menunggu'): ?>
                                                    <input type="hidden" name="status_baru" value="Diproses">
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-outline-info rounded-pill" title="Proses Surat">Proses</button>
                                                <?php endif; ?>
                                                
                                                <?php if($_SESSION['role'] == 'admin' && $row['letter_status'] == 'Diproses'): ?>
                                                    <input type="hidden" name="status_baru" value="Selesai">
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-outline-success rounded-pill" title="Setujui Surat">Setujui</button>
                                                <?php endif; ?>
                                                
                                                <!-- Tolak option for admin only -->
                                                <?php if($_SESSION['role'] == 'admin' && in_array($row['letter_status'], ['Menunggu', 'Diproses'])): ?>
                                                    <button type="submit" name="status_baru" value="Ditolak" class="btn btn-sm btn-outline-danger rounded-circle" title="Tolak"><i class="bi bi-x"></i></button>
                                                <?php endif; ?>
                                            </form>
                                            
                                            <!-- Print Button -->
                                            <?php if($row['letter_status'] == 'Selesai'): ?>
                                                <a href="cetak_surat.php?id=<?= $row['letter_id'] ?>" target="_blank" class="btn btn-sm btn-success rounded-circle ms-1" title="Cetak"><i class="bi bi-printer"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada pengajuan surat.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
