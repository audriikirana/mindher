
<?php
// =====================================================
// MINDHER - JURNAL REFLEKSI PUAN
// =====================================================

session_start();
date_default_timezone_set('Asia/Jakarta');

// =====================================================
// 1. MENGAMBIL ID USER DARI SESSION LOGIN
// =====================================================

$id_user = 0;

if (isset($_SESSION['id']) && (int)$_SESSION['id'] > 0) {
    $id_user = (int)$_SESSION['id'];
} elseif (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0) {
    $id_user = (int)$_SESSION['user_id'];
}

// Jika belum login, arahkan ke halaman login
if ($id_user <= 0) {
    header("Location: ../auth/login.php");
    exit();
}

// =====================================================
// 2. KONEKSI DATABASE
// =====================================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "mindher_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// =====================================================
// 3. PROSES SIMPAN CERITA JURNAL
// =====================================================

$notifikasi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cerita_puan = trim($_POST['cerita_puan'] ?? '');

    if ($cerita_puan !== '') {

        $tanggal = date('Y-m-d');
        $waktu = date('H:i');

        // Generate pesan pendamping
        $kata_bawah = strtolower($cerita_puan);

        if (
            strpos($kata_bawah, 'lelah') !== false ||
            strpos($kata_bawah, 'capek') !== false ||
            strpos($kata_bawah, 'berat') !== false ||
            strpos($kata_bawah, 'sedih') !== false
        ) {

            $pesan_penutup = "Terima kasih sudah bertahan sejauh ini, Puan. Napasmu sudah cukup membuktikan ketangguhanmu. Istirahatlah, kamu tidak harus menyelesaikan semuanya hari ini. 🌸";

        } elseif (
            strpos($kata_bawah, 'senang') !== false ||
            strpos($kata_bawah, 'bahagia') !== false ||
            strpos($kata_bawah, 'bersyukur') !== false ||
            strpos($kata_bawah, 'berhasil') !== false
        ) {

            $pesan_penutup = "Senang sekali mendengar momen bahagiamu! Simpan rasa hangat ini baik-baik ya, kamu sangat layak mendapatkannya. ✨";

        } elseif (
            strpos($kata_bawah, 'takut') !== false ||
            strpos($kata_bawah, 'bingung') !== false ||
            strpos($kata_bawah, 'cemas') !== false ||
            strpos($kata_bawah, 'ragu') !== false
        ) {

            $pesan_penutup = "Perasaan ragu itu wajar, Puan. Pelan-pelan saja ya, kamu tidak perlu memiliki semua jawaban malam ini. Percayai prosesmu. 🌿";

        } else {

            $pesan_penutup = "Terima kasih sudah mau berbagi cerita hari ini. Setiap kata yang kamu tulis adalah bentuk perhatian manis untuk dirimu sendiri. Tetaplah melangkah lembut. 🌷";
        }

        // Pemetaan data jurnal
        $pelajaran = "Refleksi Pribadi";
        $pencapaian = "Pesan Pendamping: " . $pesan_penutup;
        $momen_terbaik = $cerita_puan;
        $hal_disyukuri = "Ditulis jam " . $waktu . " WIB";
        $target_besok = "Bercerita Bebas";
        $pengembangan_diri = "Ruang Aman Puan";

        // Simpan jurnal berdasarkan ID user yang login
        $query = "INSERT INTO jurnal_refleksi
        (
            id_user,
            pelajaran,
            pencapaian,
            momen_terbaik,
            hal_disyukuri,
            target_besok,
            pengembangan_diri,
            tanggal
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $query);

        if (!$stmt) {
            die("Gagal menyiapkan query: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "isssssss",
            $id_user,
            $pelajaran,
            $pencapaian,
            $momen_terbaik,
            $hal_disyukuri,
            $target_besok,
            $pengembangan_diri,
            $tanggal
        );

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            // Redirect agar refresh tidak mengirim ulang POST
            header("Location: jurnal.php?status=sukses");
            exit();

        } else {

            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);

            die("Gagal menyimpan jurnal: " . $error);
        }
    }
}

