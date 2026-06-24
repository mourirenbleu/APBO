<?php
require_once __DIR__.'/../koneksi.php';

// SQL to drop tables if exists to reset
$conn->query("SET FOREIGN_KEY_CHECKS=0;");
$sql_drop = "
DROP TABLE IF EXISTS activity;
DROP TABLE IF EXISTS village_officer;
DROP TABLE IF EXISTS complaint;
DROP TABLE IF EXISTS news;
DROP TABLE IF EXISTS letter;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS family_card;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS job_vacancy;
";

$conn->multi_query($sql_drop);
while ($conn->next_result()) {;} // flush
$conn->query("SET FOREIGN_KEY_CHECKS=1;");

// SQL to create tables and insert dummy data
$sql = "
CREATE TABLE IF NOT EXISTS staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    staff_name VARCHAR(100) NOT NULL,
    staff_username VARCHAR(50) NOT NULL UNIQUE,
    staff_password VARCHAR(255) NOT NULL,
    staff_role ENUM('admin', 'operator') DEFAULT 'operator',
    staff_is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS family_card (
    family_card_id INT AUTO_INCREMENT PRIMARY KEY,
    family_card_number VARCHAR(16) NOT NULL UNIQUE,
    family_card_head_name VARCHAR(100) NOT NULL,
    family_card_address TEXT,
    family_card_rt VARCHAR(5),
    family_card_rw VARCHAR(5),
    family_card_member_count INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS user (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    user_nik VARCHAR(16) NOT NULL UNIQUE,
    user_password VARCHAR(255) NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    user_birth_place VARCHAR(50),
    user_birth_date DATE,
    user_gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
    user_religion VARCHAR(50) DEFAULT 'Islam',
    user_marital_status VARCHAR(50) DEFAULT 'Belum Menikah',
    user_occupation VARCHAR(100),
    family_card_id INT NULL,
    user_family_status VARCHAR(50) DEFAULT 'Kepala Keluarga',
    user_education VARCHAR(50),
    FOREIGN KEY (family_card_id) REFERENCES family_card(family_card_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS letter (
    letter_id INT AUTO_INCREMENT PRIMARY KEY,
    letter_number VARCHAR(50) NOT NULL,
    user_id INT NULL,
    user_nik VARCHAR(16) NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    letter_type VARCHAR(100) NOT NULL,
    letter_purpose TEXT,
    letter_status ENUM('Menunggu', 'Diproses', 'Selesai', 'Ditolak') DEFAULT 'Menunggu',
    letter_date DATE,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS news (
    news_id INT AUTO_INCREMENT PRIMARY KEY,
    news_title VARCHAR(200) NOT NULL,
    news_slug VARCHAR(200),
    news_content TEXT NOT NULL,
    news_image VARCHAR(255) DEFAULT 'default_berita.jpg',
    staff_id INT NULL,
    news_publish_date DATE,
    news_views INT DEFAULT 0,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS complaint (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    user_nik VARCHAR(16) NOT NULL,
    complaint_category VARCHAR(50) DEFAULT 'Lainnya',
    complaint_title VARCHAR(200) NOT NULL,
    complaint_content TEXT NOT NULL,
    complaint_status ENUM('Masuk', 'Diproses', 'Selesai', 'Ditolak') DEFAULT 'Masuk',
    complaint_date DATE,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE RESTRICT

);

CREATE TABLE IF NOT EXISTS village_officer (
    village_officer_id INT AUTO_INCREMENT PRIMARY KEY,
    village_officer_nip VARCHAR(20),
    village_officer_name VARCHAR(100) NOT NULL,
    village_officer_position VARCHAR(100) NOT NULL,
    village_officer_phone VARCHAR(15),
    village_officer_photo VARCHAR(255) DEFAULT 'default.png',
    village_officer_status ENUM('Aktif', 'Nonaktif') DEFAULT 'Aktif'
);

CREATE TABLE IF NOT EXISTS activity (
    activity_id INT AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(200) NOT NULL,
    activity_description TEXT,
    activity_location VARCHAR(200),
    activity_start_date DATE,
    activity_status ENUM('Rencana', 'Berlangsung', 'Selesai', 'Dibatalkan') DEFAULT 'Rencana',
    staff_id INT NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS job_vacancy (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    job_position VARCHAR(100) NOT NULL,
    job_company VARCHAR(100) NOT NULL,
    job_location VARCHAR(100) NOT NULL,
    job_description TEXT,
    job_requirements TEXT,
    job_post_date DATE,
    job_deadline_date DATE,
    job_status ENUM('Buka', 'Tutup') DEFAULT 'Buka',
    staff_id INT NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL
);
";

// Execute table creations
if ($conn->multi_query($sql)) {
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
}

// Check if data already exists to avoid duplicates
$result = $conn->query("SELECT COUNT(*) AS count FROM staff");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    echo "Memasukkan data dummy...\n";
    
    // Seed Staff
    $password = md5('admin123');
    $conn->query("INSERT INTO staff (staff_name, staff_username, staff_password, staff_role) VALUES ('Administrator', 'admin', '$password', 'admin'), ('Operator', 'operator', '$password', 'operator')");
    
    // Seed Family Card
    $conn->query("INSERT INTO family_card (family_card_number, family_card_head_name, family_card_address, family_card_rt, family_card_rw, family_card_member_count) VALUES 
    ('5201011234560001', 'Ahmad Fauzi', 'Jl. Merdeka No. 10', '001', '001', 4),
    ('5201011234560002', 'Bambang Wijaya', 'Jl. Pancasila No. 25', '002', '001', 3)");
    
    // Seed User
    $pass1 = md5('1985-03-15');
    $pass2 = md5('1980-11-05');
    $conn->query("INSERT INTO user (user_nik, user_password, user_name, user_birth_place, user_birth_date, user_gender, user_religion, user_occupation, family_card_id, user_family_status, user_education) VALUES 
    ('5201011234567001', '$pass1', 'Ahmad Fauzi', 'Mataram', '1985-03-15', 'Laki-laki', 'Islam', 'Petani', 1, 'Kepala Keluarga', 'SMA'),
    ('5201011234567004', '$pass2', 'Bambang Wijaya', 'Lombok Barat', '1980-11-05', 'Laki-laki', 'Islam', 'PNS', 2, 'Kepala Keluarga', 'S1')");
    
    // Seed News
    $conn->query("INSERT INTO news (news_title, news_slug, news_content, staff_id, news_publish_date) VALUES 
    ('Pembangunan Jalan Desa Tahap II Dimulai', 'pembangunan-jalan-desa-tahap-ii', 'Pembangunan jalan desa tahap II menggunakan dana desa tahun anggaran 2026 telah resmi dimulai. Jalan ini diharapkan dapat memperlancar akses ekonomi warga.', 1, '2026-05-01'),
    ('Jadwal Posyandu Bulan Mei 2026', 'jadwal-posyandu-mei-2026', 'Diberitahukan kepada seluruh warga desa bahwa kegiatan Posyandu rutin akan dilaksanakan pada 15 Mei 2026 di Balai Desa.', 1, '2026-05-03')");
    
    // Seed Village Officer
    $conn->query("INSERT INTO village_officer (village_officer_nip, village_officer_name, village_officer_position, village_officer_phone) VALUES 
    ('198501012010011001', 'H. Ahmad Suryana, S.Sos', 'Kepala Desa', '081234567890'),
    ('198703152011012002', 'Siti Nurhaliza, S.E', 'Sekretaris Desa', '081234567891')");
    
    // Seed Letter
    $conn->query("INSERT INTO letter (letter_number, user_id, user_nik, user_name, letter_type, letter_purpose, letter_status, letter_date) VALUES ('001/SKD/V/2026', 1, '5201011234567001', 'Ahmad Fauzi', 'Surat Keterangan Domisili', 'Keperluan Administrasi Bank', 'Selesai', '2026-05-01')");
    
    // Seed Complaint
    $conn->query("INSERT INTO complaint (user_id, user_name, user_nik, complaint_category, complaint_title, complaint_content, complaint_status, complaint_date) VALUES (1, 'Ahmad Fauzi', '5201011234567001', 'Infrastruktur', 'Jalan Rusak di RT 001', 'Jalan di depan rumah warga RT 001 mengalami kerusakan parah.', 'Diproses', '2026-04-28')");
    
    // Seed Activity
    $conn->query("INSERT INTO activity (activity_name, activity_description, activity_location, activity_start_date, activity_status, staff_id) VALUES 
    ('Musyawarah Desa Penyusunan RKPDes', 'Musyawarah desa untuk menyusun Rencana Kerja Pemerintah Desa', 'Balai Desa', '2026-06-01', 'Rencana', 1)");

    // Seed Job Vacancy
    $conn->query("INSERT INTO job_vacancy (job_position, job_company, job_location, job_description, job_requirements, job_post_date, job_deadline_date, staff_id) VALUES 
    ('Tenaga Pabrik', 'PT. Agro Makmur', 'Kawasan Industri', 'Dibutuhkan tenaga kerja bagian produksi.', 'Pria/Wanita, Usia max 35 tahun, Sehat Jasmani.', '2026-05-10', '2026-06-10', 1),
    ('Administrasi', 'KUD Harapan Jaya', 'Desa Sandik', 'Membantu administrasi harian koperasi.', 'Pendidikan minimal SMA/SMK, Menguasai MS Office.', '2026-05-15', '2026-06-15', 1)");
    
    echo "Data dummy berhasil dimasukkan!\n";
} else {
    echo "Database sudah berisi data.\n";
}

echo "Setup Database Selesai!\n";
?>
