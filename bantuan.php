
<?php
session_start();
include 'koneksi.php';

// ==========================================
// 1. KONEKSI DAN SESSION
// ==========================================

$db = isset($koneksi) ? $koneksi : (isset($conn) ? $conn : null);

if (!$db) {
    die("Koneksi database tidak ditemukan.");
}

$id_user = 0;

if (isset($_SESSION['id'])) {
    $id_user = (int) $_SESSION['id'];
} elseif (isset($_SESSION['user_id'])) {
    $id_user = (int) $_SESSION['user_id'];
} elseif (isset($_SESSION['id_user'])) {
    $id_user = (int) $_SESSION['id_user'];
}

if ($id_user <= 0) {
    header("Location: auth/login.php");
    exit;
}

// ==========================================
// 2. TOKEN KEAMANAN
// ==========================================

if (empty($_SESSION['csrf_bantuan'])) {
    $_SESSION['csrf_bantuan'] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION['csrf_bantuan'];

// ==========================================
// 3. BUAT TABEL MASUKAN
// ==========================================

$sql_tabel = "CREATE TABLE IF NOT EXISTS bantuan_masukan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NULL,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($db, $sql_tabel);

// ==========================================
// 4. PROSES FORM KRITIK DAN SARAN
// ==========================================

$pesan_sukses = "";
$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_masukan'])) {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_bantuan'], $token)) {
        $pesan_error = "Permintaan tidak valid. Silakan muat ulang halaman.";
    } else {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $isi_pesan = trim($_POST['pesan'] ?? '');

        if ($nama === '' || $email === '' || $kategori === '' || $isi_pesan === '') {
            $pesan_error = "Mohon lengkapi seluruh kolom terlebih dahulu.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan_error = "Format email tidak valid.";
        } elseif (strlen($isi_pesan) > 3000) {
            $pesan_error = "Pesan maksimal 3000 karakter.";
        } else {

            $query = "INSERT INTO bantuan_masukan
                      (id_user, nama, email, kategori, pesan)
                      VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($db, $query);

            if ($stmt) {
                mysqli_stmt_bind_param(
                    $stmt,
                    "issss",
                    $id_user,
                    $nama,
                    $email,
                    $kategori,
                    $isi_pesan
                );

                if (mysqli_stmt_execute($stmt)) {
                    $pesan_sukses = "Terima kasih! Masukan kamu berhasil dikirim kepada pengelola Ruang Puan Digital.";
                    $_SESSION['csrf_bantuan'] = bin2hex(random_bytes(32));
                    $csrf_token = $_SESSION['csrf_bantuan'];
                } else {
                    $pesan_error = "Masukan belum berhasil disimpan. Silakan coba kembali.";
                }

                mysqli_stmt_close($stmt);
            } else {
                $pesan_error = "Terjadi kesalahan saat memproses masukan.";
            }
        }
    }
}

// ==========================================
// 5. AMBIL DATA PENGGUNA
// ==========================================

$nama_pengguna = "";
$email_pengguna = "";

$stmt_user = mysqli_prepare(
    $db,
    "SELECT nama, email FROM users WHERE id = ? LIMIT 1"
);

if ($stmt_user) {
    mysqli_stmt_bind_param($stmt_user, "i", $id_user);
    mysqli_stmt_execute($stmt_user);
    mysqli_stmt_bind_result($stmt_user, $nama_db, $email_db);

    if (mysqli_stmt_fetch($stmt_user)) {
        $nama_pengguna = $nama_db ?? "";
        $email_pengguna = $email_db ?? "";
    }

    mysqli_stmt_close($stmt_user);
}

if ($nama_pengguna === "") {
    $nama_pengguna = $_SESSION['nama'] ?? "";
}

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pusat Bantuan | Ruang Puan Digital</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --ungu: #9272b5;
    --ungu-tua: #70528f;
    --ungu-muda: #eee7f6;
    --pink: #f6dce9;
    --pink-tua: #e9bcd2;
    --putih: #ffffff;
    --teks: #51445e;
    --abu: #91869a;
    --latar: #faf8fc;
    --border: #eee8f2;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--latar);
    color: var(--teks);
}

a {
    text-decoration: none;
    color: inherit;
}

button, input, textarea, select {
    font-family: inherit;
}

.container {
    width: min(1160px, 92%);
    margin: auto;
}

/* HEADER */

