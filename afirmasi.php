
<?php
session_start();
include 'koneksi.php';

// ==========================================
// 1. PROTEKSI LOGIN
// ==========================================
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
    exit();
}

// ==========================================
// 2. BUAT TABEL AFIRMASI
// ==========================================
mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS afirmasi_pribadi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL,
        isi TEXT NOT NULL,
        favorit TINYINT(1) DEFAULT 0,
        tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// ==========================================
// 3. AMBIL NAMA PENGGUNA
// ==========================================
$stmt_user = mysqli_prepare(
    $koneksi,
    "SELECT nama FROM users WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt_user, "i", $id_user);
mysqli_stmt_execute($stmt_user);

$result_user = mysqli_stmt_get_result($stmt_user);
$user = mysqli_fetch_assoc($result_user);

$nama = $user['nama'] ?? 'Puan';

// ==========================================
// 4. DAFTAR AFIRMASI HARIAN
// ==========================================
$daftar_afirmasi = [
    "Aku berharga dan layak mendapatkan hal-hal baik dalam hidupku.",
    "Aku cukup, bahkan ketika aku merasa belum sempurna.",
    "Aku percaya pada kemampuan diriku sendiri.",
    "Aku berhak bahagia tanpa harus bergantung pada validasi orang lain.",
    "Aku sedang bertumbuh dan setiap prosesku memiliki arti.",
    "Aku pantas mendapatkan hubungan yang sehat dan saling menghargai.",
    "Aku tidak harus membandingkan perjalanan hidupku dengan orang lain.",
    "Aku mampu melewati hari ini dengan perlahan dan penuh keberanian.",
    "Aku berhak beristirahat tanpa merasa bersalah.",
    "Aku bangga pada diriku yang terus berusaha.",
    "Aku memiliki hak untuk menentukan batasan dalam hidupku.",
    "Aku menerima diriku dengan segala kelebihan dan kekuranganku.",
    "Aku tidak perlu menjadi sempurna untuk merasa berharga.",
    "Aku pantas mendapatkan cinta, termasuk dari diriku sendiri.",
    "Aku percaya bahwa masa depanku masih menyimpan banyak kesempatan baik."
];

$hari_ke = (int) date('z');

$indeks_harian = $hari_ke % count($daftar_afirmasi);

$afirmasi_hari_ini = $daftar_afirmasi[$indeks_harian];

// ==========================================
// 5. PROSES SIMPAN, HAPUS, DAN FAVORIT
// ==========================================
$pesan = '';
$jenis_pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // SIMPAN AFIRMASI
    if (isset($_POST['simpan_afirmasi'])) {

        $isi = trim($_POST['isi_afirmasi'] ?? '');

        if ($isi === '') {
            $_SESSION['pesan_afirmasi'] = "Afirmasi tidak boleh kosong.";
            $_SESSION['jenis_afirmasi'] = "danger";

        } elseif (mb_strlen($isi) > 1000) {
            $_SESSION['pesan_afirmasi'] = "Afirmasi maksimal 1000 karakter.";
            $_SESSION['jenis_afirmasi'] = "danger";

        } else {

            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO afirmasi_pribadi (id_user, isi)
                 VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "is", $id_user, $isi);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['pesan_afirmasi'] =
                    "Afirmasi berhasil disimpan. Terus semangati dirimu sendiri! 💗";

                $_SESSION['jenis_afirmasi'] = "success";

            } else {
                $_SESSION['pesan_afirmasi'] =
                    "Afirmasi gagal disimpan.";

                $_SESSION['jenis_afirmasi'] = "danger";
            }
        }

        header("Location: afirmasi.php");
        exit();
    }

    // HAPUS AFIRMASI
    if (isset($_POST['hapus_afirmasi'])) {

        $id = (int) ($_POST['id_afirmasi'] ?? 0);

        $stmt = mysqli_prepare(
            $koneksi,
            "DELETE FROM afirmasi_pribadi
             WHERE id = ? AND id_user = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);
        mysqli_stmt_execute($stmt);

        $_SESSION['pesan_afirmasi'] =
            "Afirmasi berhasil dihapus.";

        $_SESSION['jenis_afirmasi'] = "success";

        header("Location: afirmasi.php");
        exit();
    }

    // FAVORIT AFIRMASI
    if (isset($_POST['favorit_afirmasi'])) {

        $id = (int) ($_POST['id_afirmasi'] ?? 0);

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE afirmasi_pribadi
             SET favorit = IF(favorit = 1, 0, 1)
             WHERE id = ? AND id_user = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);
        mysqli_stmt_execute($stmt);

        header("Location: afirmasi.php");
        exit();
    }
}

