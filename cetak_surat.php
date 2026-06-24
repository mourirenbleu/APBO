<?php
require_once 'koneksi.php';

if (!isLoggedIn() || !isStaff()) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID Surat tidak ditentukan.");
}

$id_surat = (int)$_GET['id'];
$query = "SELECT s.*, p.user_name, p.user_nik, p.user_birth_place, p.user_birth_date, p.user_occupation, p.user_religion, p.user_gender, k.family_card_address, k.family_card_rt, k.family_card_rw 
          FROM letter s 
          LEFT JOIN user p ON s.user_id = p.user_id 
          LEFT JOIN family_card k ON p.family_card_id = k.family_card_id 
          WHERE s.letter_id = $id_surat AND s.letter_status = 'Selesai'";

$result = $conn->query($query);
if ($result->num_rows == 0) {
    die("Surat tidak ditemukan atau belum disetujui.");
}
$surat = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?= htmlspecialchars($surat['letter_type']) ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            background: #e2e8f0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .page {
            background: white;
            width: 210mm;
            min-height: 297mm;
            padding: 2cm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid black;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h3, .kop-surat h4, .kop-surat h2 {
            margin: 0;
        }
        .kop-surat h2 { font-weight: bold; font-size: 16pt; text-transform: uppercase; }
        .kop-surat p { margin: 5px 0 0 0; font-size: 11pt; }
        
        .judul-surat {
            text-align: center;
            margin-bottom: 30px;
        }
        .judul-surat h4 {
            margin: 0;
            text-decoration: underline;
            text-transform: uppercase;
        }
        
        .content { margin-bottom: 30px; }
        table.biodata { width: 100%; margin-left: 20px; margin-bottom: 20px; }
        table.biodata td { vertical-align: top; padding: 3px 0; }
        table.biodata td:first-child { width: 150px; }
        table.biodata td:nth-child(2) { width: 10px; }
        
        .ttd-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 50px;
        }
        .ttd-box {
            text-align: center;
            width: 250px;
        }
        
        @media print {
            body { background: none; padding: 0; }
            .page { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="position: fixed; top: 20px; left: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #009C94; color: white; border: none; border-radius: 5px; font-weight: bold;">Cetak Dokumen</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #dc2626; color: white; border: none; border-radius: 5px; font-weight: bold; margin-top: 10px; display:block;">Tutup</button>
    </div>

    <div class="page">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <h3>PEMERINTAH KABUPATEN LOMBOK BARAT</h3>
            <h3>KECAMATAN BATU LAYAR</h3>
            <h2>KANTOR KEPALA DESA SANDIK</h2>
            <p>Jalan Raya Sandik, Kode Pos: 83355, Email: info@sandik.desa.id</p>
        </div>
        
        <!-- Judul -->
        <div class="judul-surat">
            <h4><?= htmlspecialchars($surat['letter_type']) ?></h4>
            <div>Nomor: <?= htmlspecialchars($surat['letter_number']) ?></div>
        </div>
        
        <!-- Isi -->
        <div class="content">
            <p>Yang bertanda tangan di bawah ini Kepala Desa Sandik, Kecamatan Batu Layar, Kabupaten Lombok Barat, menerangkan dengan sebenarnya bahwa:</p>
            
            <table class="biodata">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong><?= htmlspecialchars($surat['user_name']) ?></strong></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($surat['user_nik']) ?></td>
                </tr>
                <tr>
                    <td>Tempat, Tgl Lahir</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($surat['user_birth_place']) ?>, <?= date('d F Y', strtotime($surat['user_birth_date'])) ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($surat['user_gender']) ?></td>
                </tr>
                <tr>
                    <td>Agama</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($surat['user_religion']) ?></td>
                </tr>
                <tr>
                    <td>Pekerjaan</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($surat['user_occupation']) ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($surat['family_card_address'] ?? '-') ?> RT <?= htmlspecialchars($surat['family_card_rt'] ?? '-') ?> / RW <?= htmlspecialchars($surat['family_card_rw'] ?? '-') ?></td>
                </tr>
            </table>
            
            <p>Adalah benar penduduk Desa Sandik yang menetap di alamat tersebut di atas. Surat keterangan ini dibuat untuk keperluan:</p>
            <p><strong><em>"<?= htmlspecialchars($surat['letter_purpose']) ?>"</em></strong></p>
            <p>Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>
        </div>
        
        <!-- Tanda Tangan -->
        <div class="ttd-section">
            <div class="ttd-box">
                <p>Sandik, <?= date('d F Y') ?></p>
                <p>Kepala Desa Sandik</p>
                <br><br><br><br>
                <p style="text-decoration: underline; font-weight: bold; margin-bottom: 0;">H. Ahmad Suryana, S.Sos</p>
                <p style="margin-top: 0;">NIP. 198501012010011001</p>
            </div>
        </div>
    </div>
</body>
</html>
