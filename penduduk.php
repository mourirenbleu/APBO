<?php
require_once 'koneksi.php';

if (!isLoggedIn() || !isStaff()) {
    header("Location: login.php");
    exit;
}

$search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

$query = "SELECT p.*, k.family_card_number FROM user p LEFT JOIN family_card k ON p.family_card_id = k.family_card_id";
if ($search) {
    $query .= " WHERE p.user_name LIKE '%$search%' OR p.user_nik LIKE '%$search%'";
}
$query .= " ORDER BY p.user_id DESC LIMIT 50";

$penduduk_result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk - SIDesa</title>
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
                    <a href="penduduk.php" class="nav-link sidebar-link active"><i class="bi bi-people-fill"></i> Data Penduduk</a>
                </li>
                <li class="nav-item">
                    <a href="surat.php" class="nav-link sidebar-link"><i class="bi bi-file-earmark-text-fill"></i> Layanan Surat</a>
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
                <h5 class="m-0 text-secondary fw-bold">Data Penduduk</h5>
                <div class="text-dark fw-bold d-flex align-items-center">
                    <div class="bg-light rounded-circle p-2 me-2 text-primary"><i class="bi bi-person-circle"></i></div>
                    <?= htmlspecialchars($_SESSION['nama']) ?>
                </div>
            </div>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s;">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h5 class="fw-bold m-0"><i class="bi bi-list-columns me-2 text-primary"></i>Daftar Warga</h5>
                    
                    <form method="GET" action="" class="d-flex flex-grow-1 mx-lg-4" style="max-width: 400px;">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0" id="search-addon"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="q" class="form-control bg-light border-start-0" placeholder="Cari NIK atau Nama..." value="<?= htmlspecialchars($search) ?>" aria-describedby="search-addon" style="box-shadow:none;">
                            <button class="btn btn-primary-custom px-4" type="submit">Cari</button>
                        </div>
                    </form>
                    
                    <button class="btn btn-primary-custom" onclick="alert('Fitur tambah penduduk masih dalam pengembangan.')"><i class="bi bi-plus-circle me-2"></i>Tambah Data</button>
                </div>
                
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NIK</th>
                                    <th>NAMA LENGKAP</th>
                                    <th>NO KK</th>
                                    <th>L/P</th>
                                    <th>PEKERJAAN</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($penduduk_result && $penduduk_result->num_rows > 0): ?>
                                    <?php $no=1; while($row = $penduduk_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><span class="badge bg-light text-dark border px-2 py-1"><?= $row['user_nik'] ?></span></td>
                                        <td class="fw-semibold text-dark"><?= $row['user_name'] ?></td>
                                        <td><?= $row['family_card_number'] ?? '-' ?></td>
                                        <td><?= $row['user_gender'] == 'Laki-laki' ? 'L' : 'P' ?></td>
                                        <td class="text-muted"><?= $row['user_occupation'] ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-info rounded-circle me-1" title="Detail"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-warning rounded-circle" title="Edit"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center py-5 text-muted">Data tidak ditemukan.</td></tr>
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