// =====================================================
// 4. MENGAMBIL ARSIP MILIK USER YANG SEDANG LOGIN
// =====================================================

$jurnal_query = "SELECT *
                 FROM jurnal_refleksi
                 WHERE id_user = ?
                 ORDER BY id DESC";

$stmt_jurnal = mysqli_prepare($koneksi, $jurnal_query);

if (!$stmt_jurnal) {
    die("Gagal mengambil arsip jurnal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt_jurnal, "i", $id_user);
mysqli_stmt_execute($stmt_jurnal);

$jurnal_result = mysqli_stmt_get_result($stmt_jurnal);

$semua_cerita = [];

while ($row = mysqli_fetch_assoc($jurnal_result)) {
    $semua_cerita[] = $row;
}

mysqli_stmt_close($stmt_jurnal);

$total_cerita = count($semua_cerita);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindHer — Jurnal Refleksi Puan</title>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-purple: #a855f7;
            --primary-pink: #ec4899;
            --primary-gradient: linear-gradient(135deg, #f472b6 0%, #a855f7 100%);
            --glass-bg: rgba(255, 255, 255, 0.82);
            --glass-border: rgba(255, 255, 255, 0.9);
            --text-dark: #2e1065;
            --text-muted: #7e698b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #fcf5ff 0%, #fae8ff 50%, #f0f4ff 100%);
            background-attachment: fixed;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
        }

        /* NAVBAR ATAS */
        .top-navbar {
            width: 100%;
            max-width: 1100px;
            padding: 24px 20px 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-logo {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #db2777, #9333ea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 10px 22px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 20px rgba(219, 39, 119, 0.08);
        }

        .user-badge {
            font-size: 13px;
            font-weight: 700;
            color: #db2777;
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* MAIN WRAPPER */
        .main-wrapper {
            width: 100%;
            max-width: 1100px;
            padding: 24px 20px 50px 20px;
            opacity: 0;
            transform: translateY(30px) scale(0.97);
            animation: unfoldReveal 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes unfoldReveal {
            0% {
                opacity: 0;
                transform: translateY(35px) scale(0.96);
                filter: blur(10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        /* BANNER HEADER */
        .header-card {
            margin-bottom: 28px;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            padding: 32px 40px;
            border-radius: 32px;
            box-shadow: 0 15px 35px -10px rgba(168, 85, 247, 0.12);
            border: 1px solid var(--glass-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-card h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            font-family: 'Playfair Display', Georgia, serif;
            letter-spacing: -0.3px;
        }

        .header-card p {
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 500;
            font-size: 14px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 28px;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 32px;
            box-shadow: 0 20px 40px -15px rgba(168, 85, 247, 0.08);
        }

        /* FORM CERITA */
        .story-box {
            width: 100%;
            height: 260px;
            padding: 20px;
            border-radius: 24px;
            border: 1.5px solid #f3e8ff;
            background: rgba(250, 245, 255, 0.7);
            font-family: inherit;
            font-size: 14.5px;
            color: #3b0764;
            line-height: 1.7;
            resize: none;
            outline: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            margin-bottom: 20px;
        }

        .story-box:focus {
            background: #ffffff;
            border-color: #c084fc;
            box-shadow: 0 10px 25px rgba(192, 132, 252, 0.18);
        }

        .btn-submit {
            background: var(--primary-gradient);
            color: white;
            border: none;
            width: 100%;
            padding: 18px;
            border-radius: 22px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.35);
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -5px rgba(236, 72, 153, 0.45);
        }

        /* ARSIP RAHASIA */
        .single-archive-card {
            background: linear-gradient(135deg, #ffffff 0%, #fdf2f8 100%);
            border: 2px dashed #f472b6;
            border-radius: 28px;
            padding: 40px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin-top: 10px;
        }

        .single-archive-card:hover {
            transform: translateY(-6px) scale(1.02);
            border-color: #db2777;
            background: #ffffff;
            box-shadow: 0 20px 40px -10px rgba(219, 39, 119, 0.2);
        }

        .single-archive-icon {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #fdf2f8 0%, #f3e8ff 100%);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #db2777;
            margin-bottom: 18px;
            box-shadow: 0 8px 20px rgba(219, 39, 119, 0.12);
            transition: all 0.3s ease;
        }

        .single-archive-card:hover .single-archive-icon {
            background: var(--primary-gradient);
            color: white;
            transform: rotate(-8deg) scale(1.1);
        }

        /* MODAL */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(46, 16, 101, 0.4);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-container-card {
            background: #ffffff;
            width: 92%;
            max-width: 620px;
            border-radius: 32px;
            padding: 36px;
            box-shadow: 0 30px 60px -15px rgba(88, 28, 135, 0.3);
            position: relative;
            transform: scale(0.85);
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid #f3e8ff;
            max-height: 88vh;
            overflow-y: auto;
        }

        .modal-overlay.active .modal-container-card {
            transform: scale(1);
        }

        .modal-close {
            position: absolute;
            top: 24px;
            right: 24px;
            background: #faf5ff;
            border: none;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #7e22ce;
            transition: all 0.25s;
        }

        .modal-close:hover {
            background: #fce7f3;
            color: #db2777;
            transform: rotate(90deg);
        }

        .select-date-dropdown {
            width: 100%;
            padding: 14px 18px;
            border-radius: 18px;
            border: 1.5px solid #e9d5ff;
            background: #faf5ff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            color: #3b0764;
            outline: none;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-bottom: 20px;
        }

        /* AMPLOP SURAT */
        .envelope-wrapper {
            position: relative;
            width: 100%;
            margin-top: 15px;
            perspective: 1000px;
        }

        .envelope-card {
            width: 100%;
            background: linear-gradient(135deg, #fbcfe8 0%, #f3e8ff 100%);
            border: 2px solid #f472b6;
            border-radius: 24px;
            padding: 28px;
            text-align: center;
            position: relative;
            box-shadow: 0 12px 30px rgba(244, 114, 182, 0.15);
            transition: all 0.4s ease;
        }

        .envelope-flap {
            width: 0;
            height: 0;
            border-left: 140px solid transparent;
            border-right: 140px solid transparent;
            border-top: 80px solid #f472b6;
            margin: 0 auto 15px auto;
            transform-origin: top;
            transition: transform 0.5s ease;
        }

        .envelope-wrapper.open .envelope-flap {
            transform: rotateX(180deg);
        }

        /* SURAT TERBUKA */
        .letter-paper {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #f3e8ff;
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: left;
        }

        .letter-paper.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .story-text-container {
            font-size: 14.5px;
            color: #3b0764;
            line-height: 1.8;
            white-space: pre-line;
            background: #fcf8ff;
            padding: 20px;
            border-radius: 18px;
            border: 1px solid #f3e8ff;
            margin-bottom: 20px;
            font-style: italic;
        }

        .closing-message-box {
            background: linear-gradient(135deg, #fdf2f8 0%, #faf5ff 100%);
            border-left: 4px solid #db2777;
            padding: 18px;
            border-radius: 16px;
        }

        .closing-message-box label {
            font-size: 11px;
            font-weight: 800;
            color: #db2777;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 6px;
        }

        .closing-message-box p {
            font-size: 13.5px;
            color: #581c87;
            font-weight: 600;
            line-height: 1.6;
        }

        .btn-open-letter {
            background: linear-gradient(135deg, #db2777, #9333ea);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(219, 39, 119, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-open-letter:hover {
            transform: scale(1.05);
        }

        @media (max-width: 850px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .header-card {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .top-navbar {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR ATAS -->
    <div class="top-navbar">

        <div class="brand-logo">
            <i data-lucide="sparkles" size="22" style="color: #db2777;"></i>
            MindHer
        </div>

        <div class="user-badge">
            <i data-lucide="book-heart" size="16"></i>
            Jurnal Refleksi
        </div>

    </div>

    <!-- MAIN CONTAINER -->
    <div class="main-wrapper">

        <!-- HEADER BANNER -->
        <div class="header-card">

            <div>
                <h1>Ruang Cerita Puan 🌷</h1>
                <p>Ruang aman dan privatmu. Ceritakan apa saja tanpa rasa takut dinilai oleh siapa pun.</p>
            </div>

            <div style="font-size: 40px;">📜</div>

        </div>

        <div class="dashboard-grid">

            <!-- SISI KIRI: FORM CERITA -->
            <div class="glass-card">

                <form action="" method="POST">

                    <div style="font-size: 15px; font-weight: 800; color: #3b0764; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">

                        <i data-lucide="feather" color="#f472b6" size="20"></i>
                        Apa yang sedang kamu rasakan atau alami hari ini?

                    </div>

                    <textarea
                        name="cerita_puan"
                        class="story-box"
                        placeholder="Tuliskan ceritamu di sini, Puan... Luapkan semuanya tanpa ragu..."
                        required
                    ></textarea>

                    <button type="submit" class="btn-submit">
                        <i data-lucide="lock" size="18"></i>
                        Simpan Cerita Ke Arsip Rahasia
                    </button>

                </form>

            </div>

            <!-- SISI KANAN: ARSIP RAHASIA -->
            <div class="glass-card" style="display: flex; flex-direction: column; justify-content: center;">

                <div style="font-size: 18px; font-weight: 800; color: #2e1065; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; font-family: 'Playfair Display', serif;">

                    <i data-lucide="folder-lock" color="#db2777"></i>
                    Arsip Cerita

                </div>

                <div class="single-archive-card" onclick="openArchiveModal()">

                    <div class="single-archive-icon">
                        <i data-lucide="archive" size="32"></i>
                    </div>

                    <div style="font-size: 16px; font-weight: 800; color: #3b0764; margin-bottom: 6px;">
                        Arsip Rahasia Puan 📖
                    </div>

                    <p style="font-size: 13px; color: var(--text-muted); font-weight: 500; margin-bottom: 16px; line-height: 1.5;">
                        Buka berkas untuk memilih tanggal & membaca kembali kisah yang pernah kamu simpan.
                    </p>

                    <span style="font-size: 12px; font-weight: 800; color: #db2777; background: #fdf2f8; padding: 8px 18px; border-radius: 99px; border: 1px solid #fbcfe8;">
                        <?= $total_cerita ?> Cerita Tersimpan
                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- MODAL MEMBACA CERITA -->
    <div class="modal-overlay" id="modalOverlay">

        <div class="modal-container-card">

            <button class="modal-close" onclick="closeModal()">
                <i data-lucide="x" size="20"></i>
            </button>

            <div style="margin-bottom: 20px;">

                <h2 style="font-size: 20px; font-weight: 800; color: #2e1065; font-family: 'Playfair Display', serif; margin-bottom: 4px;">
                    Berkas Surat Pribadi 💌
                </h2>

                <p style="font-size: 13px; color: var(--text-muted);">
                    Pilih tanggal untuk membuka kembali lipatan surat jiwamu.
                </p>

            </div>

            <?php if ($total_cerita > 0): ?>

                <!-- DROPDOWN TANGGAL -->
                <label for="selectDate" style="font-size: 12px; font-weight: 800; color: #7e22ce; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">

                    <i data-lucide="calendar" size="14"></i>
                    Pilih Tanggal Surat:

                </label>

                <select
                    id="selectDate"
                    class="select-date-dropdown"
                    onchange="onDateChange(this.value)"
                >

                    <?php foreach ($semua_cerita as $index => $item): ?>

                        <?php
                            $tgl_formatted = date('d F Y', strtotime($item['tanggal']));
                            $jam_formatted = $item['hal_disyukuri'] ?? '';
                        ?>

                        <option value="<?= $index ?>">
                            ✉️ <?= htmlspecialchars($tgl_formatted) ?>
                            (<?= htmlspecialchars($jam_formatted) ?>)
                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- AMPLOP SURAT -->
                <div class="envelope-wrapper" id="envelopeWrapper">

                    <!-- COVER AMPLOP -->
                    <div class="envelope-card" id="envelopeCard">

                        <div class="envelope-flap"></div>

                        <i data-lucide="mail-heart" size="48" style="color: #db2777; margin-bottom: 10px;"></i>

                        <div style="font-size: 15px; font-weight: 800; color: #3b0764;" id="envelopeLabelDate">
                            Surat Terkunci
                        </div>

                        <p style="font-size: 12px; color: #7e698b; margin-top: 4px;">
                            Klik tombol di bawah untuk membuka lipatan surat ini.
                        </p>

                        <button class="btn-open-letter" onclick="openLetterAnimation()">
                            <i data-lucide="mail-open" size="16"></i>
                            Buka Surat
                        </button>

                    </div>

                    <!-- ISI SURAT -->
                    <div class="letter-paper" id="letterPaper">

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1.5px dashed #f3e8ff; padding-bottom: 10px;">

                            <span style="font-size: 12px; font-weight: 800; color: #db2777; text-transform: uppercase;" id="letterHeaderDate">
                                Catatan Jurnal
                            </span>

                            <button
                                onclick="resetEnvelope()"
                                style="background:none; border:none; color: var(--text-muted); font-size: 12px; cursor:pointer; font-weight:700;"
                            >
                                Tutup Surat ✕
                            </button>

                        </div>

                        <!-- CERITA -->
                        <div class="story-text-container" id="modalCerita">
                            -
                        </div>

                        <!-- PESAN PENDAMPING -->
                        <div class="closing-message-box">

                            <label>💌 Kata Pendamping Untukmu</label>

                            <p id="modalPesan">-</p>

                        </div>

                    </div>

                </div>

            <?php else: ?>

                <div style="text-align: center; padding: 40px 10px;">

                    <i data-lucide="flower-2" size="48" style="margin-bottom: 12px; color: #f472b6;"></i>

                    <p style="font-size: 14px; color: var(--text-muted); font-weight: 600;">
                        Belum ada cerita yang tersimpan dalam berkas rahasia ini, Puan 🌸
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <script>

        lucide.createIcons();

        const semuaCerita = <?= json_encode(
            $semua_cerita,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;

        function openArchiveModal() {

            document.getElementById('modalOverlay').classList.add('active');

            if (semuaCerita.length > 0) {
                renderStoryData(0);
                resetEnvelope();
            }

        }

        function closeModal() {

            document.getElementById('modalOverlay').classList.remove('active');
            resetEnvelope();

        }

        function onDateChange(index) {

            renderStoryData(index);
            resetEnvelope();

        }

        function renderStoryData(index) {

            const data = semuaCerita[index];

            if (!data) return;

            // TANGGAL SURAT
            document.getElementById('envelopeLabelDate').innerText =
                `Surat Rahasia — ${data.tanggal}`;

            document.getElementById('letterHeaderDate').innerText =
                `✨ ${data.tanggal} (${data.hal_disyukuri || ''})`;

            // ISI CERITA
            document.getElementById('modalCerita').innerText =
                data.momen_terbaik;

            // PESAN PENDAMPING
            const pesanFormatted = (data.pencapaian || '')
                .replace('Pesan Pendamping: ', '');

            document.getElementById('modalPesan').innerText =
                pesanFormatted;

        }

        function openLetterAnimation() {

            const wrapper = document.getElementById('envelopeWrapper');
            const card = document.getElementById('envelopeCard');
            const paper = document.getElementById('letterPaper');

            wrapper.classList.add('open');
            card.style.display = 'none';

            setTimeout(() => {
                paper.classList.add('active');
            }, 150);

        }

        function resetEnvelope() {

            const wrapper = document.getElementById('envelopeWrapper');
            const card = document.getElementById('envelopeCard');
            const paper = document.getElementById('letterPaper');

            wrapper.classList.remove('open');
            paper.classList.remove('active');
            card.style.display = 'block';

        }

        // CONFETTI SETELAH BERHASIL MENYIMPAN
        <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>

            confetti({
                particleCount: 70,
                spread: 60,
                origin: { y: 0.6 },
                colors: ['#f472b6', '#a855f7', '#e879f9']
            });

        <?php endif; ?>

    </script>

</body>
</html>
