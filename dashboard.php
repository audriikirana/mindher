<?php
session_start();

if (!isset($_SESSION['id']) && !isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

include 'koneksi.php';

$id_user = isset($_SESSION['id'])
    ? (int)$_SESSION['id']
    : (int)$_SESSION['user_id'];

// Ambil SEMUA kolom user, bukan hanya kolom foto
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM users WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data_user = mysqli_fetch_assoc($result);

if (!$data_user) {
    die("Data pengguna tidak ditemukan.");
}

// Ambil nama
$nama = $data_user['nama']
    ?? $data_user['nama_lengkap']
    ?? 'Pengguna';

// Deteksi kolom foto menggunakan urutan yang SAMA
// dengan edit_profil.php dan proses_edit_profil.php
$daftar_kolom_foto = [
    'foto',
    'foto_profil',
    'avatar',
    'gambar',
    'profile_pic'
];

$nama_file_mentah = '';

foreach ($daftar_kolom_foto as $kolom) {
    if (
        isset($data_user[$kolom]) &&
        !empty($data_user[$kolom])
    ) {
        $nama_file_mentah = $data_user[$kolom];
        break;
    }
}

// Bersihkan nama file
$nama_file_foto = '';

if (!empty($nama_file_mentah)) {
    $nama_file_foto = basename(
        str_replace('\\', '/', $nama_file_mentah)
    );
}

// Lokasi folder fisik
$folder_fisik = __DIR__ . '/auth/uploads/';

// Lokasi URL
$folder_web = 'auth/uploads/';

// Tentukan foto profil
if (
    !empty($nama_file_foto) &&
    is_file($folder_fisik . $nama_file_foto)
) {
    $foto_profil = $folder_web .
        rawurlencode($nama_file_foto) .
        '?v=' . filemtime($folder_fisik . $nama_file_foto);

} else {
    $foto_profil = 'assets/img/default-user.png';
}

// ==========================================
// KUNCI PERBAIKAN 1: PENCANTUMAN EMOJI DINAMIS
// ==========================================
$tanggal_hari_ini = date('Y-m-d');

$query_mood_hari_ini = mysqli_query($koneksi, "SELECT mood FROM mood_tracker
    WHERE id_user = '$id_user' AND tanggal = '$tanggal_hari_ini'
    ORDER BY id DESC LIMIT 1");

$data_mood_hari_ini = mysqli_fetch_assoc($query_mood_hari_ini);

// Default awal jika belum mengisi
$mood_hari_ini_teks = "Belum Diisi";
$mood_hari_ini_emoji = "❓";
$self_care_count = 0;

if ($data_mood_hari_ini) {
    $mood_hari_ini_teks = trim($data_mood_hari_ini['mood']);

    $mood_lowercase = strtolower($mood_hari_ini_teks);

    if (strpos($mood_lowercase, 'sangat baik') !== false) {
        $mood_hari_ini_emoji = "🟢";
        $self_care_count = 2;

    } elseif (strpos($mood_lowercase, 'baik') !== false) {
        $mood_hari_ini_emoji = "🍏";
        $self_care_count = 2;

    } elseif (strpos($mood_lowercase, 'biasa') !== false || strpos($mood_lowercase, 'netral') !== false) {
        $mood_hari_ini_emoji = "🟡";
        $self_care_count = 3;

    } elseif (strpos($mood_lowercase, 'buruk') !== false || strpos($mood_lowercase, 'jelek') !== false) {
        $mood_hari_ini_emoji = "🍊";
        $self_care_count = 4;

    } elseif (strpos($mood_lowercase, 'sedih') !== false) {
        $mood_hari_ini_emoji = "🔵";
        $self_care_count = 4;

    } elseif (strpos($mood_lowercase, 'cemas') !== false || strpos($mood_lowercase, 'khawatir') !== false) {
        $mood_hari_ini_emoji = "🟣";
        $self_care_count = 4;

    } elseif (strpos($mood_lowercase, 'marah') !== false || strpos($mood_lowercase, 'kesal') !== false) {
        $mood_hari_ini_emoji = "🔴";
        $self_care_count = 3;

    } elseif (strpos($mood_lowercase, 'lelah') !== false || strpos($mood_lowercase, 'capek') !== false) {
        $mood_hari_ini_emoji = "⚫";
        $self_care_count = 5;

    } else {
        $mood_hari_ini_emoji = "🌸";
        $self_care_count = 2;
    }
}

// ==========================================
// KUNCI PERBAIKAN 2: JURNAL TERAKHIR
// ==========================================
$query_jurnal_terakhir = mysqli_query($koneksi, "SELECT tanggal FROM mood_tracker WHERE id_user = '$id_user' ORDER BY id DESC LIMIT 1");

$jurnal_terakhir = "Belum Pernah";

if ($query_jurnal_terakhir && mysqli_num_rows($query_jurnal_terakhir) > 0) {
    $data_jurnal = mysqli_fetch_assoc($query_jurnal_terakhir);
    $jurnal_terakhir = date('d M Y', strtotime($data_jurnal['tanggal']));
}

// ==========================================
// KUNCI PERBAIKAN 3: HITUNG STREAK
// ==========================================
$query_streak = mysqli_query($koneksi, "SELECT tanggal FROM mood_tracker WHERE id_user = '$id_user' GROUP BY tanggal ORDER BY tanggal DESC");

$streak = 0;

if ($query_streak && mysqli_num_rows($query_streak) > 0) {
    $dates = [];

    while ($row = mysqli_fetch_assoc($query_streak)) {
        $dates[] = $row['tanggal'];
    }

    $cek_tanggal = new DateTime($tanggal_hari_ini);

    if (!in_array($tanggal_hari_ini, $dates)) {
        $cek_tanggal->modify('-1 day');
    }

    while (in_array($cek_tanggal->format('Y-m-d'), $dates)) {
        $streak++;
        $cek_tanggal->modify('-1 day');
    }
}

// ==========================================
// KUNCI PERBAIKAN 4: GRAFIK MOOD MINGGUAN
// ==========================================
$mood_skala_map = [
    'Sangat Lelah' => 1,
    'Buruk'        => 2,
    'Sedih'        => 2,
    'Cemas'        => 2,
    'Marah'        => 3,
    'Biasa Saja'   => 3,
    'Baik'         => 4,
    'Sangat Baik'  => 5
];

// Ambil data mood 7 tanggal terakhir
$query_grafik = mysqli_query($koneksi, "SELECT tanggal, mood FROM mood_tracker
    WHERE id_user = '$id_user'
    ORDER BY tanggal DESC, id DESC");

$temp_grafik_data = [];

while ($row = mysqli_fetch_assoc($query_grafik)) {
    if (isset($row['tanggal']) && !isset($temp_grafik_data[$row['tanggal']])) {
        $temp_grafik_data[$row['tanggal']] = isset($mood_skala_map[$row['mood']])
            ? $mood_skala_map[$row['mood']]
            : 3;
    }

    if (count($temp_grafik_data) >= 7) break;
}

// Balik data agar urut dari lama ke baru
$temp_grafik_data = array_reverse($temp_grafik_data);

$labels_grafik = [];
$data_skala_grafik = [];

foreach ($temp_grafik_data as $tgl => $skala) {
    $labels_grafik[] = date('D', strtotime($tgl));
    $data_skala_grafik[] = $skala;
}

// Data default jika kosong
if (empty($labels_grafik)) {
    $labels_grafik = ['Sab', 'Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum'];
    $data_skala_grafik = [3, 3, 3, 3, 3, 3, 3];
}

// ==========================================
// AMBIL DATA MOOD UNTUK GRAFIK DOUGHNUT
// ==========================================
$query_sering_mood = mysqli_query($koneksi, "SELECT mood, COUNT(*) as jumlah FROM mood_tracker
    WHERE id_user = '$id_user' AND mood IS NOT NULL AND mood != ''
    GROUP BY mood ORDER BY jumlah DESC LIMIT 5");

$labels_pie = [];
$data_pie = [];

while ($row_pie = mysqli_fetch_assoc($query_sering_mood)) {
    $labels_pie[] = $row_pie['mood'];
    $data_pie[] = (int)$row_pie['jumlah'];
}

if (empty($labels_pie)) {
    $labels_pie = [];
    $data_pie = [];
}

// ==========================================
// DAFTAR PERTANYAAN REFLEKSI ACAK
// ==========================================
$daftar_pertanyaan = [
    "Jika sahabat baikmu sedang mengalami masalah atau kelelahan yang kamu rasakan saat ini, kata-kata penyemangat apa yang akan kamu bisikkan kepadanya untuk menenangkannya? Yuk, tulis dan katakan itu pada dirimu sendiri.",

    "Apa satu pencapaian kecil hari ini (bahkan sekadar berhasil bangun pagi atau minum air putih) yang membuatmu ingin berterima kasih pada tubuhmu sendiri?",

    "Kalau hatimu bisa berbicara dengan jujur tanpa takut dihakimi oleh siapa pun, perasaan apa yang sebenarnya paling ingin dia sampaikan saat ini?",

    "Pikirkan satu hal atau kesalahan di masa lalu yang membuatmu menyesal. Jika kamu bisa memeluk dirimu di waktu itu, kalimat penenang apa yang ingin kamu ucapkan?",

    "Apa satu kelebihan atau sifat baik dalam dirimu yang sering dilupakan orang lain, tetapi kamu tahu bahwa itu adalah kekuatan terbesarmu?",

    "Jika hari ini terasa sangat berat dan melelahkan, hal kecil apa yang bisa kamu lakukan malam ini sebagai bentuk hadiah dan rasa sayang untuk dirimu sendiri?"
];

$index_acak = array_rand($daftar_pertanyaan);
$pertanyaan_hari_ini = $daftar_pertanyaan[$index_acak];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ruang Puan Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #fcfaff;
            font-family: 'Segoe UI', Roboto, sans-serif;
            color: #333;
        }

        /* SIDEBAR LEFT */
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
            transition: transform 0.3s ease;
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
            line-height: 1.4;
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

        /* MAIN CONTENT SECTION */
        .main-wrapper {
            margin-left: 260px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }

        /* CARDS REUSABLE */
        .custom-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            border: none;
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.03);
            margin-bottom: 24px;
        }

        /* MINI STATS BLOCK */
        .stat-box {
            background: white;
            border-radius: 16px;
            padding: 16px;
            border: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            gap: 14px;
            height: 100%;
        }

        .stat-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        /* RIGHT SIDEBAR ITEMS */
        .user-profile-bar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 16px;
            margin-bottom: 30px;
        }

        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .selfcare-card {
            background: #fff5f5;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid #ffe4e6;
        }

        /* LISTS (ARTIKEL & FORUM) */
        .item-list-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            padding: 10px;
            border-radius: 12px;
            transition: .2s;
        }

        .item-list-link:hover {
            background: #f9fafb;
        }

        .img-thumb {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
        }

        .forum-icon {
            width: 36px;
            height: 36px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            flex-shrink: 0;
        }

        /* MOBILE RESPONSIVE NAV BAR */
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
        }
    </style>