.header {
    background: white;
    padding: 17px 0;
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.logo {
    display: flex;
    align-items: center;
    gap: 11px;
}

.logo-icon {
    width: 43px;
    height: 43px;
    background: linear-gradient(135deg, #d9c5ed, #f5d9e8);
    border-radius: 14px;
    display: grid;
    place-items: center;
    color: var(--ungu-tua);
    font-size: 20px;
}

.logo h2 {
    font-size: 17px;
    color: var(--ungu-tua);
    font-weight: 700;
}

.logo span {
    display: block;
    font-size: 10px;
    color: var(--abu);
    letter-spacing: 1px;
}

.back-btn {
    padding: 10px 17px;
    border-radius: 12px;
    background: var(--ungu-muda);
    color: var(--ungu-tua);
    font-size: 12px;
    font-weight: 600;
    transition: .3s;
}

.back-btn:hover {
    background: var(--ungu);
    color: white;
}

/* HERO */

.hero {
    margin-top: 32px;
    padding: 38px 45px;
    border-radius: 25px;
    background: linear-gradient(120deg, #eee5f7, #fceaf2);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    overflow: hidden;
    position: relative;
}

.hero-text {
    max-width: 650px;
    position: relative;
    z-index: 2;
}

.hero-label {
    display: inline-block;
    background: rgba(255,255,255,.75);
    color: var(--ungu-tua);
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 15px;
}

.hero h1 {
    font-size: 30px;
    line-height: 1.4;
    color: #624a7b;
    margin-bottom: 12px;
}

.hero p {
    color: #796b83;
    font-size: 13px;
    line-height: 1.9;
}

.hero-art {
    width: 180px;
    height: 180px;
    flex-shrink: 0;
    border-radius: 50%;
    background: rgba(255,255,255,.55);
    display: grid;
    place-items: center;
    position: relative;
}

.hero-art i {
    font-size: 85px;
    color: #a887c5;
}

.hero-art .heart {
    position: absolute;
    font-size: 25px;
    color: #df94b9;
    top: 18px;
    right: 12px;
}

/* SECTION */

.section {
    margin-top: 42px;
}

.section-heading {
    margin-bottom: 20px;
}

.section-heading h2 {
    font-size: 20px;
    color: var(--ungu-tua);
    margin-bottom: 5px;
}

.section-heading p {
    font-size: 12px;
    color: var(--abu);
}

/* PANDUAN */

.panduan-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
}

.panduan-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 19px;
    padding: 23px;
    transition: .3s;
    display: block;
}

.panduan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 9px 25px rgba(114, 83, 143, .10);
}

.panduan-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: var(--ungu-muda);
    color: var(--ungu);
    font-size: 20px;
    margin-bottom: 16px;
}

.panduan-card:nth-child(2) .panduan-icon,
.panduan-card:nth-child(5) .panduan-icon {
    background: #fceaf2;
    color: #d68caf;
}

.panduan-card:nth-child(3) .panduan-icon,
.panduan-card:nth-child(6) .panduan-icon {
    background: #fff1e6;
    color: #dc9a68;
}

.panduan-card h3 {
    font-size: 14px;
    color: #665276;
    margin-bottom: 8px;
}

.panduan-card p {
    font-size: 11px;
    color: var(--abu);
    line-height: 1.8;
}

.panduan-link {
    display: inline-block;
    color: var(--ungu);
    font-size: 11px;
    font-weight: 600;
    margin-top: 14px;
}

/* FAQ */

.faq-container {
    display: grid;
    gap: 12px;
}

.faq-item {
    background: white;
    border: 1px solid var(--border);
    border-radius: 15px;
    overflow: hidden;
}

.faq-question {
    width: 100%;
    border: none;
    background: white;
    padding: 18px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-align: left;
    cursor: pointer;
    color: #655174;
    font-size: 12px;
    font-weight: 600;
    gap: 15px;
}

.faq-question i {
    color: var(--ungu);
    transition: .3s;
}

.faq-answer {
    display: none;
    padding: 0 20px 18px;
    color: var(--abu);
    font-size: 11px;
    line-height: 1.9;
}

