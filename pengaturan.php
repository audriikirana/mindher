
<?php
session_start();
include 'koneksi.php';

// ==================================================
// 1. KONEKSI DATABASE
// ==================================================
$db = isset($koneksi) ? $koneksi : (isset($conn) ? $conn : null);

if (!$db) {
    die("Koneksi database tidak ditemukan. Periksa koneksi.php");
}

// ==================================================
// 2. CEK LOGIN
// ==================================================
$id_user = 0;

if (!empty($_SESSION['id'])) {
    $id_user = (int) $_SESSION['id'];
} elseif (!empty($_SESSION['user_id'])) {
    $id_user = (int) $_SESSION['user_id'];
} elseif (!empty($_SESSION['id_user'])) {
    $id_user = (int) $_SESSION['id_user'];
}

if ($id_user <= 0) {
    header("Location: auth/login.php");
    exit;
}

// ==================================================
// 3. AMBIL DATA USER
// ==================================================
$stmt = mysqli_prepare($db, "SELECT nama, email, password FROM users WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header("Location: auth/login.php");
    exit;
}

// ==================================================
// 4. BUAT TABEL PENGATURAN
// ==================================================
mysqli_query($db, "
    CREATE TABLE IF NOT EXISTS pengaturan_pengguna (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL UNIQUE,
        notif_pesan TINYINT(1) NOT NULL DEFAULT 1,
        notif_forum TINYINT(1) NOT NULL DEFAULT 1,
        notif_pengingat TINYINT(1) NOT NULL DEFAULT 1,
        tema VARCHAR(20) NOT NULL DEFAULT 'terang',
        ukuran_font VARCHAR(20) NOT NULL DEFAULT 'normal',
        diperbarui DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
    )
");

$stmt = mysqli_prepare($db, "INSERT IGNORE INTO pengaturan_pengguna (id_user) VALUES (?)");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);

// ==================================================
// 5. AMBIL DATA PENGATURAN
// ==================================================
$stmt = mysqli_prepare($db, "SELECT * FROM pengaturan_pengguna WHERE id_user = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$setting = mysqli_fetch_assoc($result);

// ==================================================
// 6. CSRF TOKEN
// ==================================================
if (empty($_SESSION['csrf_pengaturan'])) {
    $_SESSION['csrf_pengaturan'] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION['csrf_pengaturan'];

// ==================================================
// 7. NOTIFIKASI
// ==================================================
$pesan = $_SESSION['pesan_pengaturan'] ?? '';
$jenis_pesan = $_SESSION['jenis_pengaturan'] ?? 'success';

unset($_SESSION['pesan_pengaturan']);
unset($_SESSION['jenis_pengaturan']);

// ==================================================
// 8. PROSES FORM
// ==================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($csrf_token, $token)) {
        $_SESSION['pesan_pengaturan'] = "Permintaan tidak valid. Silakan coba kembali.";
        $_SESSION['jenis_pengaturan'] = "danger";
        header("Location: pengaturan.php");
        exit;
    }

    // ----------------------------------------------
    // SIMPAN NOTIFIKASI
    // ----------------------------------------------
    if (isset($_POST['simpan_notifikasi'])) {

        $notif_pesan = isset($_POST['notif_pesan']) ? 1 : 0;
        $notif_forum = isset($_POST['notif_forum']) ? 1 : 0;
        $notif_pengingat = isset($_POST['notif_pengingat']) ? 1 : 0;

        $stmt = mysqli_prepare($db, "
            UPDATE pengaturan_pengguna
            SET notif_pesan = ?,
                notif_forum = ?,
                notif_pengingat = ?
            WHERE id_user = ?
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iiii",
            $notif_pesan,
            $notif_forum,
            $notif_pengingat,
            $id_user
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_pengaturan'] = "Pengaturan notifikasi berhasil disimpan.";
            $_SESSION['jenis_pengaturan'] = "success";
        } else {
            $_SESSION['pesan_pengaturan'] = "Pengaturan notifikasi gagal disimpan.";
            $_SESSION['jenis_pengaturan'] = "danger";
        }

        header("Location: pengaturan.php?bagian=notifikasi");
        exit;
    }

    // ----------------------------------------------
    // SIMPAN TAMPILAN
    // ----------------------------------------------
    if (isset($_POST['simpan_tampilan'])) {

        $tema = $_POST['tema'] ?? 'terang';
        $ukuran_font = $_POST['ukuran_font'] ?? 'normal';

        if (!in_array($tema, ['terang', 'gelap'], true)) {
            $tema = 'terang';
        }

        if (!in_array($ukuran_font, ['kecil', 'normal', 'besar'], true)) {
            $ukuran_font = 'normal';
        }

        $stmt = mysqli_prepare($db, "
            UPDATE pengaturan_pengguna
            SET tema = ?, ukuran_font = ?
            WHERE id_user = ?
        ");

        mysqli_stmt_bind_param($stmt, "ssi", $tema, $ukuran_font, $id_user);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_pengaturan'] = "Preferensi tampilan berhasil disimpan.";
            $_SESSION['jenis_pengaturan'] = "success";
        } else {
            $_SESSION['pesan_pengaturan'] = "Preferensi tampilan gagal disimpan.";
            $_SESSION['jenis_pengaturan'] = "danger";
        }

        header("Location: pengaturan.php?bagian=tampilan");
        exit;
    }

    // ----------------------------------------------
    // GANTI PASSWORD
    // ----------------------------------------------
    if (isset($_POST['ganti_password'])) {

        $password_lama = $_POST['password_lama'] ?? '';
        $password_baru = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';

        $password_db = $user['password'];

        $valid = password_verify($password_lama, $password_db);

        // Dukungan untuk akun lama dengan password teks biasa.
        if (!$valid && hash_equals((string)$password_db, (string)$password_lama)) {
            $valid = true;
        }

        if ($password_lama === '' || $password_baru === '' || $konfirmasi === '') {

            $_SESSION['pesan_pengaturan'] = "Semua kolom kata sandi wajib diisi.";
            $_SESSION['jenis_pengaturan'] = "danger";

        } elseif (!$valid) {

            $_SESSION['pesan_pengaturan'] = "Kata sandi lama tidak sesuai.";
            $_SESSION['jenis_pengaturan'] = "danger";

        } elseif (strlen($password_baru) < 8) {

            $_SESSION['pesan_pengaturan'] = "Kata sandi baru minimal 8 karakter.";
            $_SESSION['jenis_pengaturan'] = "danger";

        } elseif ($password_baru !== $konfirmasi) {

            $_SESSION['pesan_pengaturan'] = "Konfirmasi kata sandi tidak sama.";
            $_SESSION['jenis_pengaturan'] = "danger";

        } else {

            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($db, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $password_hash, $id_user);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['pesan_pengaturan'] = "Kata sandi berhasil diperbarui.";
                $_SESSION['jenis_pengaturan'] = "success";
            } else {
                $_SESSION['pesan_pengaturan'] = "Kata sandi gagal diperbarui.";
                $_SESSION['jenis_pengaturan'] = "danger";
            }
        }

        header("Location: pengaturan.php?bagian=keamanan");
        exit;
    }
}

