<?php
require_once 'koneksi.php';

if (isLoggedIn()) {
    header("Location: layanan_warga.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = $conn->real_escape_string($_POST['nik']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM user WHERE user_nik='$nik' AND user_password='$password'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $penduduk = $result->fetch_assoc();
        $_SESSION['penduduk_id'] = $penduduk['user_id'];
        $_SESSION['nik'] = $penduduk['user_nik'];
        $_SESSION['nama'] = $penduduk['user_name'];
        $_SESSION['role'] = 'warga';
        
        header("Location: layanan_warga.php");
        exit;
    } else {
        $error = "NIK atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Warga - SI Desa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #009C94 0%, #005f5a 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            backdrop-filter: blur(10px);
        }
        .btn-login {
            background-color: #f59e0b;
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border: none;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background-color: #d97706;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
            border-color: #f59e0b;
        }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <h3 class="fw-bold mb-2" style="color: #009C94;">Portal Warga</h3>
        <p class="text-muted mb-4">Masuk untuk layanan administrasi</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger" role="alert"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3 text-start">
                <label class="form-label text-muted fw-semibold">NIK</label>
                <input type="text" name="nik" class="form-control" required placeholder="Masukkan 16 digit NIK">
            </div>
            <div class="mb-4 text-start">
                <label class="form-label text-muted fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Format YYYY-MM-DD">
                <div class="form-text">Password default adalah Tanggal Lahir (Contoh: 1985-03-15)</div>
            </div>
            <button type="submit" class="btn-login">Masuk Layanan</button>
        </form>
        <div class="mt-4">
            <a href="index.php" class="text-decoration-none" style="color: #64748b; font-size: 0.9rem;">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