.faq-item.active .faq-answer {
    display: block;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

/* CONTACT */

.contact-card {
    background: linear-gradient(120deg, #8e70b0, #b594ce);
    padding: 30px;
    border-radius: 22px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.contact-card h3 {
    font-size: 19px;
    margin-bottom: 8px;
}

.contact-card p {
    font-size: 11px;
    line-height: 1.8;
    color: #f5eef9;
    max-width: 570px;
}

.email-box {
    background: rgba(255,255,255,.17);
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 14px;
    padding: 15px 18px;
    min-width: 260px;
}

.email-box small {
    display: block;
    font-size: 10px;
    opacity: .8;
    margin-bottom: 7px;
}

.email-box strong {
    display: block;
    font-size: 12px;
    margin-bottom: 13px;
    word-break: break-word;
}

.email-button {
    display: inline-block;
    background: white;
    color: var(--ungu-tua);
    padding: 9px 15px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    transition: .3s;
}

.email-button:hover {
    background: #f8eaf3;
}

/* FORM MASUKAN */

.form-card {
    background: white;
    padding: 27px;
    border: 1px solid var(--border);
    border-radius: 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px;
}

.form-group {
    margin-bottom: 17px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: #69547c;
    margin-bottom: 8px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #e9e1ef;
    background: #fdfbfe;
    border-radius: 11px;
    padding: 12px 14px;
    font-size: 11px;
    color: var(--teks);
    outline: none;
    transition: .3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #b49aca;
    box-shadow: 0 0 0 3px rgba(180,154,202,.13);
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.submit-button {
    border: none;
    background: linear-gradient(120deg, #9071b1, #b28bc9);
    color: white;
    padding: 12px 23px;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .3s;
}

.submit-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(120, 83, 151, .2);
}

.alert {
    padding: 13px 16px;
    border-radius: 11px;
    font-size: 11px;
    margin-bottom: 18px;
    line-height: 1.7;
}

.alert.success {
    background: #e9f7ed;
    color: #39784a;
}

.alert.error {
    background: #fff0f0;
    color: #b54e58;
}

/* FOOTER */

.footer {
    text-align: center;
    padding: 35px 15px;
    margin-top: 35px;
    border-top: 1px solid var(--border);
    color: var(--abu);
    font-size: 10px;
    line-height: 2;
}

.footer i {
    color: #d88eae;
}

/* RESPONSIVE */

@media(max-width: 850px) {
    .panduan-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .hero h1 {
        font-size: 25px;
    }

    .hero-art {
        width: 140px;
        height: 140px;
    }

    .hero-art i {
        font-size: 65px;
    }
}

@media(max-width: 600px) {
    .header {
        padding: 13px 0;
    }

    .logo h2 {
        font-size: 14px;
    }

    .logo-icon {
        width: 38px;
        height: 38px;
    }

    .back-btn {
        padding: 9px 12px;
        font-size: 10px;
    }

    .hero {
        margin-top: 20px;
        padding: 25px 22px;
        border-radius: 19px;
    }

    .hero h1 {
        font-size: 21px;
    }

    .hero p {
        font-size: 11px;
    }

    .hero-art {
        width: 85px;
        height: 85px;
    }

    .hero-art i {
        font-size: 42px;
    }

    .hero-art .heart {
        font-size: 16px;
    }

    .section {
        margin-top: 30px;
    }

    .section-heading h2 {
        font-size: 17px;
    }

    .panduan-grid {
        grid-template-columns: 1fr 1fr;
        gap: 11px;
    }

    .panduan-card {
        padding: 15px;
        border-radius: 15px;
    }

    .panduan-icon {
        width: 40px;
        height: 40px;
        font-size: 17px;
        margin-bottom: 12px;
    }

    .panduan-card h3 {
        font-size: 12px;
    }

    .panduan-card p {
        font-size: 10px;
    }

    .contact-card {
        flex-direction: column;
        align-items: stretch;
        padding: 22px;
    }

    .contact-card h3 {
        font-size: 17px;
    }

    .email-box {
        min-width: 0;
    }

    .form-card {
        padding: 19px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .form-group.full {
        grid-column: auto;
    }

    .submit-button {
        width: 100%;
    }
}
</style>
</head>

<body>

<!-- HEADER -->

<header class="header">
    <div class="container header-content">

        <div class="logo">
            <div class="logo-icon">
                <i class="fa-solid fa-spa"></i>
            </div>

            <div>
                <h2>Ruang Puan Digital</h2>
                <span>YOUR SAFE SPACE</span>
            </div>
        </div>

        <a href="pengaturan.php" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

    </div>
</header>

<main class="container">

    <!-- HERO -->

    <section class="hero">

        <div class="hero-text">

            <span class="hero-label">
                <i class="fa-solid fa-heart"></i>
                PUSAT BANTUAN
            </span>

            <h1>Ada yang bisa kami bantu?</h1>

            <p>
                Selamat datang di pusat bantuan Ruang Puan Digital.
                Temukan panduan penggunaan fitur, jawaban atas pertanyaan,
                atau sampaikan kendala yang kamu alami.
                Kami siap membantu perjalananmu menemukan ruang aman untuk diri sendiri.
            </p>

        </div>

        <div class="hero-art">
            <i class="fa-solid fa-headset"></i>
            <i class="fa-solid fa-heart heart"></i>
        </div>

    </section>

    <!-- PANDUAN FITUR -->

    <section class="section">

        <div class="section-heading">
            <h2><i class="fa-solid fa-book-open"></i> Panduan Penggunaan</h2>
            <p>Kenali berbagai fitur yang tersedia di Ruang Puan Digital.</p>
        </div>

        <div class="panduan-grid">

            <a href="mood/mood_tracker.php" class="panduan-card">
                <div class="panduan-icon">
                    <i class="fa-solid fa-face-smile"></i>
                </div>
                <h3>Mood Tracker</h3>
                <p>
                    Catat suasana hati harian untuk membantu mengenali
                    perubahan emosi dari waktu ke waktu.
                </p>
                <span class="panduan-link">Pelajari fitur <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a href="mood/jurnal.php" class="panduan-card">
                <div class="panduan-icon">
                    <i class="fa-solid fa-book-heart"></i>
                </div>
                <h3>Jurnal Harian</h3>
                <p>
                    Tuliskan cerita, pengalaman, dan perasaan pribadi
                    melalui ruang refleksi yang bersifat pribadi.
                </p>
                <span class="panduan-link">Pelajari fitur <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a href="grafik.php" class="panduan-card">
                <div class="panduan-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h3>Grafik Emosi</h3>
                <p>
                    Lihat rangkuman perkembangan suasana hati
                    berdasarkan catatan yang telah kamu buat.
                </p>
                <span class="panduan-link">Pelajari fitur <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a href="afirmasi.php" class="panduan-card">
                <div class="panduan-icon">
                    <i class="fa-solid fa-sun"></i>
                </div>
                <h3>Afirmasi Positif</h3>
                <p>
                    Temukan kalimat positif untuk membangun
                    penghargaan terhadap diri sendiri.
                </p>
                <span class="panduan-link">Pelajari fitur <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a href="forum.php" class="panduan-card">
                <div class="panduan-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3>Forum Safe Space</h3>
                <p>
                    Berbagi cerita, memberikan dukungan,
                    dan berinteraksi dengan anggota komunitas.
                </p>
                <span class="panduan-link">Pelajari fitur <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a href="artikel.php" class="panduan-card">
                <div class="panduan-icon">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <h3>Artikel dan Self-Care</h3>
                <p>
                    Baca berbagai informasi mengenai kesehatan emosional,
                    pengembangan diri, dan perawatan diri.
                </p>
                <span class="panduan-link">Pelajari fitur <i class="fa-solid fa-arrow-right"></i></span>
            </a>

        </div>

    </section>

    <!-- FAQ -->

    <section class="section">

        <div class="section-heading">
            <h2><i class="fa-solid fa-circle-question"></i> Pertanyaan yang Sering Diajukan</h2>
            <p>Temukan jawaban dari beberapa pertanyaan seputar penggunaan platform.</p>
        </div>

        <div class="faq-container">

            <div class="faq-item">
                <button class="faq-question">
                    Bagaimana cara mengubah foto profil?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Buka menu profil atau pengaturan akun, kemudian pilih
                    opsi edit profil. Kamu dapat mengganti foto profil
                    dengan gambar baru dan menyimpan perubahan.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Apakah jurnal pribadi dapat dilihat pengguna lain?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Jurnal pribadi ditujukan untuk menyimpan refleksi
                    masing-masing pengguna. Pastikan kamu menggunakan
                    akun pribadi dan tidak membagikan informasi login
                    kepada orang lain.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Bagaimana cara mencatat suasana hati?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Masuk ke menu Mood Tracker, pilih suasana hati yang
                    menggambarkan keadaanmu, kemudian simpan catatan.
                    Data yang tersimpan dapat digunakan untuk melihat
                    perkembangan suasana hati.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Mengapa grafik emosi belum menampilkan data?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Grafik emosi membutuhkan data pencatatan suasana hati.
                    Jika belum ada catatan, silakan gunakan fitur Mood
                    Tracker terlebih dahulu.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Bagaimana cara menggunakan forum komunitas?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Buka menu Forum Safe Space untuk melihat unggahan
                    komunitas. Kamu dapat berinteraksi melalui fitur
                    suka, komentar, simpan, dan fitur lain yang tersedia.
                    Tetap gunakan bahasa yang sopan dan saling menghargai.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Bagaimana jika saya lupa kata sandi?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Silakan hubungi pengelola melalui email yang tercantum
                    pada bagian Hubungi Kami untuk mendapatkan bantuan
                    terkait akses akun.
                </div>
            </div>

        </div>

    </section>

    <!-- HUBUNGI KAMI -->

    <section class="section">

        <div class="contact-card">

            <div>
                <h3><i class="fa-solid fa-envelope"></i> Masih membutuhkan bantuan?</h3>

                <p>
                    Jika kamu mengalami kendala atau memiliki pertanyaan
                    seputar penggunaan Ruang Puan Digital, silakan
                    hubungi pengelola melalui email berikut.
                </p>
            </div>

            <div class="email-box">

                <small>EMAIL PENGELOLA</small>

                <strong>audrikirana0023@gmail.com</strong>

                <a
                    href="mailto:audrikirana0023@gmail.com?subject=Bantuan%20Ruang%20Puan%20Digital"
                    class="email-button"
                >
                    <i class="fa-solid fa-paper-plane"></i>
                    Kirim Email
                </a>

            </div>

        </div>

    </section>

    <!-- KRITIK DAN SARAN -->

    <section class="section">

        <div class="section-heading">
            <h2><i class="fa-solid fa-comment-dots"></i> Kritik dan Saran</h2>
            <p>
                Pendapatmu membantu kami mengembangkan Ruang Puan Digital
                menjadi platform yang lebih baik.
            </p>
        </div>

        <div class="form-card">

            <?php if ($pesan_sukses !== ''): ?>
                <div class="alert success">
                    <i class="fa-solid fa-circle-check"></i>
                    <?= aman($pesan_sukses); ?>
                </div>
            <?php endif; ?>

            <?php if ($pesan_error !== ''): ?>
                <div class="alert error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= aman($pesan_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= aman($csrf_token); ?>"
                >

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            placeholder="Masukkan nama kamu"
                            value="<?= aman($nama_pengguna); ?>"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan email aktif"
                            value="<?= aman($email_pengguna); ?>"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="form-group full">
                        <label>Kategori Masukan</label>

                        <select name="kategori" required>
                            <option value="">Pilih kategori masukan</option>
                            <option value="Kendala Penggunaan">Kendala Penggunaan</option>
                            <option value="Saran Fitur">Saran Fitur</option>
                            <option value="Tampilan Platform">Tampilan Platform</option>
                            <option value="Laporan Kesalahan">Laporan Kesalahan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Pesan atau Masukan</label>

                        <textarea
                            name="pesan"
                            placeholder="Tuliskan kritik, saran, atau kendala yang ingin kamu sampaikan..."
                            maxlength="3000"
                            required
                        ></textarea>
                    </div>

                </div>

                <button type="submit" name="kirim_masukan" class="submit-button">
                    <i class="fa-solid fa-paper-plane"></i>
                    Kirim Masukan
                </button>

            </form>

        </div>

    </section>

</main>

<!-- FOOTER -->

<footer class="footer">
    <p>
        © <?= date('Y'); ?> Ruang Puan Digital.
        Dibuat dengan <i class="fa-solid fa-heart"></i> untuk ruang tumbuh setiap perempuan.
    </p>
    <p>Tempat untuk bercerita, memahami diri, dan bertumbuh bersama.</p>
</footer>

<script>
// FAQ ACCORDION

document.querySelectorAll('.faq-question').forEach(function(button) {

    button.addEventListener('click', function() {

        const item = this.parentElement;
        const sedangAktif = item.classList.contains('active');

        document.querySelectorAll('.faq-item').forEach(function(faq) {
            faq.classList.remove('active');
        });

        if (!sedangAktif) {
            item.classList.add('active');
        }

    });

});
</script>

</body>
</html>