// ==========================================
// 6. AMBIL NOTIFIKASI
// ==========================================
if (isset($_SESSION['pesan_afirmasi'])) {

    $pesan = $_SESSION['pesan_afirmasi'];
    $jenis_pesan = $_SESSION['jenis_afirmasi'] ?? 'success';

    unset($_SESSION['pesan_afirmasi']);
    unset($_SESSION['jenis_afirmasi']);
}

// ==========================================
// 7. AMBIL RIWAYAT AFIRMASI
// ==========================================
$stmt_riwayat = mysqli_prepare(
    $koneksi,
    "SELECT * FROM afirmasi_pribadi
     WHERE id_user = ?
     ORDER BY tanggal DESC"
);

mysqli_stmt_bind_param($stmt_riwayat, "i", $id_user);
mysqli_stmt_execute($stmt_riwayat);

$result_riwayat = mysqli_stmt_get_result($stmt_riwayat);

$riwayat = [];

while ($row = mysqli_fetch_assoc($result_riwayat)) {
    $riwayat[] = $row;
}

$total_afirmasi = count($riwayat);

$total_favorit = 0;

foreach ($riwayat as $item) {
    if ((int)$item['favorit'] === 1) {
        $total_favorit++;
    }
}

// ==========================================
// 8. FORMAT TANGGAL INDONESIA
// ==========================================
function tanggalIndonesia($tanggal) {

    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $waktu = strtotime($tanggal);

    return date('d', $waktu) . ' ' .
        $bulan[(int)date('n', $waktu)] . ' ' .
        date('Y', $waktu);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Afirmasi Harian - Ruang Puan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body {
            background: #fcfaff;
            font-family: 'Segoe UI', Roboto, sans-serif;
            color: #333;
        }

        /* =========================
           SIDEBAR
        ========================= */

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
            transition: transform .3s ease;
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

        /* =========================
           KONTEN UTAMA
        ========================= */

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
            font-size: 14px;
        }

        .custom-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid #f3f0fa;
            box-shadow: 0 4px 20px rgba(124, 58, 237, .04);
            margin-bottom: 24px;
        }

        /* =========================
           BANNER
        ========================= */

        .welcome-card {
            background: linear-gradient(120deg, #f3e8ff, #fff0f7);
            border-radius: 22px;
            padding: 28px;
            border: 1px solid #f1e5ff;
            position: relative;
            overflow: hidden;
        }

        .welcome-card h2 {
            color: #5b21b6;
            font-weight: 800;
        }

        .welcome-card p {
            color: #77708d;
            font-size: 14px;
            margin-bottom: 0;
            line-height: 1.7;
        }

        .welcome-decoration {
            position: absolute;
            right: 30px;
            top: 10px;
            font-size: 75px;
            opacity: .18;
        }

        /* =========================
           AFIRMASI HARIAN
        ========================= */

        .daily-card {
            background: linear-gradient(135deg, #f5edff, #fff0f6);
            border-radius: 22px;
            padding: 38px 25px;
            text-align: center;
            border: 1px solid #eee1ff;
            position: relative;
            overflow: hidden;
        }

        .daily-label {
            display: inline-block;
            background: white;
            color: #7c3aed;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .daily-quote {
            color: #4c1d95;
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: 600;
            line-height: 1.6;
            max-width: 750px;
            margin: auto;
            transition: opacity .2s;
        }

        .quote-heart {
            color: #d78ac5;
            font-size: 27px;
            margin-top: 15px;
        }

        /* =========================
           TOMBOL
        ========================= */

        .btn-purple {
            background: #7c3aed;
            color: white;
            border: none;
            border-radius: 11px;
            padding: 11px 22px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-purple:hover {
            background: #6d28d9;
            color: white;
        }

        /* =========================
           STATISTIK
        ========================= */

        .stat-box {
            background: white;
            border: 1px solid #f0eafa;
            border-radius: 16px;
            padding: 16px;
            height: 100%;
        }

        .stat-number {
            color: #7c3aed;
            font-size: 23px;
            font-weight: 800;
        }

        /* =========================
           FORM AFIRMASI
        ========================= */

        .form-control {
            border: 1px solid #e9dff5;
            border-radius: 13px;
            padding: 13px 15px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px rgba(167, 139, 250, .15);
        }

        /* =========================
           RIWAYAT AFIRMASI
        ========================= */

        .affirmation-item {
            background: #faf8ff;
            border: 1px solid #f1eafa;
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .affirmation-text {
            color: #51466b;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .icon-button {
            border: none;
            background: transparent;
            font-size: 18px;
            padding: 4px 7px;
        }

        /* =========================
           TIPS
        ========================= */

        .tip-card {
            background: #fff2f7;
            border: 1px solid #ffe3ef;
            border-radius: 18px;
            padding: 20px;
        }

        /* =========================
           MOBILE
        ========================= */

        .mobile-header {
            display: none;
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid #f0edf5;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        @media (max-width: 991.98px) {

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

            .daily-quote {
                font-size: 20px;
            }

            .welcome-decoration {
                font-size: 50px;
                right: 15px;
            }
        }

        @media (max-width: 576px) {

            .daily-card {
                padding: 28px 18px;
            }

            .custom-card {
                padding: 18px;
            }

            .welcome-card {
                padding: 22px;
            }

            .page-heading h2 {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

<!-- =========================
     HEADER MOBILE
========================= -->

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

<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar" id="sidebarMenu">

    <div>

        <div class="logo-area d-flex justify-content-between align-items-center">

            <div>
                <div class="logo-title">
                    💜 Ruang Puan
                </div>

                <div class="logo-sub">
                    Ruang untuk kamu, tumbuh dan tenang.
                </div>
            </div>

            <button class="btn-close d-lg-none"
                    id="sidebarClose">
            </button>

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

            <a href="afirmasi.php" class="active">
                <i class="bi bi-patch-check"></i>
                Afirmasi Harian
            </a>

            <a href="pengaturan.php">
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

<!-- =========================
     KONTEN UTAMA
========================= -->

<div class="main-wrapper">

    <!-- JUDUL HALAMAN -->

    <div class="page-heading mb-4">

        <h2 class="mb-1">
            Afirmasi Harian ♡
        </h2>

        <p class="mb-0">
            Mulai harimu dengan kata-kata baik untuk dirimu sendiri.
        </p>

    </div>

    <!-- NOTIFIKASI -->

    <?php if (!empty($pesan)): ?>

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

        <div class="welcome-decoration">
            🌸
        </div>

        <div style="position:relative; z-index:1;">

            <h2 class="mb-2">
                Hai, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>!
            </h2>

            <p>
                Hari ini adalah kesempatan baru untuk lebih menghargai dirimu sendiri.
                Kamu berharga, dan kamu sudah cukup. ♡
            </p>

        </div>

    </div>

    <!-- AFIRMASI HARI INI -->

    <div class="daily-card mb-4">

        <div class="daily-label">

            <i class="bi bi-sun-fill me-1"></i>
            AFIRMASI HARI INI

        </div>

        <div class="daily-quote" id="dailyAffirmation">

            “<?= htmlspecialchars(
                $afirmasi_hari_ini,
                ENT_QUOTES,
                'UTF-8'
            ); ?>”

        </div>

        <div class="quote-heart">
            ♡ ───── ✿ ───── ♡
        </div>

        <button type="button"
                class="btn btn-purple mt-3"
                onclick="gantiAfirmasi()">

            <i class="bi bi-arrow-repeat me-1"></i>
            Lihat Afirmasi Lainnya

        </button>

    </div>

    <!-- STATISTIK -->

    <div class="row g-3 mb-4">

        <div class="col-6">

            <div class="stat-box d-flex align-items-center gap-3">

                <div class="rounded-3 p-3"
                     style="background:#f3e8ff; color:#7c3aed;">

                    <i class="bi bi-journal-heart fs-4"></i>

                </div>

                <div>

                    <div class="text-muted" style="font-size:11px;">
                        Afirmasi Ditulis
                    </div>

                    <div class="stat-number">
                        <?= $total_afirmasi; ?>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-6">

            <div class="stat-box d-flex align-items-center gap-3">

                <div class="rounded-3 p-3"
                     style="background:#fff0f6; color:#ec4899;">

                    <i class="bi bi-heart-fill fs-4"></i>

                </div>

                <div>

                    <div class="text-muted" style="font-size:11px;">
                        Afirmasi Favorit
                    </div>

                    <div class="stat-number">
                        <?= $total_favorit; ?>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- FORM TULIS AFIRMASI -->

    <div class="custom-card">

        <div class="d-flex align-items-center gap-2 mb-2">

            <span class="fs-3">✍️</span>

            <div>

                <h5 class="fw-bold mb-0"
                    style="color:#5b21b6;">

                    Tulis Afirmasi Versimu

                </h5>

                <small class="text-muted">
                    Tuliskan hal baik yang ingin kamu ingat hari ini.
                </small>

            </div>

        </div>

        <form method="POST" action="afirmasi.php">

            <div class="mt-3 mb-3">

                <textarea
                    name="isi_afirmasi"
                    class="form-control"
                    rows="4"
                    maxlength="1000"
                    required
                    placeholder="Contoh: Aku bangga pada diriku karena sudah berusaha sejauh ini. Aku pantas bahagia dan memiliki masa depan yang baik."></textarea>

                <div class="text-end text-muted mt-2"
                     style="font-size:11px;">

                    Maksimal 1000 karakter

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-muted">

                    <i class="bi bi-lock-fill"></i>

                    Afirmasi ini bersifat pribadi dan hanya bisa kamu lihat.

                </small>

                <button type="submit"
                        name="simpan_afirmasi"
                        class="btn btn-purple">

                    <i class="bi bi-heart-fill me-1"></i>
                    Simpan Afirmasi

                </button>

            </div>

        </form>

    </div>

    <!-- RIWAYAT AFIRMASI -->

    <div class="custom-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <div>

                <h5 class="fw-bold mb-1"
                    style="color:#5b21b6;">

                    <i class="bi bi-clock-history me-1"></i>
                    Afirmasi Pribadiku

                </h5>

                <small class="text-muted">
                    Kumpulan kata-kata baik yang pernah kamu tulis.
                </small>

            </div>

            <span class="badge rounded-pill"
                  style="background:#f3e8ff; color:#7c3aed;">

                <?= $total_afirmasi; ?> Afirmasi

            </span>

        </div>

        <?php if (!empty($riwayat)): ?>

            <?php foreach ($riwayat as $item): ?>

                <div class="affirmation-item">

                    <div class="d-flex justify-content-between align-items-start gap-2">

                        <div class="flex-grow-1">

                            <div class="text-muted mb-2"
                                 style="font-size:11px;">

                                <i class="bi bi-calendar-heart"></i>

                                <?= tanggalIndonesia($item['tanggal']); ?>

                            </div>

                            <div class="affirmation-text">

                                “<?= nl2br(htmlspecialchars(
                                    $item['isi'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                )); ?>”

                            </div>

                        </div>

                        <div class="d-flex align-items-center">

                            <!-- FAVORIT -->

                            <form method="POST">

                                <input type="hidden"
                                       name="id_afirmasi"
                                       value="<?= (int)$item['id']; ?>">

                                <button type="submit"
                                        name="favorit_afirmasi"
                                        class="icon-button"
                                        title="Tandai favorit"
                                        style="color:<?= $item['favorit'] ? '#ec4899' : '#b9a9ca'; ?>;">

                                    <i class="bi <?= $item['favorit'] ? 'bi-heart-fill' : 'bi-heart'; ?>"></i>

                                </button>

                            </form>

                            <!-- HAPUS -->

                            <form method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus afirmasi ini?');">

                                <input type="hidden"
                                       name="id_afirmasi"
                                       value="<?= (int)$item['id']; ?>">

                                <button type="submit"
                                        name="hapus_afirmasi"
                                        class="icon-button text-danger"
                                        title="Hapus afirmasi">

                                    <i class="bi bi-trash3"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="text-center py-5">

                <div style="font-size:45px;">
                    🌷
                </div>

                <h6 class="fw-bold mt-2"
                    style="color:#6b4c91;">

                    Belum Ada Afirmasi Pribadi

                </h6>

                <p class="text-muted mb-0"
                   style="font-size:13px;">

                    Yuk, tuliskan kata-kata baik untuk dirimu sendiri.
                    Afirmasi pertamamu bisa dimulai hari ini.

                </p>

            </div>

        <?php endif; ?>

    </div>

    <!-- TIPS HARIAN -->

    <div class="tip-card mb-4">

        <div class="d-flex gap-3 align-items-start">

            <div style="font-size:30px;">
                🌼
            </div>

            <div>

                <h6 class="fw-bold mb-2"
                    style="color:#9d477c;">

                    Pengingat Kecil untuk Dirimu

                </h6>

                <p class="mb-0"
                   style="font-size:13px; color:#80647c; line-height:1.7;">

                    Tidak apa-apa jika hari ini belum berjalan sesuai harapan.
                    Kamu tidak harus selalu kuat dan sempurna.
                    Berikan dirimu kesempatan untuk beristirahat,
                    belajar, dan bertumbuh dengan caramu sendiri. ♡

                </p>

            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="text-center text-muted pb-3"
         style="font-size:11px;">

        Ruang Puan Digital · Ruang Aman untuk Bertumbuh 💜

    </div>

</div>

<!-- =========================
     JAVASCRIPT
========================= -->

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


// GANTI AFIRMASI HARIAN

const daftarAfirmasi = <?= json_encode(
    $daftar_afirmasi,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
); ?>;

let indeksAfirmasi = <?= $indeks_harian; ?>;

function gantiAfirmasi() {

    indeksAfirmasi =
        (indeksAfirmasi + 1) % daftarAfirmasi.length;

    const elemen =
        document.getElementById('dailyAffirmation');

    elemen.style.opacity = '0';

    setTimeout(function() {

        elemen.textContent =
            '“' + daftarAfirmasi[indeksAfirmasi] + '”';

        elemen.style.opacity = '1';

    }, 200);

}

</script>

</body>
</html>