// ==================================================
// 9. AMBIL PENGATURAN TERBARU
// ==================================================
$stmt = mysqli_prepare($db, "SELECT * FROM pengaturan_pengguna WHERE id_user = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$setting = mysqli_fetch_assoc($result);

$tema = $setting['tema'] ?? 'terang';
$ukuran_font = $setting['ukuran_font'] ?? 'normal';

// ==================================================
// 10. TENTUKAN BAGIAN YANG DIBUKA
// ==================================================
$bagian = $_GET['bagian'] ?? '';

$daftar_bagian = [
    'akun',
    'keamanan',
    'privasi',
    'notifikasi',
    'tampilan',
    'tentang'
];

if (!in_array($bagian, $daftar_bagian, true)) {
    $bagian = '';
}

$judul_bagian = [
    'akun' => 'Informasi Akun',
    'keamanan' => 'Keamanan Akun',
    'privasi' => 'Privasi dan Perlindungan Data',
    'notifikasi' => 'Pengaturan Notifikasi',
    'tampilan' => 'Tampilan dan Kenyamanan',
    'tentang' => 'Tentang Ruang Puan Digital'
];

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pengaturan - Ruang Puan Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

:root {
    --purple: #7c3aed;
    --purple-dark: #5b21b6;
    --background: #fcfaff;
    --card: #ffffff;
    --text: #383344;
    --muted: #8b8497;
    --border: #f0eafa;
    --soft: #f5f0ff;
}

* {
    box-sizing: border-box;
}

body {
    background: var(--background);
    color: var(--text);
    font-family: 'Segoe UI', sans-serif;
    font-size: 14px;
    transition: .2s;
}

/* DARK MODE */

body.dark-mode {
    --background: #191525;
    --card: #272135;
    --text: #f2eefa;
    --muted: #b9afca;
    --border: #403650;
    --soft: #342b47;
}

body.dark-mode .sidebar,
body.dark-mode .mobile-header,
body.dark-mode .custom-card,
body.dark-mode .setting-menu,
body.dark-mode .detail-card {
    background: var(--card);
    border-color: var(--border);
}

body.dark-mode .menu a {
    color: var(--muted);
}

body.dark-mode .menu a:hover,
body.dark-mode .menu .active {
    background: var(--soft);
    color: #c4a5ff;
}

body.dark-mode .welcome-card {
    background: linear-gradient(120deg, #35264c, #492d45);
    border-color: #59406c;
}

body.dark-mode .welcome-card h3,
body.dark-mode .welcome-card p,
body.dark-mode .page-heading h2,
body.dark-mode .setting-title,
body.dark-mode .detail-title {
    color: #eadcff;
}

body.dark-mode .setting-menu:hover {
    background: #342b47;
}

body.dark-mode .form-control,
body.dark-mode .form-select {
    background: #211b2e;
    color: #f2eefa;
    border-color: var(--border);
}

body.dark-mode .privacy-box,
body.dark-mode .info-box {
    background: #352b45;
    border-color: #55436d;
}

body.dark-mode .sidebar-footer-card {
    background: #3a2937;
    color: #f3c5df;
    border-color: #5a3d50;
}

/* UKURAN FONT */

body.font-small {
    font-size: 12px;
}

body.font-normal {
    font-size: 14px;
}

body.font-large {
    font-size: 16px;
}

/* SIDEBAR */

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: white;
    border-right: 1px solid #f0edf5;
    padding: 30px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow-y: auto;
    z-index: 1040;
    transition: transform .3s;
}

.logo-area {
    margin-bottom: 30px;
}

.logo-title {
    color: #6366f1;
    font-size: 22px;
    font-weight: 700;
}

.logo-sub {
    font-size: 11px;
    color: #9ca3af;
    line-height: 1.5;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #6b7280;
    padding: 12px 16px;
    margin-bottom: 4px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    transition: .2s;
}

.menu a:hover {
    background: #f5f3ff;
    color: #7c3aed;
}

.menu .active {
    background: #f3e8ff;
    color: #7c3aed;
    font-weight: 600;
}

.sidebar-footer-card {
    background: #fff5f5;
    border-radius: 16px;
    padding: 16px;
    font-size: 13px;
    color: #b91c1c;
    border: 1px solid #fee2e2;
}

/* KONTEN UTAMA */

.main-wrapper {
    margin-left: 260px;
    padding: 30px;
}

.page-heading h2 {
    color: #4c1d95;
    font-weight: 800;
}

.page-heading p {
    color: #8b8497;
}

/* BANNER */

.welcome-card {
    background: linear-gradient(120deg, #f3e8ff, #fff0f7);
    border-radius: 22px;
    padding: 27px;
    border: 1px solid #f1e5ff;
    position: relative;
    overflow: hidden;
}

.welcome-card h3 {
    color: #5b21b6;
    font-weight: 800;
}

.welcome-card p {
    color: #77708d;
    line-height: 1.7;
    margin-bottom: 0;
}

.welcome-decoration {
    position: absolute;
    right: 30px;
    top: 5px;
    font-size: 75px;
    opacity: .18;
}

/* CARD UTAMA */

.custom-card,
.detail-card {
    background: white;
    border-radius: 20px;
    padding: 24px;
    border: 1px solid #f3f0fa;
    box-shadow: 0 4px 20px rgba(124,58,237,.04);
}

.section-heading {
    color: #5b21b6;
    font-size: 17px;
    font-weight: 750;
    margin-bottom: 5px;
}

.section-description {
    color: #968ca1;
    font-size: 12px;
    margin-bottom: 18px;
}

/* MENU PENGATURAN */

.setting-menu {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 17px;
    background: #fff;
    border: 1px solid #f0eafa;
    border-radius: 16px;
    margin-bottom: 12px;
    text-decoration: none;
    color: var(--text);
    transition: .2s;
}

.setting-menu:hover {
    background: #faf7ff;
    border-color: #d8c4ff;
    transform: translateY(-2px);
    color: var(--text);
}

.setting-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.setting-title {
    font-size: 14px;
    font-weight: 700;
    color: #51406e;
    margin-bottom: 4px;
}

.setting-description {
    color: #93899e;
    font-size: 12px;
    line-height: 1.5;
}

.setting-arrow {
    color: #a78bfa;
    font-size: 19px;
    margin-left: auto;
}

/* DETAIL */

.detail-title {
    color: #5b21b6;
    font-size: 20px;
    font-weight: 800;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #7c3aed;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
}

.back-button:hover {
    color: #5b21b6;
}

/* FORM */

.form-label {
    font-size: 12px;
    font-weight: 600;
    color: #70647f;
}

.form-control,
.form-select {
    border: 1px solid #e9dff5;
    border-radius: 11px;
    padding: 11px 13px;
    font-size: 13px;
}

.form-control:focus,
.form-select:focus {
    border-color: #a78bfa;
    box-shadow: 0 0 0 3px rgba(167,139,250,.15);
}

.btn-purple {
    background: #7c3aed;
    color: white;
    border: none;
    border-radius: 11px;
    padding: 11px 20px;
    font-size: 13px;
    font-weight: 600;
}

.btn-purple:hover {
    background: #6d28d9;
    color: white;
}

/* INFO BOX */

.info-box {
    background: #f8f4ff;
    border: 1px solid #eee4ff;
    border-radius: 15px;
    padding: 17px;
    margin-bottom: 13px;
}

.info-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.form-check-input {
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #7c3aed;
    border-color: #7c3aed;
}

/* =========================================
   ILUSTRASI PRIVASI
========================================= */

.privacy-hero {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 22px;
    margin-bottom: 22px;
    border-radius: 20px;
    background: linear-gradient(120deg, #f0e5ff, #fceafa);
    border: 1px solid #eadbff;
    overflow: hidden;
}

.privacy-illustration {
    width: 180px;
    min-width: 180px;
    height: 145px;
}

.privacy-hero h5 {
    color: #5b21b6;
    font-weight: 800;
    font-size: 19px;
    margin-bottom: 9px;
}

.privacy-hero p {
    color: #77658f;
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 0;
}

/* TIPS PRIVASI */

.privacy-tip {
    background: linear-gradient(120deg, #f1e5ff, #fff0f7);
    border: 1px solid #eadbff;
    border-radius: 17px;
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 20px;
}

.privacy-tip-icon {
    font-size: 34px;
}

.privacy-tip strong {
    color: #5b21b6;
    display: block;
    margin-bottom: 5px;
}

.privacy-tip p {
    color: #77658f;
    font-size: 12px;
    margin: 0;
    line-height: 1.7;
}

/* MOBILE */

.mobile-header {
    display: none;
    background: white;
    padding: 15px 20px;
    border-bottom: 1px solid #f0edf5;
    position: sticky;
    top: 0;
    z-index: 1030;
}

@media(max-width:991.98px) {

    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .main-wrapper {
        margin-left: 0;
        padding: 20px 15px;
    }

    .mobile-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .welcome-decoration {
        font-size: 50px;
        right: 15px;
    }

}

@media(max-width:576px) {

    .custom-card,
    .detail-card {
        padding: 18px;
    }

    .welcome-card {
        padding: 22px;
    }

    .page-heading h2 {
        font-size: 23px;
    }

    .setting-menu {
        padding: 14px;
    }

    .privacy-hero {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }

    .privacy-illustration {
        width: 160px;
        height: 125px;
    }

}

</style>

</head>

<body class="<?= $tema === 'gelap' ? 'dark-mode' : ''; ?> <?= $ukuran_font === 'kecil' ? 'font-small' : ($ukuran_font === 'besar' ? 'font-large' : 'font-normal'); ?>">

<!-- HEADER MOBILE -->

<div class="mobile-header">

    <div class="logo-title" style="font-size:18px;">
        💜 Ruang Puan
    </div>

    <button class="btn btn-light" id="sidebarToggle">
        <i class="bi bi-list fs-4"></i>
    </button>

</div>

<div class="modal-backdrop fade show d-none"
     id="sidebarBackdrop"
     style="z-index:1035;">
</div>


<!-- SIDEBAR -->

<div class="sidebar" id="sidebarMenu">

    <div>

        <div class="logo-area d-flex justify-content-between align-items-center">

            <div>
                <div class="logo-title">💜 Ruang Puan</div>

                <div class="logo-sub">
                    Ruang untuk kamu, tumbuh dan tenang.
                </div>
            </div>

            <button class="btn-close d-lg-none" id="sidebarClose"></button>

        </div>

        <div class="menu">

            <a href="dashboard.php">
                <i class="bi bi-house-door-fill"></i>
                Beranda
            </a>

            <a href="mood/mood_tracker.php">
                <i class="bi bi-emoji-smile"></i>
                Mood Tracker
            </a>

            <a href="mood/jurnal.php">
                <i class="bi bi-journal-text"></i>
                Jurnal Harian
            </a>

            <a href="grafik.php">
                <i class="bi bi-graph-up"></i>
                Grafik Emosi
            </a>

            <a href="self_care.php">
                <i class="bi bi-heart"></i>
                Self-Care
            </a>

            <a href="artikel.php">
                <i class="bi bi-book"></i>
                Artikel
            </a>

            <a href="forum.php">
                <i class="bi bi-chat-square-heart"></i>
                Forum Safe Space
            </a>

            <a href="afirmasi.php">
                <i class="bi bi-patch-check"></i>
                Afirmasi Harian
            </a>

            <a href="pengaturan.php" class="active">
                <i class="bi bi-gear"></i>
                Pengaturan
            </a>

            <a href="bantuan.php">
                <i class="bi bi-question-circle"></i>
                Bantuan
            </a>

        </div>

    </div>

    <div>

        <div class="sidebar-footer-card mb-3">
            Jangan lupa tarik napas hari ini ya, kamu hebat! 💗
        </div>

        <div class="menu">

            <a href="auth/logout.php" class="text-danger">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>

    </div>

</div>


<!-- KONTEN UTAMA -->

<div class="main-wrapper">

    <div class="page-heading mb-4">

        <h2 class="mb-1">
            Pengaturan ⚙️
        </h2>

        <p class="mb-0">
            Sesuaikan akun dan kenyamananmu di Ruang Puan Digital.
        </p>

    </div>


    <!-- NOTIFIKASI -->

    <?php if ($pesan !== ''): ?>

        <div class="alert alert-<?= htmlspecialchars($jenis_pesan); ?> alert-dismissible fade show"
             style="border-radius:12px; font-size:13px;">

            <?= htmlspecialchars($pesan); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- BANNER -->

    <div class="welcome-card mb-4">

        <div class="welcome-decoration">🌸</div>

        <div style="position:relative; z-index:1;">

            <h3 class="mb-2">
                Ruang yang Nyaman untukmu
            </h3>

            <p>
                Atur preferensi akunmu agar pengalaman menggunakan
                Ruang Puan Digital terasa lebih aman dan nyaman.
            </p>

        </div>

    </div>


    <?php if ($bagian === ''): ?>

    <!-- =====================================
         MENU UTAMA PENGATURAN
    ====================================== -->

    <div class="custom-card">

        <h5 class="section-heading">
            <i class="bi bi-sliders me-2"></i>
            Pengaturan Akun
        </h5>

        <p class="section-description">
            Pilih kategori pengaturan yang ingin kamu kelola.
        </p>


        <!-- INFORMASI AKUN -->

        <a href="pengaturan.php?bagian=akun" class="setting-menu">

            <div class="setting-icon" style="background:#f3e8ff; color:#7c3aed;">
                <i class="bi bi-person-circle"></i>
            </div>

            <div>
                <div class="setting-title">Informasi Akun</div>

                <div class="setting-description">
                    Lihat informasi dasar dan kelola profil pengguna.
                </div>
            </div>

            <i class="bi bi-chevron-right setting-arrow"></i>

        </a>


        <!-- KEAMANAN AKUN -->

        <a href="pengaturan.php?bagian=keamanan" class="setting-menu">

            <div class="setting-icon" style="background:#e8f5ff; color:#4299d1;">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div>
                <div class="setting-title">Keamanan Akun</div>

                <div class="setting-description">
                    Kelola kata sandi dan keamanan akun.
                </div>
            </div>

            <i class="bi bi-chevron-right setting-arrow"></i>

        </a>


        <!-- PRIVASI -->

        <a href="pengaturan.php?bagian=privasi" class="setting-menu">

            <div class="setting-icon" style="background:#fff0f6; color:#db6b9d;">
                <i class="bi bi-lock"></i>
            </div>

            <div>
                <div class="setting-title">Privasi dan Perlindungan Data</div>

                <div class="setting-description">
                    Informasi mengenai privasi jurnal dan afirmasi.
                </div>
            </div>

            <i class="bi bi-chevron-right setting-arrow"></i>

        </a>


        <!-- NOTIFIKASI -->

        <a href="pengaturan.php?bagian=notifikasi" class="setting-menu">

            <div class="setting-icon" style="background:#fff5e8; color:#e6a04c;">
                <i class="bi bi-bell"></i>
            </div>

            <div>
                <div class="setting-title">Notifikasi</div>

                <div class="setting-description">
                    Atur preferensi pemberitahuan dan pengingat.
                </div>
            </div>

            <i class="bi bi-chevron-right setting-arrow"></i>

        </a>


        <!-- TAMPILAN -->

        <a href="pengaturan.php?bagian=tampilan" class="setting-menu">

            <div class="setting-icon" style="background:#e9f8ef; color:#4baf77;">
                <i class="bi bi-palette"></i>
            </div>

            <div>
                <div class="setting-title">Tampilan dan Kenyamanan</div>

                <div class="setting-description">
                    Sesuaikan tema dan ukuran tulisan.
                </div>
            </div>

            <i class="bi bi-chevron-right setting-arrow"></i>

        </a>


        <!-- TENTANG -->

        <a href="pengaturan.php?bagian=tentang" class="setting-menu">

            <div class="setting-icon" style="background:#f0edff; color:#8066d9;">
                <i class="bi bi-info-circle"></i>
            </div>

            <div>
                <div class="setting-title">Tentang Ruang Puan Digital</div>

                <div class="setting-description">
                    Kenali tujuan dan informasi platform.
                </div>
            </div>

            <i class="bi bi-chevron-right setting-arrow"></i>

        </a>

    </div>


    <?php else: ?>


    <!-- =====================================
         DETAIL PENGATURAN
    ====================================== -->

    <a href="pengaturan.php" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pengaturan
    </a>


    <div class="detail-card">

        <h4 class="detail-title mb-2">
            <?= htmlspecialchars($judul_bagian[$bagian]); ?>
        </h4>

        <p class="section-description mb-4">
            Kelola pengaturan <?= strtolower(htmlspecialchars($judul_bagian[$bagian])); ?> di sini.
        </p>


        <!-- =================================
             INFORMASI AKUN
        ================================== -->

        <?php if ($bagian === 'akun'): ?>

            <div class="info-box">

                <div class="setting-title mb-2">
                    Informasi Pengguna
                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nama Pengguna
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?= htmlspecialchars($user['nama']); ?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           class="form-control"
                           value="<?= htmlspecialchars($user['email']); ?>"
                           disabled>

                </div>

                <p class="setting-description mb-0">
                    Informasi akun ditampilkan sesuai data yang terdaftar.
                    Untuk mengubah profil, gunakan menu kelola profil.
                </p>

            </div>

            <a href="edit_profil.php"
               class="btn btn-purple text-decoration-none">

                <i class="bi bi-pencil-square me-1"></i>
                Kelola Profil

            </a>


        <!-- =================================
             KEAMANAN AKUN
        ================================== -->

        <?php elseif ($bagian === 'keamanan'): ?>

            <div class="info-box mb-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="info-icon"
                         style="background:#e8f5ff; color:#4299d1;">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <div>

                        <div class="setting-title">
                            Lindungi Akunmu
                        </div>

                        <div class="setting-description">
                            Gunakan kata sandi yang kuat dan jangan
                            bagikan informasi login kepada orang lain.
                        </div>

                    </div>

                </div>

            </div>


            <form method="POST" action="pengaturan.php?bagian=keamanan">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrf_token); ?>">

                <div class="mb-3">

                    <label class="form-label">
                        Kata Sandi Lama
                    </label>

                    <input type="password"
                           name="password_lama"
                           class="form-control"
                           autocomplete="current-password"
                           required
                           placeholder="Masukkan kata sandi lama">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Kata Sandi Baru
                    </label>

                    <input type="password"
                           name="password_baru"
                           class="form-control"
                           minlength="8"
                           autocomplete="new-password"
                           required
                           placeholder="Minimal 8 karakter">

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Konfirmasi Kata Sandi Baru
                    </label>

                    <input type="password"
                           name="konfirmasi_password"
                           class="form-control"
                           minlength="8"
                           autocomplete="new-password"
                           required
                           placeholder="Ulangi kata sandi baru">

                </div>

                <button type="submit"
                        name="ganti_password"
                        class="btn btn-purple">

                    <i class="bi bi-shield-check me-1"></i>
                    Perbarui Kata Sandi

                </button>

            </form>


        <!-- =================================
             PRIVASI DAN PERLINDUNGAN DATA
        ================================== -->

        <?php elseif ($bagian === 'privasi'): ?>


            <!-- ILUSTRASI UTAMA PRIVASI -->

            <div class="privacy-hero">

                <svg class="privacy-illustration"
                     viewBox="0 0 220 160"
                     xmlns="http://www.w3.org/2000/svg">

                    <!-- Lingkaran dekorasi -->
                    <circle cx="105" cy="80" r="68" fill="#e5d4ff"/>

                    <circle cx="27" cy="32" r="5" fill="#d69bfa"/>
                    <circle cx="190" cy="25" r="7" fill="#f5a6d1"/>
                    <circle cx="192" cy="125" r="5" fill="#b99af8"/>

                    <!-- Rambut -->
                    <path d="M45 145 C35 90 48 35 92 32
                             C139 25 157 75 146 145 Z"
                          fill="#513a59"/>

                    <!-- Badan -->
                    <path d="M48 155 C51 116 70 105 94 105
                             C120 105 143 120 148 155 Z"
                          fill="#c49bf5"/>

                    <!-- Wajah -->
                    <ellipse cx="96" cy="78" rx="29" ry="35"
                             fill="#ffd9cc"/>

                    <!-- Rambut depan -->
                    <path d="M66 72 C62 38 86 25 111 38
                             C134 48 132 67 126 77
                             C119 59 103 55 91 57
                             C81 61 76 68 66 72 Z"
                          fill="#513a59"/>

                    <!-- Mata -->
                    <path d="M82 79 Q86 84 90 79"
                          stroke="#513a59"
                          stroke-width="2"
                          fill="none"
                          stroke-linecap="round"/>

                    <path d="M103 79 Q107 84 111 79"
                          stroke="#513a59"
                          stroke-width="2"
                          fill="none"
                          stroke-linecap="round"/>

                    <!-- Senyum -->
                    <path d="M91 91 Q97 97 104 91"
                          stroke="#d47d91"
                          stroke-width="2"
                          fill="none"
                          stroke-linecap="round"/>

                    <!-- Pipi -->
                    <circle cx="77" cy="89" r="5"
                            fill="#f5a7b6" opacity=".6"/>

                    <circle cx="116" cy="89" r="5"
                            fill="#f5a7b6" opacity=".6"/>

                    <!-- Tangan -->
                    <path d="M65 117 Q83 127 99 112"
                          stroke="#ffd9cc"
                          stroke-width="11"
                          fill="none"
                          stroke-linecap="round"/>

                    <path d="M126 117 Q111 127 99 112"
                          stroke="#ffd9cc"
                          stroke-width="11"
                          fill="none"
                          stroke-linecap="round"/>

                    <!-- Perisai -->
                    <path d="M153 52 L181 63 L177 99
                             Q173 119 153 130
                             Q132 119 128 99
                             L124 63 Z"
                          fill="#9564e8"
                          stroke="#fff"
                          stroke-width="3"/>

                    <path d="M153 60 L173 68 L170 96
                             Q167 111 153 119
                             Q139 111 136 96
                             L133 68 Z"
                          fill="#b99af8"/>

                    <!-- Gembok -->
                    <rect x="144" y="82" width="19" height="17"
                          rx="4" fill="#fff"/>

                    <path d="M148 82 V76
                             A5 5 0 0 1 159 76 V82"
                          fill="none"
                          stroke="#fff"
                          stroke-width="4"
                          stroke-linecap="round"/>

                    <circle cx="153.5" cy="89" r="2"
                            fill="#9564e8"/>

                    <!-- Hati dekorasi -->
                    <path d="M36 65 C26 54 12 67 36 84
                             C60 67 46 54 36 65"
                          fill="#ee9bc9"/>

                    <path d="M190 42 C183 34 173 44 190 56
                             C207 44 197 34 190 42"
                          fill="#e8a0d0"/>

                </svg>


                <div>

                    <h5>
                        Privasi adalah Prioritas Kami 💜
                    </h5>

                    <p>
                        Ruang Puan Digital menjadi tempat untuk
                        mengenali diri dan mengekspresikan perasaan.
                        Kami ingin memberikan pengalaman yang aman
                        dan nyaman bagi setiap pengguna.
                    </p>

                </div>

            </div>


            <!-- JURNAL PRIBADI -->

            <div class="info-box">

                <div class="d-flex gap-3 align-items-start">

                    <div class="info-icon"
                         style="background:#eee4ff; color:#7c3aed;">

                        <i class="bi bi-journal-lock"></i>

                    </div>

                    <div>

                        <div class="setting-title">
                            Jurnal Pribadi
                        </div>

                        <div class="setting-description">
                            Cerita dan refleksi yang kamu tulis
                            merupakan catatan pribadi. Data jurnal
                            sebaiknya hanya dapat diakses oleh
                            pemilik akun.
                        </div>

                    </div>

                </div>

            </div>


            <!-- AFIRMASI PRIBADI -->

            <div class="info-box">

                <div class="d-flex gap-3 align-items-start">

                    <div class="info-icon"
                         style="background:#fff0f6; color:#db6b9d;">

                        <i class="bi bi-heart-lock"></i>

                    </div>

                    <div>

                        <div class="setting-title">
                            Afirmasi Pribadi
                        </div>

                        <div class="setting-description">
                            Afirmasi yang kamu buat menjadi pengingat
                            positif untuk diri sendiri dan perlu dijaga
                            sebagai catatan pribadi pengguna.
                        </div>

                    </div>

                </div>

            </div>


            <!-- PERLINDUNGAN AKUN -->

            <div class="info-box">

                <div class="d-flex gap-3 align-items-start">

                    <div class="info-icon"
                         style="background:#e8f5ff; color:#4299d1;">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <div>

                        <div class="setting-title">
                            Perlindungan Akun
                        </div>

                        <div class="setting-description">
                            Jaga kerahasiaan kata sandi dan kode OTP.
                            Jangan membagikan informasi login kepada
                            orang lain agar akun tetap aman.
                        </div>

                    </div>

                </div>

            </div>


            <!-- TIPS KEAMANAN -->

            <div class="privacy-tip">

                <div class="privacy-tip-icon">
                    💡
                </div>

                <div>

                    <strong>
                        Tips Menjaga Privasi
                    </strong>

                    <p>
                        Gunakan kata sandi yang kuat dan selalu
                        pastikan kamu keluar dari akun ketika
                        menggunakan perangkat bersama.
                    </p>

                </div>

                <div class="ms-auto" style="font-size:23px;">
                    💗
                </div>

            </div>


        <!-- =================================
             NOTIFIKASI
        ================================== -->

        <?php elseif ($bagian === 'notifikasi'): ?>

            <form method="POST" action="pengaturan.php?bagian=notifikasi">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrf_token); ?>">

                <div class="info-box d-flex justify-content-between align-items-center gap-3">

                    <div>

                        <div class="setting-title">
                            Notifikasi Pesan
                        </div>

                        <div class="setting-description">
                            Preferensi pemberitahuan ketika ada pesan baru.
                        </div>

                    </div>

                    <div class="form-check form-switch">

                        <input class="form-check-input"
                               type="checkbox"
                               name="notif_pesan"
                               value="1"
                               <?= $setting['notif_pesan'] ? 'checked' : ''; ?>>

                    </div>

                </div>


                <div class="info-box d-flex justify-content-between align-items-center gap-3">

                    <div>

                        <div class="setting-title">
                            Aktivitas Forum
                        </div>

                        <div class="setting-description">
                            Preferensi pemberitahuan interaksi forum.
                        </div>

                    </div>

                    <div class="form-check form-switch">

                        <input class="form-check-input"
                               type="checkbox"
                               name="notif_forum"
                               value="1"
                               <?= $setting['notif_forum'] ? 'checked' : ''; ?>>

                    </div>

                </div>


                <div class="info-box d-flex justify-content-between align-items-center gap-3">

                    <div>

                        <div class="setting-title">
                            Pengingat Harian
                        </div>

                        <div class="setting-description">
                            Preferensi pengingat jurnal dan afirmasi.
                        </div>

                    </div>

                    <div class="form-check form-switch">

                        <input class="form-check-input"
                               type="checkbox"
                               name="notif_pengingat"
                               value="1"
                               <?= $setting['notif_pengingat'] ? 'checked' : ''; ?>>

                    </div>

                </div>


                <button type="submit"
                        name="simpan_notifikasi"
                        class="btn btn-purple">

                    <i class="bi bi-save me-1"></i>
                    Simpan Pengaturan

                </button>

            </form>


        <!-- =================================
             TAMPILAN
        ================================== -->

        <?php elseif ($bagian === 'tampilan'): ?>

            <form method="POST" action="pengaturan.php?bagian=tampilan">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrf_token); ?>">

                <div class="mb-4">

                    <label class="form-label">
                        Tema Tampilan
                    </label>

                    <select name="tema" class="form-select">

                        <option value="terang"
                            <?= $tema === 'terang' ? 'selected' : ''; ?>>
                            Terang
                        </option>

                        <option value="gelap"
                            <?= $tema === 'gelap' ? 'selected' : ''; ?>>
                            Gelap
                        </option>

                    </select>

                    <small class="text-muted">
                        Pilih tema yang nyaman untuk digunakan.
                    </small>

                </div>


                <div class="mb-4">

                    <label class="form-label">
                        Ukuran Tulisan
                    </label>

                    <select name="ukuran_font" class="form-select">

                        <option value="kecil"
                            <?= $ukuran_font === 'kecil' ? 'selected' : ''; ?>>
                            Kecil
                        </option>

                        <option value="normal"
                            <?= $ukuran_font === 'normal' ? 'selected' : ''; ?>>
                            Normal
                        </option>

                        <option value="besar"
                            <?= $ukuran_font === 'besar' ? 'selected' : ''; ?>>
                            Besar
                        </option>

                    </select>

                </div>


                <button type="submit"
                        name="simpan_tampilan"
                        class="btn btn-purple">

                    <i class="bi bi-palette me-1"></i>
                    Simpan Tampilan

                </button>

            </form>


        <!-- =================================
             TENTANG RUANG PUAN
        ================================== -->

        <?php elseif ($bagian === 'tentang'): ?>

            <div class="text-center py-4">

                <div style="font-size:55px;">
                    💜
                </div>

                <h4 class="fw-bold mt-3"
                    style="color:#7c3aed;">

                    Ruang Puan Digital

                </h4>

                <p class="text-muted"
                   style="font-size:13px; line-height:1.9; max-width:560px; margin:auto;">

                    Ruang Puan Digital merupakan platform berbasis
                    web yang dirancang sebagai ruang aman bagi
                    perempuan untuk mengenali emosi, melakukan
                    refleksi diri, memperoleh informasi, serta
                    membangun dukungan melalui komunitas.

                </p>

                <div class="mt-3">

                    <span class="badge rounded-pill"
                          style="background:#f3e8ff; color:#7c3aed; padding:9px 15px;">

                        Safe Space for Women

                    </span>

                </div>

            </div>

        <?php endif; ?>

    </div>

    <?php endif; ?>


    <!-- FOOTER -->

    <div class="text-center text-muted py-4" style="font-size:11px;">

        Ruang Puan Digital · Ruang Aman untuk Bertumbuh 💜

    </div>

</div>


<!-- JAVASCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// SIDEBAR MOBILE

const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarClose = document.getElementById('sidebarClose');
const sidebarMenu = document.getElementById('sidebarMenu');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');

function toggleSidebar() {

    sidebarMenu.classList.toggle('show');
    sidebarBackdrop.classList.toggle('d-none');

}

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', toggleSidebar);
}

if (sidebarClose) {
    sidebarClose.addEventListener('click', toggleSidebar);
}

if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', toggleSidebar);
}

</script>

</body>
</html>
