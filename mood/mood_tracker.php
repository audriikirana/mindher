<?php
// mood/mood_tracker.php
session_start(); 
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "mindher_db"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

$id_user = isset($_SESSION['id']) ? $_SESSION['id'] : '1';

// PROSES SIMPAN FORM CHECK-IN
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mood_hari_ini'])) {
    $mood_value = mysqli_real_escape_string($koneksi, $_POST['mood_hari_ini']);
    $intensitas = isset($_POST['intensitas']) ? intval($_POST['intensitas']) : 3;
    $penyebab   = isset($_POST['penyebab']) ? mysqli_real_escape_string($koneksi, implode(', ', $_POST['penyebab'])) : '';
    $energi     = isset($_POST['energi']) ? intval($_POST['energi']) : 3;
    $stres      = isset($_POST['stres']) ? intval($_POST['stres']) : 3;
    $tidur      = isset($_POST['tidur']) ? intval($_POST['tidur']) : 3;
    $tanggal    = date('Y-m-d'); 
    $created_at = date('Y-m-d H:i:s');

    $query = "INSERT INTO mood_tracker (id_user, mood, intensitas, penyebab, energi, stres, tidur, tanggal, created_at) 
              VALUES ('$id_user', '$mood_value', '$intensitas', '$penyebab', '$energi', '$stres', '$tidur', '$tanggal', '$created_at')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: mood_tracker.php?save=success");
        exit();
    }
}

// AMBIL DATA KALENDER
$all_moods_query = "SELECT * FROM mood_tracker WHERE id_user = '$id_user' ORDER BY tanggal ASC, id ASC";
$all_moods_result = mysqli_query($koneksi, $all_moods_query);