</head>

<body>

    <!-- HEADER MOBILE -->
    <div class="mobile-header">
        <div class="logo-title" style="font-size: 18px;">💜 Ruang Puan</div>

        <button class="btn btn-light" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>
    </div>

    <div class="modal-backdrop fade show d-none" id="sidebarBackdrop" style="z-index: 1035;"></div>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebarMenu">

        <div>
            <div class="logo-area d-flex justify-content-between align-items-center">

                <div>
                    <div class="logo-title">💜 Ruang Puan</div>
                    <div class="logo-sub">Ruang untuk kamu, tumbuh dan tenang.</div>
                </div>

                <button class="btn-close d-lg-none" id="sidebarClose" aria-label="Close"></button>
            </div>

            <div class="menu">
                <a href="dashboard.php" class="active"><i class="bi bi-house-door-fill"></i> Beranda</a>

                <a href="mood/mood_tracker.php"><i class="bi bi-emoji-smile"></i> Mood Tracker</a>

                <a href="mood/jurnal.php"><i class="bi bi-journal-text"></i> Jurnal Harian</a>

                <a href="grafik.php"><i class="bi bi-graph-up"></i> Grafik Emosi</a>

                <a href="self_care.php"><i class="bi bi-heart"></i> Self-Care</a>

                <a href="artikel.php"><i class="bi bi-book"></i> Artikel</a>

                <a href="forum.php"><i class="bi bi-chat-square-heart"></i> Forum Safe Space</a>

                <a href="afirmasi.php"><i class="bi bi-patch-check"></i> Afirmasi Harian</a>

                <a href="pengaturan.php"><i class="bi bi-gear"></i> Pengaturan</a>

                <a href="bantuan.php"><i class="bi bi-question-circle"></i> Bantuan</a>
            </div>
        </div>

        <div>
            <div class="sidebar-footer-card mb-3">
                Jangan lupa tarik napas hari ini ya, kamu hebat! 👍
            </div>

            <div class="menu">
                <a href="auth/logout.php" class="text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <div class="container-fluid p-0">

            <div class="row">

                <!-- KOLOM KIRI -->
                <div class="col-lg-8 pe-lg-4">

                    <div class="mb-4">
                        <h2 class="fw-bold mb-1">
                            Halo, <?php echo htmlspecialchars($nama); ?> 🌸
                        </h2>

                        <p class="text-muted">
                            Selamat datang kembali di ruang amanmu.
                        </p>
                    </div>

                    <div id="alertContainer"></div>

                    <!-- KOTAK REFLEKSI -->
                    <div class="custom-card" style="background: linear-gradient(to bottom right, #ffffff, #faf8ff); border: 1px solid #eef2ff;">

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="fs-4">🌸</span>

                            <h5 class="fw-bold m-0" style="color: #4f46e5; font-size: 16px;">
                                Kotak Refleksi: Baik Pada Diri Sendiri
                            </h5>
                        </div>

                        <div class="p-3 mb-3" style="background: #f5f3ff; border-left: 4px solid #7c3aed; border-radius: 8px;">

                            <p class="fw-semibold text-dark mb-1" style="font-size: 14px;">
                                Pertanyaan Refleksi Saat Ini :
                            </p>

                            <p class="text-muted m-0" style="font-size: 13px; font-style: italic; line-height: 1.4;">
                                "<?php echo $pertanyaan_hari_ini; ?>"
                            </p>

                        </div>

                        <form id="formRefleksi">

                            <div class="mb-3">
                                <textarea
                                    class="form-control"
                                    name="pesan_refleksi"
                                    id="pesan_refleksi"
                                    rows="3"
                                    required
                                    placeholder="Tuliskan jawaban atau refleksimu di sini dengan jujur..."
                                    style="border-radius: 12px; border: 1px solid #e5e7eb; font-size: 13px; resize: none; transition: 0.2s;"
                                    onfocus="this.style.borderColor='#a78bfa'; this.style.boxShadow='0 0 0 3px rgba(167, 139, 250, 0.15)';"
                                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none';"
                                ></textarea>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">

                                <span class="text-muted" style="font-size: 11px;">
                                    🔒 Catatan ini bersifat privat & aman di Ruang Puan.
                                </span>

                                <button
                                    type="submit"
                                    class="btn btn-purple btn-sm"
                                    style="padding: 8px 20px; font-size: 12px; border-radius: 8px; background-color: #7c3aed; color: white;"
                                >
                                    Simpan Refleksi 💜
                                </button>

                            </div>

                        </form>

                        <div class="mt-3 pt-2 border-top" style="border-top-style: dashed !important;">

                            <button
                                class="btn btn-link p-0 text-decoration-none text-muted d-flex align-items-center gap-1"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseRiwayatRefleksi"
                                aria-expanded="false"
                                aria-controls="collapseRiwayatRefleksi"
                                style="font-size: 12px; font-weight: 500;"
                            >
                                <i class="bi bi-eye-slash-fill"></i>
                                Tampilkan / Sembunyikan Riwayat Refleksiku
                            </button>

                            <div class="collapse mt-3" id="collapseRiwayatRefleksi">

                                <h6 class="fw-bold mb-3" style="font-size: 13px; color: #4f46e5;">
                                    <i class="bi bi-clock-history"></i>
                                    Riwayat Kataku Pada Diri Sendiri
                                </h6>

                                <div id="riwayatList">

                                    <?php
                                    $query_riwayat = mysqli_query($koneksi, "SELECT tanggal, refleksi FROM mood_tracker
                                        WHERE id_user = '$id_user'
                                        AND refleksi IS NOT NULL
                                        AND refleksi != ''
                                        ORDER BY id DESC LIMIT 3");

                                    if ($query_riwayat && mysqli_num_rows($query_riwayat) > 0):
                                        while ($riwayat = mysqli_fetch_assoc($query_riwayat)):
                                    ?>

                                        <div class="p-3 mb-2 bg-light border-0 rounded-3 text-item-riwayat" style="font-size: 13px; background-color: #f9fafb !important;">

                                            <div class="text-muted small mb-1" style="font-size: 11px;">
                                                📅 <?php echo date('d M Y', strtotime($riwayat['tanggal'])); ?>
                                            </div>

                                            <div class="text-dark" style="font-style: italic; line-height: 1.4;">
                                                "<?php echo htmlspecialchars($riwayat['refleksi']); ?>"
                                            </div>

                                        </div>

                                    <?php
                                        endwhile;
                                    else:
                                    ?>

                                        <p id="no-history-text" class="text-muted small m-0" style="font-style: italic; font-size: 12px;">
                                            Belum ada riwayat refleksi.
                                        </p>

                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STATISTIK -->
                    <div class="row g-3 mb-4">

                        <div class="col-sm-3">
                            <div class="stat-box">

                                <div class="stat-icon-wrapper bg-warning-subtle text-warning">
                                    <?php echo $mood_hari_ini_emoji; ?>
                                </div>

                                <div>
                                    <div class="text-muted small" style="font-size:11px;">
                                        Mood Hari Ini
                                    </div>

                                    <div class="fw-bold small">
                                        <?php echo $mood_hari_ini_teks; ?>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="stat-box">

                                <div class="stat-icon-wrapper bg-danger-subtle text-danger">
                                    🔥
                                </div>

                                <div>
                                    <div class="text-muted small" style="font-size:11px;">
                                        Streak
                                    </div>

                                    <div class="fw-bold small">
                                        <?php echo $streak; ?> Hari
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="stat-box">

                                <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                                    📝
                                </div>

                                <div>
                                    <div class="text-muted small" style="font-size:11px;">
                                        Jurnal Terakhir
                                    </div>

                                    <div class="fw-bold small">
                                        <?php echo $jurnal_terakhir; ?>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="stat-box">

                                <div class="stat-icon-wrapper bg-danger-subtle text-danger">
                                    ❤️
                                </div>

                                <div>
                                    <div class="text-muted small" style="font-size:11px;">
                                        Self-Care
                                    </div>

                                    <div class="fw-bold small">
                                        <?php echo $self_care_count; ?> Aktivitas
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- GRAFIK -->
                    <div class="row g-3">

                        <div class="col-md-7">
                            <div class="custom-card">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div class="fw-bold" style="font-size:14px;">
                                        Grafik Mood Mingguan
                                    </div>

                                    <select class="form-select form-select-sm" style="width: auto; font-size:12px;">
                                        <option>Minggu Ini</option>
                                    </select>

                                </div>

                                <canvas id="weeklyChart" height="180"></canvas>

                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="custom-card" style="height: 100%;">

                                <div class="fw-bold mb-3" style="font-size:14px;">
                                    Mood yang Sering Dirasakan
                                </div>

                                <div style="position: relative; height: 180px; width: 100%;">
                                    <canvas id="mostMoodChart"></canvas>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

                <!-- KOLOM KANAN -->
                <div class="col-lg-4 border-start-lg ps-lg-4 mt-4 mt-lg-0">

                    <!-- PROFIL PENGGUNA: TANPA LONCENG -->
                    <div class="user-profile-bar">

                        <div class="d-flex align-items-center gap-2">

                            <div class="text-end">

                                <div class="fw-bold small" style="font-size:13px;">
                                    <?php echo htmlspecialchars($nama); ?>
                                </div>

                                <a
                                    href="edit_profil.php"
                                    class="text-muted p-0 m-0 text-decoration-none"
                                    style="font-size:11px;"
                                >
                                    Lihat Profil
                                </a>

                            </div>

                            <img
                                src="<?= htmlspecialchars($foto_profil, ENT_QUOTES, 'UTF-8') ?>"
                                class="profile-img"
                                alt="Foto Profil"
                                onerror="this.onerror=null;this.src='assets/img/default-user.png';"
                            >

                        </div>

                    </div>

                    <!-- SELF CARE -->
                    <div class="selfcare-card mb-4">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <span class="fw-bold text-dark small">
                                Self-Care Hari Ini
                            </span>

                            <a
                                href="self_care.php"
                                class="text-decoration-none small"
                                style="font-size:12px; color:#7c3aed;"
                            >
                                Lihat semua
                            </a>

                        </div>

                        <div class="d-flex align-items-center gap-3 bg-white p-3 rounded-4 mt-2">

                            <div class="fs-2">
                                🧘‍♀️
                            </div>

                            <div>
                                <div class="fw-bold small">
                                    Tarik napas dalam-dalam
                                </div>

                                <div class="text-muted" style="font-size: 11px;">
                                    Luangkan 5 menit untuk meditasi atau latihan pernapasan.
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- ARTIKEL -->
                    <div class="custom-card mb-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="fw-bold small">
                                Artikel Untukmu
                            </span>

                            <a
                                href="artikel.php"
                                class="text-decoration-none small"
                                style="font-size:12px; color:#7c3aed;"
                            >
                                Lihat semua
                            </a>

                        </div>

                        <a href="#" class="item-list-link mb-2">

                            <img
                                src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&q=80&w=100"
                                class="img-thumb"
                                alt="Thumb"
                            >

                            <div>
                                <div class="fw-semibold" style="font-size:12px; line-height:1.3;">
                                    Cara Mengelola Overthinking dengan 5 Langkah Sederhana
                                </div>
                            </div>

                        </a>

                        <a href="#" class="item-list-link mb-2">

                            <img
                                src="https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&q=80&w=100"
                                class="img-thumb"
                                alt="Thumb"
                            >

                            <div>
                                <div class="fw-semibold" style="font-size:12px; line-height:1.3;">
                                    Pentingnya Journaling untuk Kesehatan Mental
                                </div>
                            </div>

                        </a>

                        <a href="#" class="item-list-link">

                            <img
                                src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&q=80&w=100"
                                class="img-thumb"
                                alt="Thumb"
                            >

                            <div>
                                <div class="fw-semibold" style="font-size:12px; line-height:1.3;">
                                    Mengenal Burnout pada Perempuan
                                </div>
                            </div>

                        </a>

                    </div>

                    <!-- FORUM TERBARU -->
                    <div class="custom-card">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="fw-bold small">
                                Forum Terbaru
                            </span>

                            <a
                                href="forum.php"
                                class="text-decoration-none small"
                                style="font-size:12px; color:#7c3aed;"
                            >
                                Lihat semua
                            </a>

                        </div>

                        <div class="d-flex align-items-start gap-3 mb-3">

                            <div class="forum-icon">
                                <i class="bi bi-chat-dots small"></i>
                            </div>

                            <div>
                                <div class="fw-semibold" style="font-size:12px;">
                                    Mau curhat tapi capek cerita ke orang terdekat
                                </div>
                            </div>

                        </div>

                        <div class="d-flex align-items-start gap-3 mb-3">

                            <div class="forum-icon">
                                <i class="bi bi-chat-dots small"></i>
                            </div>

                            <div>
                                <div class="fw-semibold" style="font-size:12px;">
                                    Cara menghadapi quarter life crisis
                                </div>
                            </div>

                        </div>

                        <div class="d-flex align-items-start gap-3">

                            <div class="forum-icon">
                                <i class="bi bi-chat-dots small"></i>
                            </div>

                            <div>
                                <div class="fw-semibold" style="font-size:12px;">
                                    Aku merasa tidak cukup baik
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // Kontrol Sidebar Responsif Mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarMenu = document.getElementById('sidebarMenu');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar() {
            sidebarMenu.classList.toggle('show');
            sidebarBackdrop.classList.toggle('d-none');
        }

        if (sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);
        if (sidebarClose) sidebarClose.addEventListener('click', toggleSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', toggleSidebar);


        // GRAFIK 1: DATA LINE CHART MINGGUAN
        const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');

        new Chart(ctxWeekly, {

            type: 'line',

            data: {

                labels: <?php echo json_encode($labels_grafik); ?>,

                datasets: [{

                    label: 'Skala Mood',

                    data: <?php echo json_encode($data_skala_grafik); ?>,

                    borderColor: '#8b5cf6',

                    backgroundColor: 'rgba(139, 92, 246, 0.05)',

                    borderWidth: 3,

                    tension: 0.4,

                    fill: true,

                    pointBackgroundColor: '#8b5cf6'

                }]

            }

        });


        // GRAFIK 2: DOUGHNUT CHART
        const ctxMostMood = document.getElementById('mostMoodChart');

        if (ctxMostMood) {

            let labelsPieData = <?php echo json_encode($labels_pie); ?>;

            let dataPieData = <?php echo json_encode($data_pie); ?>;

            if (!labelsPieData || labelsPieData.length === 0) {

                labelsPieData = ['Belum ada riwayat mood'];

                dataPieData = [1];

            }

            new Chart(ctxMostMood.getContext('2d'), {

                type: 'doughnut',

                data: {

                    labels: labelsPieData,

                    datasets: [{

                        data: dataPieData,

                        backgroundColor: [
                            '#7c3aed',
                            '#10b981',
                            '#3b82f6',
                            '#f59e0b',
                            '#ef4444'
                        ],

                        borderWidth: 2,

                        hoverOffset: 4

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            position: 'bottom',

                            labels: {

                                boxWidth: 10,

                                padding: 10,

                                font: {
                                    size: 11
                                }

                            }

                        }

                    }

                }

            });

        }


        // PROSES SIMPAN REFLEKSI OTOMATIS (AJAX)
        document.getElementById('formRefleksi').addEventListener('submit', function(e) {

            e.preventDefault();

            const textarea = document.getElementById('pesan_refleksi');

            const pesan = textarea.value.trim();

            if (!pesan) return;

            const formData = new FormData();

            formData.append('pesan_refleksi', pesan);

            fetch('mood/proses_refleksi.php', {

                method: 'POST',

                body: formData

            })

            .then(response => {

                textarea.value = '';

                const opsiTanggal = {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                };

                const tglFormat = new Date().toLocaleDateString('id-ID', opsiTanggal);

                const divBaru = document.createElement('div');

                divBaru.className = 'p-3 mb-2 bg-light border-0 rounded-3';

                divBaru.style.cssText = 'font-size: 13px; background-color: #f9fafb !important;';

                divBaru.innerHTML = `
                    <div class="text-muted small mb-1" style="font-size: 11px;">📅 ${tglFormat}</div>
                    <div class="text-dark" style="font-style: italic; line-height: 1.4;">"${escapeHtml(pesan)}"</div>
                `;

                const containerRiwayat = document.getElementById('riwayatList');

                const textKosong = document.getElementById('no-history-text');

                if (textKosong) textKosong.remove();

                containerRiwayat.insertBefore(divBaru, containerRiwayat.firstChild);

                const items = containerRiwayat.getElementsByClassName('p-3');

                if (items.length > 3) {
                    containerRiwayat.removeChild(containerRiwayat.lastChild);
                }

                const alertBox = document.getElementById('alertContainer');

                alertBox.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; font-size: 14px;">
                        <strong>Berhasil!</strong> Refleksi diri kamu hari ini telah disimpan di dalam riwayat tersembunyi. 💜
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;

            })

            .catch(error => {
                console.error('Error:', error);
            });

        });


        function escapeHtml(text) {

            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");

        }

    </script>

</body>
</html>