$calendar_data = [];
if ($all_moods_result) {
    while ($row = mysqli_fetch_assoc($all_moods_result)) {
        $calendar_data[$row['tanggal']] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindHer - Mood Tracker</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

    <style>
        :root {
            --primary-purple: #9333ea;
            --primary-indigo: #6366f1;
            --primary-gradient: linear-gradient(135deg, #a855f7 0%, #6366f1 100%);
            --accent-soft: #f472b6;
            
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(255, 255, 255, 0.95);
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --card-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: linear-gradient(135deg, #f3f0ff 0%, #eef2ff 50%, #fae8ff 100%);
            background-attachment: fixed;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
        }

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
            background: linear-gradient(135deg, #a855f7, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: rgba(255, 255, 255, 0.85);
            padding: 10px 22px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 20px rgba(168, 85, 247, 0.08);
        }

        .user-badge {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-indigo);
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .main-wrapper {
            width: 100%;
            max-width: 1100px;
            padding: 24px 20px 50px 20px;
        }

        .header-card {
            background: var(--primary-gradient);
            backdrop-filter: blur(10px);
            padding: 32px 40px;
            border-radius: 32px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.3);
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            animation: popHeader 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes popHeader {
            0% { opacity: 0; transform: translateY(-30px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .mascot-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.22);
            padding: 12px 22px;
            border-radius: 24px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .mascot-avatar { 
            width: 44px; height: 44px; 
            border-radius: 50%; background: #fff; 
            display: flex; align-items: center; justify-content: center; 
            color: var(--primary-purple);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .speech-bubble { font-size: 13px; font-weight: 700; color: white; max-width: 210px; line-height: 1.4; }

        .grid-layout { 
            display: grid; 
            grid-template-columns: 1.25fr 0.75fr; 
            gap: 28px; 
        }

        .grid-layout > div:first-child {
            animation: slideFromLeft 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .grid-layout > div:last-child {
            animation: slideFromRight 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideFromLeft {
            0% { opacity: 0; transform: translateX(-100px) scale(0.96); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }

        @keyframes slideFromRight {
            0% { opacity: 0; transform: translateX(100px) scale(0.96); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 32px;
            box-shadow: var(--card-shadow);
        }

        .card-header-title {
            font-size: 16px; font-weight: 800; display: flex; align-items: center;
            gap: 12px; margin-bottom: 24px; color: var(--text-dark);
        }

        .title-icon {
            width: 38px; height: 38px; border-radius: 14px; 
            background: linear-gradient(135deg, #f3e8ff 0%, #e0e7ff 100%);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary-purple); box-shadow: 0 4px 12px rgba(147, 51, 234, 0.08);
        }

        .form-group { margin-bottom: 28px; }
        .form-label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 12px; color: #334155; }

        .mood-cards-grid { 
            display: grid; 
            grid-template-columns: repeat(5, 1fr); 
            gap: 12px; 
        }

        .mood-card-item { cursor: pointer; }
        .mood-card-item input { display: none; }

        .mood-card-box {
            background: #ffffff;
            border-radius: 20px;
            padding: 16px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            border: 2px solid #f1f5f9;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 4px 15px rgba(0,0,0,0.015);
        }

        .mood-icon-wrapper {
            width: 42px; height: 42px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.3s ease;
        }

        .mood-card-item[data-mood="Sangat Senang"] .mood-icon-wrapper { background: #fef3c7; color: #d97706; }
        .mood-card-item[data-mood="Baik"] .mood-icon-wrapper { background: #dcfce7; color: #16a34a; }
        .mood-card-item[data-mood="Biasa"] .mood-icon-wrapper { background: #e0f2fe; color: #0284c7; }
        .mood-card-item[data-mood="Buruk"] .mood-icon-wrapper { background: #f3e8ff; color: #9333ea; }
        .mood-card-item[data-mood="Marah"] .mood-icon-wrapper { background: #ffe4e6; color: #e11d48; }

        .mood-card-box .label { font-size: 12px; font-weight: 700; color: #64748b; }

        .mood-card-item:hover .mood-card-box {
            transform: translateY(-5px);
            border-color: #cbd5e1;
        }

        .mood-card-item input:checked + .mood-card-box {
            background: #ffffff;
            transform: translateY(-8px) scale(1.04);
            box-shadow: 0 12px 25px rgba(147, 51, 234, 0.15);
        }

        .mood-card-item[data-mood="Sangat Senang"] input:checked + .mood-card-box { border-color: #f59e0b; }
        .mood-card-item[data-mood="Baik"] input:checked + .mood-card-box { border-color: #22c55e; }
        .mood-card-item[data-mood="Biasa"] input:checked + .mood-card-box { border-color: #0ea5e9; }
        .mood-card-item[data-mood="Buruk"] input:checked + .mood-card-box { border-color: #a855f7; }
        .mood-card-item[data-mood="Marah"] input:checked + .mood-card-box { border-color: #f43f5e; }

        .mood-card-item input:checked + .mood-card-box .label { color: var(--text-dark); font-weight: 800; }

        .mood-response-box {
            background: linear-gradient(135deg, #ffffff 0%, #faf5ff 100%);
            border-radius: 20px;
            padding: 16px 20px;
            margin-bottom: 24px;
            border-left: 4px solid var(--primary-purple);
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            display: none;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .mood-response-box.active {
            display: flex;
            align-items: center;
            gap: 12px;
            opacity: 1;
            transform: translateY(0);
        }

        .intensity-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            background: #ffffff;
            padding: 8px;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 2px 10px rgba(0,0,0,0.01);
        }

        .intensity-item input { display: none; }
        .intensity-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 6px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            gap: 4px;
        }

        .intensity-num { font-size: 14px; font-weight: 800; color: #64748b; }
        .intensity-text { font-size: 10px; font-weight: 700; color: #94a3b8; }

        .intensity-item:hover .intensity-btn { background: #f8fafc; }

        .intensity-item input:checked + .intensity-btn {
            background: var(--primary-gradient);
            box-shadow: 0 6px 18px rgba(147, 51, 234, 0.25);
        }

        .intensity-item input:checked + .intensity-btn .intensity-num,
        .intensity-item input:checked + .intensity-btn .intensity-text {
            color: #ffffff;
        }

        .pills-grid { display: flex; flex-wrap: wrap; gap: 10px; }
        .pill-item input { display: none; }
        .pill-label {
            padding: 10px 18px; 
            background: #ffffff; 
            border-radius: 18px; 
            font-size: 12px;
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02); 
            color: #64748b; 
            border: 2px solid #f1f5f9;
        }

        .pill-item:hover .pill-label {
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        .pill-item input:checked + .pill-label { 
            background: #ffffff; 
            color: var(--primary-purple); 
            border-color: var(--primary-purple);
            box-shadow: 0 8px 20px rgba(147, 51, 234, 0.12);
            transform: translateY(-2px);
        }

        .btn-gradient {
            width: 100%; padding: 16px; border-radius: 22px; border: none;
            background: var(--primary-gradient); color: white; font-size: 14px; font-weight: 800;
            cursor: pointer; box-shadow: 0 10px 25px rgba(147, 51, 234, 0.3); transition: all 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 28px;
        }
        .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(147, 51, 234, 0.4); }

        /* KAPSUL SURAT MASA DEPAN */
        .capsule-card {
            background: linear-gradient(135deg, #ffffff 0%, #faf5ff 100%);
            border-radius: 24px;
            padding: 22px;
            border: 1px solid rgba(168, 85, 247, 0.18);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.05);
            text-align: center;
        }

        .btn-lock-capsule {
            width: 100%;
            padding: 14px;
            border-radius: 18px;
            border: none;
            background: var(--primary-gradient);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            box-shadow: 0 8px 20px rgba(147, 51, 234, 0.2);
            transition: all 0.3s;
        }
        .btn-lock-capsule:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(147, 51, 234, 0.3); }

        .cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; text-align: center; }
        .cal-head-day { font-size: 10px; font-weight: 800; color: var(--text-muted); opacity: 0.6; }
        .cal-cell {
            aspect-ratio: 1; border-radius: 14px; background: rgba(255,255,255,0.7);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: var(--text-dark); position: relative;
        }
        .cal-cell.today { border: 2px solid var(--primary-purple); background: #ffffff; box-shadow: 0 4px 10px rgba(168,85,247,0.15); }
        .cal-cell .emoji-dot { font-size: 12px; margin-top: 2px; }

        @media (max-width: 850px) {
            .grid-layout { grid-template-columns: 1fr; }
            .mood-cards-grid { grid-template-columns: repeat(3, 1fr); }
            .header-card { flex-direction: column; text-align: center; gap: 20px; }
            .top-navbar { flex-direction: column; gap: 12px; }
        }
    </style>
</head>
<body>

    <div class="top-navbar">
        <div class="brand-logo">
            <i data-lucide="sparkles" size="22" style="color: #a855f7;"></i> MindHer
        </div>
        <div class="user-badge">
            <i data-lucide="smile" size="16"></i> Mood Tracker
        </div>
    </div>

    <div class="main-wrapper">
        
        <div class="header-card">
            <div>
                <h1 style="font-size: 26px; font-weight: 800;">Mood Tracker ✨</h1>
                <p style="font-size: 13px; opacity: 0.95; margin-top: 4px;">Bagaimana perasaan dan energi harimu?</p>
            </div>
            <div class="mascot-wrapper" id="mascotCard">
                <div class="mascot-avatar" id="mascotIcon">
                    <i data-lucide="smile" size="24"></i>
                </div>
                <div class="speech-bubble" id="mascotBubble">Pilih suasana hatimu hari ini ya, cantiknya MindHer... ✨</div>
            </div>
        </div>

        <div class="grid-layout">
            
            <!-- FORM CHECK-IN (SEBELAH KIRI) -->
            <div class="glass-card">
                <div class="card-header-title">
                    <div class="title-icon"><i data-lucide="heart-handshake" size="20"></i></div>
                    <span>Check-in Hari Ini</span>
                </div>

                <form action="" method="POST" id="moodForm">
                    
                    <div class="form-group">
                        <label class="form-label">Suasana Hati Utama</label>
                        <div class="mood-cards-grid">
                            
                            <label class="mood-card-item" data-mood="Sangat Senang">
                                <input type="radio" name="mood_hari_ini" value="Sangat Senang" required onclick="onSelectMood('Sangat Senang', 'sun', 'Wah, energi positifmu melimpah hari ini! 🌟', 'Rayakan kebahagiaanmu dan bagikan ke sekitarmu!')">
                                <div class="mood-card-box">
                                    <div class="mood-icon-wrapper"><i data-lucide="sun" size="20"></i></div>
                                    <span class="label">Senang</span>
                                </div>
                            </label>

                            <label class="mood-card-item" data-mood="Baik">
                                <input type="radio" name="mood_hari_ini" value="Baik" onclick="onSelectMood('Baik', 'smile', 'Hari yang manis dan tenang! 🌸', 'Nikmati momen damai dan penuh syukur ini.')">
                                <div class="mood-card-box">
                                    <div class="mood-icon-wrapper"><i data-lucide="smile" size="20"></i></div>
                                    <span class="label">Baik</span>
                                </div>
                            </label>

                            <label class="mood-card-item" data-mood="Biasa">
                                <input type="radio" name="mood_hari_ini" value="Biasa" onclick="onSelectMood('Biasa', 'coffee', 'Ketenangan adalah hal yang berharga 🍃', 'Hari yang teratur memberi ruang untuk bernapas.')">
                                <div class="mood-card-box">
                                    <div class="mood-icon-wrapper"><i data-lucide="coffee" size="20"></i></div>
                                    <span class="label">Biasa</span>
                                </div>
                            </label>

                            <label class="mood-card-item" data-mood="Buruk">
                                <input type="radio" name="mood_hari_ini" value="Buruk" onclick="onSelectMood('Buruk', 'cloud-rain', 'Peluk hangat untukmu hari ini... 💜', 'Nggak apa-apa kalau merasa lelah, istirahat ya.')">
                                <div class="mood-card-box">
                                    <div class="mood-icon-wrapper"><i data-lucide="cloud-rain" size="20"></i></div>
                                    <span class="label">Sedih</span>
                                </div>
                            </label>

                            <label class="mood-card-item" data-mood="Marah">
                                <input type="radio" name="mood_hari_ini" value="Marah" onclick="onSelectMood('Marah', 'flame', 'Tarik napas dalam-dalam, hembuskan~ 🧘‍♀️', 'Emosimu valid. Luapkan secara aman ya.')">
                                <div class="mood-card-box">
                                    <div class="mood-icon-wrapper"><i data-lucide="flame" size="20"></i></div>
                                    <span class="label">Marah</span>
                                </div>
                            </label>

                        </div>
                    </div>

                    <div class="mood-response-box" id="moodResponseBox">
                        <i data-lucide="sparkles" size="18" style="color: var(--primary-purple); flex-shrink: 0;"></i>
                        <span id="moodResponseText" style="font-size: 13px; font-weight: 700; color: var(--text-dark);"></span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Seberapa Kuat Perasaan Ini?</label>
                        <div class="intensity-grid">
                            <label class="intensity-item">
                                <input type="radio" name="intensitas" value="1">
                                <div class="intensity-btn">
                                    <span class="intensity-num">1</span>
                                    <span class="intensity-text">Tipis</span>
                                </div>
                            </label>
                            <label class="intensity-item">
                                <input type="radio" name="intensitas" value="2">
                                <div class="intensity-btn">
                                    <span class="intensity-num">2</span>
                                    <span class="intensity-text">Ringan</span>
                                </div>
                            </label>
                            <label class="intensity-item">
                                <input type="radio" name="intensitas" value="3" checked>
                                <div class="intensity-btn">
                                    <span class="intensity-num">3</span>
                                    <span class="intensity-text">Sedang</span>
                                </div>
                            </label>
                            <label class="intensity-item">
                                <input type="radio" name="intensitas" value="4">
                                <div class="intensity-btn">
                                    <span class="intensity-num">4</span>
                                    <span class="intensity-text">Kuat</span>
                                </div>
                            </label>
                            <label class="intensity-item">
                                <input type="radio" name="intensitas" value="5">
                                <div class="intensity-btn">
                                    <span class="intensity-num">5</span>
                                    <span class="intensity-text">Dalam</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Faktor Pemicu Utama</label>
                        <div class="pills-grid">
                            <label class="pill-item">
                                <input type="checkbox" name="penyebab[]" value="Tugas/Kerja">
                                <span class="pill-label"><i data-lucide="briefcase" size="14"></i> Tugas & Pekerjaan</span>
                            </label>
                            <label class="pill-item">
                                <input type="checkbox" name="penyebab[]" value="Keluarga">
                                <span class="pill-label"><i data-lucide="home" size="14"></i> Keluarga</span>
                            </label>
                            <label class="pill-item">
                                <input type="checkbox" name="penyebab[]" value="Asmara">
                                <span class="pill-label"><i data-lucide="heart" size="14"></i> Hubungan & Asmara</span>
                            </label>
                            <label class="pill-item">
                                <input type="checkbox" name="penyebab[]" value="Kesehatan">
                                <span class="pill-label"><i data-lucide="activity" size="14"></i> Fisik & Kesehatan</span>
                            </label>
                            <label class="pill-item">
                                <input type="checkbox" name="penyebab[]" value="Teman">
                                <span class="pill-label"><i data-lucide="users" size="14"></i> Pertemanan</span>
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="energi" value="3">
                    <input type="hidden" name="stres" value="3">
                    <input type="hidden" name="tidur" value="3">

                    <button type="submit" class="btn-gradient" onclick="triggerConfetti(event)">
                        <span>Simpan Catatan Harimu</span>
                        <i data-lucide="send" size="16"></i>
                    </button>
                </form>
            </div>

            <!-- RIGHT COLUMN (SEBELAH KANAN) -->
            <div style="display: flex; flex-direction: column; gap: 28px;">
                
                <!-- KAPSUL WAKTU HARIAN (NOTE TO TOMORROW SELF) -->
                <div class="glass-card">
                    <div class="card-header-title" style="margin-bottom: 16px;">
                        <div class="title-icon"><i data-lucide="mail" size="18"></i></div>
                        <span>Kapsul Waktu Harimu ✉️</span>
                    </div>

                    <div class="capsule-card">
                        
                        <!-- STATE 1: SEBELUM DIKUNCI -->
                        <div id="capsuleWriteState">
                            <div style="width: 50px; height: 50px; background: #f3e8ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; color: var(--primary-purple);">
                                <i data-lucide="package" size="24"></i>
                            </div>
                            <h4 style="font-size: 14px; font-weight: 800; color: var(--text-dark);">Titip Kapsul untuk Besok</h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 6px; line-height: 1.5;">
                                Kunci kapsul hari ini. Buka kembali web ini esok hari untuk menerima pesan refleksi spesial dari MindHer! 🌸
                            </p>
                            <button class="btn-lock-capsule" onclick="lockCapsuleToday()">
                                <i data-lucide="lock" size="16"></i>
                                <span>Kunci Kapsul Hari Ini</span>
                            </button>
                        </div>

                        <!-- STATE 2: TERKUNCI (HARI INI) -->
                        <div id="capsuleLockedState" style="display: none;">
                            <div style="width: 50px; height: 50px; background: #e0e7ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; color: var(--primary-indigo);">
                                <i data-lucide="lock" size="24"></i>
                            </div>
                            <h4 style="font-size: 14px; font-weight: 800; color: var(--text-dark);">Kapsul Terkunci Rapat ✨</h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px; line-height: 1.6; font-style: italic;">
                                "Pesanmu disimpan oleh semesta. Istirahatlah dengan tenang malam ini, dirimu esok siap menyambut pesan rahasianya..."
                            </p>
                        </div>

                        <!-- STATE 3: BISA DIBUKA (BESOK HARI) -->
                        <div id="capsuleReadyState" style="display: none;">
                            <div style="width: 50px; height: 50px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; color: #16a34a;">
                                <i data-lucide="mail-open" size="24"></i>
                            </div>
                            <h4 style="font-size: 14px; font-weight: 800; color: var(--text-dark);">Kapsul Harimu Terbuka! 💌</h4>
                            
                            <!-- TEMPAT KATA-KATA DEEP DARIKU/SISTEM WEB -->
                            <div id="capsuleQuoteText" style="background: #ffffff; padding: 16px; border-radius: 18px; border: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #334155; margin: 14px 0; font-style: italic; line-height: 1.6; text-align: left;">
                            </div>

                            <p style="font-size: 11px; color: var(--primary-purple); font-weight: 700;">Peluk hangat untuk harimu yang baru! 🌸</p>
                            <button onclick="resetCapsule()" style="background: none; border: none; color: var(--text-muted); font-size: 11px; text-decoration: underline; cursor: pointer; margin-top: 12px;">Kunci kapsul baru untuk esok</button>
                        </div>

                    </div>
                </div>

                <!-- KALENDER -->
                <div class="glass-card">
                    <div class="cal-header">
                        <span style="font-weight: 800; font-size: 14px;" id="calMonthTitle">-</span>
                        <div style="display: flex; gap: 6px;">
                            <button onclick="navCal(-1)" style="border:none; background:#fff; border-radius:10px; width:28px; height:28px; cursor:pointer;"><i data-lucide="chevron-left" size="14"></i></button>
                            <button onclick="navCal(1)" style="border:none; background:#fff; border-radius:10px; width:28px; height:28px; cursor:pointer;"><i data-lucide="chevron-right" size="14"></i></button>
                        </div>
                    </div>
                    <div class="cal-grid" id="calendarGrid"></div>
                </div>

            </div>

        </div>

    </div>

    <script>
        lucide.createIcons();

        const moodDB = <?= json_encode($calendar_data) ?>;
        let currDate = new Date();

        // DAFTAR PESAN DEEP DARI SISTEM MINDHER UNTUK PENGGUNA BUKA BESOK
        const mindherDeepQuotes = [
            "Hari ini, izinkan dirimu melangkah lebih pelan. Kamu tidak sedang berpacu dengan siapa pun, cukup jadilah versi yang paling nyaman bagi dirimu sendiri. 🌿",
            "Nggak semua hal harus kamu selesaikan hari ini. Luapkan cemasmu, ambil napas panjang, dan percayalah hal-hal baik sedang berproses menuju padamu. 🌸",
            "Ingat ya, kamu berhak mendapatkan rasa tenang yang sama bahagianya dengan orang lain. Terima kasih sudah bertahan sampai sejauh ini, kamu hebat! 💜",
            "Jangan terlalu keras pada dirimu sendiri saat merasa belum sempurna. Setiap usaha kecilmu tetap bernilai dan patut diapresiasi. ✨",
            "Jika kemarin terasa berat, ingatlah bahwa hari ini adalah lembaran baru yang bersih. Peluk hangat untuk harimu hari ini! 🌼"
        ];

        function onSelectMood(moodKey, iconName, mascotText, subNote) {
            const mascotIcon = document.getElementById('mascotIcon');
            const mascotCard = document.getElementById('mascotCard');
            const responseBox = document.getElementById('moodResponseBox');
            const responseText = document.getElementById('moodResponseText');

            mascotIcon.innerHTML = `<i data-lucide="${iconName}" size="24"></i>`;
            lucide.createIcons();

            mascotCard.style.transform = 'scale(1.03)';
            setTimeout(() => mascotCard.style.transform = 'scale(1)', 250);

            document.getElementById('mascotBubble').innerText = mascotText;

            responseBox.classList.remove('active');
            setTimeout(() => {
                responseText.innerText = subNote;
                responseBox.classList.add('active');
            }, 100);
        }

        // LOGIKA KAPSUL SURAT MASA DEPAN
        function checkCapsuleStatus() {
            const savedCapsule = JSON.parse(localStorage.getItem('mindher_locked_capsule'));
            const todayStr = new Date().toISOString().split('T')[0];

            if (!savedCapsule) {
                document.getElementById('capsuleWriteState').style.display = 'block';
                document.getElementById('capsuleLockedState').style.display = 'none';
                document.getElementById('capsuleReadyState').style.display = 'none';
            } else if (savedCapsule.date === todayStr) {
                document.getElementById('capsuleWriteState').style.display = 'none';
                document.getElementById('capsuleLockedState').style.display = 'block';
                document.getElementById('capsuleReadyState').style.display = 'none';
            } else {
                // Hari berganti / Besoknya
                document.getElementById('capsuleWriteState').style.display = 'none';
                document.getElementById('capsuleLockedState').style.display = 'none';
                document.getElementById('capsuleReadyState').style.display = 'block';
                document.getElementById('capsuleQuoteText').innerText = `"${savedCapsule.quote}"`;
            }
        }

        function lockCapsuleToday() {
            const todayStr = new Date().toISOString().split('T')[0];
            // Web memilihkan 1 kata-kata deep acak untuk dibuka besok
            const randomQuote = mindherDeepQuotes[Math.floor(Math.random() * mindherDeepQuotes.length)];

            const capsuleData = {
                date: todayStr,
                quote: randomQuote
            };

            localStorage.setItem('mindher_locked_capsule', JSON.stringify(capsuleData));

            confetti({ particleCount: 40, spread: 50, origin: { y: 0.7 } });
            checkCapsuleStatus();
        }

        function resetCapsule() {
            localStorage.removeItem('mindher_locked_capsule');
            checkCapsuleStatus();
        }

        function triggerConfetti(e) {
            confetti({
                particleCount: 50,
                spread: 60,
                origin: { y: 0.8 }
            });
        }

        function renderCalendar() {
            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';
            
            const year = currDate.getFullYear();
            const month = currDate.getMonth();
            
            const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            document.getElementById('calMonthTitle').innerText = `${months[month]} ${year}`;

            const days = ["M", "S", "S", "R", "K", "J", "S"];
            days.forEach(d => grid.innerHTML += `<div class="cal-head-day">${d}</div>`);

            const firstIndex = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();
            const todayStr = new Date().toISOString().split('T')[0];

            for (let i = 0; i < firstIndex; i++) {
                grid.innerHTML += `<div></div>`;
            }

            for (let d = 1; d <= totalDays; d++) {
                const dateKey = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                let emoji = '';
                let isToday = (dateKey === todayStr) ? 'today' : '';

                if (moodDB[dateKey]) {
                    const m = moodDB[dateKey].mood.toLowerCase();
                    if (m.includes('sangat senang')) emoji = '☀️';
                    else if (m.includes('baik')) emoji = '😊';
                    else if (m.includes('biasa')) emoji = '☕';
                    else if (m.includes('buruk')) emoji = '🌧️';
                    else if (m.includes('marah')) emoji = '🔥';
                }

                grid.innerHTML += `
                    <div class="cal-cell ${isToday}">
                        <span>${d}</span>
                        ${emoji ? `<span class="emoji-dot">${emoji}</span>` : ''}
                    </div>
                `;
            }
        }

        function navCal(dir) {
            currDate.setMonth(currDate.getMonth() + dir);
            renderCalendar();
        }

        renderCalendar();
        checkCapsuleStatus();
    </script>
</body>
</html>