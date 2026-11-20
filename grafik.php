<?php
session_start();

// PROTEKSI HALAMAN
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

include 'koneksi.php'; 
$id_user = $_SESSION['id'];

// Ambil data user
$query_user = mysqli_query($koneksi, "SELECT foto, nama FROM users WHERE id = '$id_user'");
$data_user  = mysqli_fetch_assoc($query_user);
$nama       = $data_user['nama'] ?? 'Puan';
$foto_profil = (!empty($data_user['foto']) && file_exists('uploads/' . $data_user['foto'])) 
               ? 'uploads/' . $data_user['foto'] 
               : "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=100";

// 1. PEMETAAN SKALA MOOD
$mood_skala_map = [
    'sangat baik'  => 5,
    'baik'         => 4,
    'biasa saja'   => 3,
    'netral'       => 3,
    'biasa'        => 3,
    'buruk'        => 2,
    'sedih'        => 2,
    'cemas'        => 2,
    'marah'        => 3,
    'sangat lelah' => 1,
    'lelah'        => 1
];

// 2. AMBIL DATA 7 HARI TERAKHIR
$query_weekly = mysqli_query($koneksi, "SELECT tanggal, mood FROM mood_tracker 
                                        WHERE id_user = '$id_user' AND mood IS NOT NULL AND mood != '' 
                                        ORDER BY tanggal DESC, id DESC");

$temp_weekly_data = [];
while ($row = mysqli_fetch_assoc($query_weekly)) {
    if (!isset($temp_weekly_data[$row['tanggal']])) {
        $mood_input = strtolower(trim($row['mood']));
        $skala = isset($mood_skala_map[$mood_input]) ? $mood_skala_map[$mood_input] : 3;
        $temp_weekly_data[$row['tanggal']] = [
            'skala' => $skala,
            'nama_mood' => $row['mood']
        ];
    }
    if (count($temp_weekly_data) >= 7) break; 
}

$temp_weekly_data = array_reverse($temp_weekly_data);

$labels_mingguan = [];
$data_mood_mingguan = [];
$data_stres_mingguan = [];
$data_energi_mingguan = [];

foreach ($temp_weekly_data as $tgl => $info) {
    $labels_mingguan[] = date('D', strtotime($tgl)); 
    $data_mood_mingguan[] = $info['skala'];

    if ($info['skala'] == 1) { 
        $data_stres_mingguan[] = 90; 
        $data_energi_mingguan[] = 25; 
    } elseif ($info['skala'] == 2) { 
        $data_stres_mingguan[] = 75; 
        $data_energi_mingguan[] = 45; 
    } elseif ($info['skala'] == 3) { 
        $data_stres_mingguan[] = 50; 
        $data_energi_mingguan[] = 60; 
    } elseif ($info['skala'] == 4) { 
        $data_stres_mingguan[] = 30; 
        $data_energi_mingguan[] = 80; 
    } else { 
        $data_stres_mingguan[] = 15; 
        $data_energi_mingguan[] = 95; 
    }
}

if (empty($labels_mingguan)) {
    $labels_mingguan = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $data_mood_mingguan = [3, 3, 3, 3, 3, 3, 3];
    $data_stres_mingguan = [40, 40, 40, 40, 40, 40, 40];
    $data_energi_mingguan = [60, 60, 60, 60, 60, 60, 60];
}

// Hitung Rata-rata Mood
$avg_mood_num = count($data_mood_mingguan) > 0 ? round(array_sum($data_mood_mingguan) / count($data_mood_mingguan), 1) : 3;

// 3. PERSENTASE EMOSI DOMINAN
$query_dominan = mysqli_query($koneksi, "SELECT mood, COUNT(*) as jumlah FROM mood_tracker 
                                         WHERE id_user = '$id_user' AND mood IS NOT NULL AND mood != '' 
                                         GROUP BY mood ORDER BY jumlah DESC LIMIT 5");
$labels_dominan = [];
$data_dominan = [];
$total_catatan = 0;
while ($row_dom = mysqli_fetch_assoc($query_dominan)) {
    $labels_dominan[] = ucfirst($row_dom['mood']);
    $data_dominan[] = (int)$row_dom['jumlah'];
    $total_catatan += (int)$row_dom['jumlah'];
}

if (empty($labels_dominan)) {
    $labels_dominan = ['Belum Ada Data'];
    $data_dominan = [1];
}

// 4. RINGKASAN EMOSI BULANAN
$positif_minggu = [0, 0, 0, 0];
$negatif_minggu = [0, 0, 0, 0];

$query_bulanan = mysqli_query($koneksi, "SELECT tanggal, mood FROM mood_tracker 
                                         WHERE id_user = '$id_user' AND mood IS NOT NULL AND mood != '' 
                                         ORDER BY tanggal DESC");

while ($row_bulanan = mysqli_fetch_assoc($query_bulanan)) {
    $tgl_jurnal = new DateTime($row_bulanan['tanggal']);
    $hari_ini = new DateTime();
    $interval = $hari_ini->diff($tgl_jurnal)->days;

    $index_minggu = floor($interval / 7);
    if ($index_minggu >= 0 && $index_minggu < 4) {
        $mood_input = strtolower(trim($row_bulanan['mood']));
        $skala = isset($mood_skala_map[$mood_input]) ? $mood_skala_map[$mood_input] : 3;
        
        if ($skala >= 4) {
            $positif_minggu[$index_minggu]++;
        } else {
            $negatif_minggu[$index_minggu]++;
        }
    }
}
$positif_minggu = array_reverse($positif_minggu);
$negatif_minggu = array_reverse($negatif_minggu);

// 5. INSIGHT TEXT
$mood_terbanyak = (!empty($labels_dominan) && $labels_dominan[0] !== 'Belum Ada Data') ? $labels_dominan[0] : 'Stabil';
$insight_title = "Tren Emosimu Cenderung [$mood_terbanyak] 💜";
$insight_desc = "Halo " . htmlspecialchars($nama) . ", emosi '$mood_terbanyak' paling sering terekam dalam jurnal mingguanmu. Pertahankan kesadaran emosional ini untuk menjaga kestabilan harimu!";

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Analisis Emosi - Ruang Puan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #9333ea;
            --primary-gradient: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
            --bg-canvas: #f8fafc;
        }

        body { 
            background: var(--bg-canvas); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #334155; 
            overflow-x: hidden;
        }

        .main-wrapper { 
            margin-left: 0; 
            padding: 40px 24px; 
            max-width: 1280px;
            margin: 0 auto;
        }

        /* CARD STYLES & ELEVATION */
        .kpi-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 22px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -10px rgba(147, 51, 234, 0.12);
        }
        .kpi-icon {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .custom-card { 
            background: #ffffff; 
            border-radius: 24px; 
            padding: 26px; 
            border: 1px solid #f1f5f9; 
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.03); 
            margin-bottom: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .custom-card:hover {
            box-shadow: 0 20px 40px -10px rgba(124, 58, 237, 0.08);
            transform: translateY(-3px);
        }

        .premium-card { 
            background: var(--primary-gradient); 
            color: #ffffff;
            border-radius: 24px; 
            padding: 32px; 
            margin-bottom: 28px; 
            position: relative; 
            overflow: hidden; 
            box-shadow: 0 18px 36px -10px rgba(124, 58, 237, 0.35);
        }
        .premium-card::after {
            content: '';
            position: absolute;
            right: -30px;
            bottom: -50px;
            width: 220px;
            height: 220px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            pointer-events: none;
            backdrop-filter: blur(10px);
        }
        .badge-premium { 
            background: rgba(255, 255, 255, 0.2); 
            backdrop-filter: blur(8px);
            color: #ffffff; 
            font-size: 11px; 
            font-weight: 700; 
            padding: 6px 14px; 
            border-radius: 20px; 
            letter-spacing: 0.5px;
        }

        
        .chart-container { 
            position: relative; 
            height: 240px; 
            width: 100%; 
        }

        /* ANIMASI SCROLL REVEAL */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            will-change: opacity, transform;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 576px) {
            .main-wrapper { padding: 20px 16px; }
            .premium-card { padding: 24px; }
        }
    </style>
</head>
<body>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <div class="container-fluid p-0">
            
            
<!-- HEADER BAR -->
<div class="mb-4 reveal">
    <div>
        <h3 class="fw-bold m-0 text-dark"
            style="letter-spacing: -0.5px;">
            Rapor Kesehatan Emosional 📊
        </h3>

        <p class="text-muted small m-0">
            Visualisasi analitik emosi & kesehatan mental harianmu.
        </p>
    </div>
</div>


            <!-- RINGKASAN METRIK -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3 reveal">
                    <div class="kpi-card d-flex align-items-center gap-3">
                        <div class="kpi-icon" style="background:#f3e8ff; color:#9333ea;">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                        <div>
                            <div class="text-muted small" style="font-size: 11px;">Rata-rata Mood</div>
                            <div class="fw-bold fs-5"><?php echo $avg_mood_num; ?> / 5.0</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3 reveal">
                    <div class="kpi-card d-flex align-items-center gap-3">
                        <div class="kpi-icon text-success" style="background:#dcfce7;">
                            <i class="bi bi-heart"></i>
                        </div>
                        <div>
                            <div class="text-muted small" style="font-size: 11px;">Mood Utama</div>
                            <div class="fw-bold fs-5"><?php echo $mood_terbanyak; ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3 reveal">
                    <div class="kpi-card d-flex align-items-center gap-3">
                        <div class="kpi-icon text-warning" style="background:#fef3c7;">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <div>
                            <div class="text-muted small" style="font-size: 11px;">Total Jurnal</div>
                            <div class="fw-bold fs-5"><?php echo $total_catatan; ?> Entry</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3 reveal">
                    <div class="kpi-card d-flex align-items-center gap-3">
                        <div class="kpi-icon text-info" style="background:#e0f2fe;">
                            <i class="bi bi-activity"></i>
                        </div>
                        <div>
                            <div class="text-muted small" style="font-size: 11px;">Kondisi Tren</div>
                            <div class="fw-bold fs-5">Stabil</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PREMIUM INSIGHT -->
            <div class="premium-card reveal">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge-premium"><i class="bi bi-stars"></i> PREMIUM AI INSIGHT</span>
                </div>
                <h5 class="fw-bold mb-2"><?php echo $insight_title; ?></h5>
                <p class="mb-0 small" style="opacity: 0.95; max-width: 80%; line-height: 1.6;"><?php echo $insight_desc; ?></p>
            </div>

            <!-- GRAFIK GRID -->
            <div class="row g-4">
                
                <!-- GRAFIK MOOD MINGGUAN -->
                <div class="col-lg-7 reveal">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i> Grafik Mood Mingguan</h6>
                            <span class="badge bg-light text-secondary rounded-pill">7 Hari Terakhir</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="weeklyMoodChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- PERSENTASE EMOSI DOMINAN -->
                <div class="col-lg-5 reveal">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0"><i class="bi bi-pie-chart-fill text-success me-2"></i> Emosi Dominan</h6>
                            <span class="badge bg-light text-secondary rounded-pill">Proporsi</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="dominantEmotionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- GRAFIK TINGKAT STRES -->
                <div class="col-md-6 reveal">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0"><i class="bi bi-lightning-charge-fill text-danger me-2"></i> Tingkat Stres Mingguan</h6>
                            <span class="badge bg-light text-secondary rounded-pill">% Estimasi</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="stressLevelChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- GRAFIK ENERGI HARIAN -->
                <div class="col-md-6 reveal">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0"><i class="bi bi-battery-charging text-warning me-2"></i> Tingkat Energi Harian</h6>
                            <span class="badge bg-light text-secondary rounded-pill">% Estimasi</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="energyLevelChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- INTENSITAS CATATAN EMOSI -->
                <div class="col-lg-5 reveal">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0"><i class="bi bi-bar-chart-steps text-info me-2"></i> Frekuensi Catatan Mood</h6>
                        </div>
                        <div class="chart-container">
                            <canvas id="triggerFactorChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- RINGKASAN EMOSI BULANAN -->
                <div class="col-lg-7 reveal">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0"><i class="bi bi-calendar-week-fill text-secondary me-2"></i> Ringkasan Emosi Bulanan</h6>
                            <span class="badge bg-light text-secondary rounded-pill">4 Minggu terakhir</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="monthlySummaryChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SCRIPT ANIMASI SCROLL & CHART.JS -->
    <script>
        // Intersection Observer untuk animasi bertahap saat scroll
        document.addEventListener("DOMContentLoaded", function () {
            const reveals = document.querySelectorAll(".reveal");

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add("active");
                        }, index * 80); // Staggered delay
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15
            });

            reveals.forEach((el) => observer.observe(el));
        });

        // Config global Chart.js
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#94a3b8';

        // 1. Grafik Mood Mingguan
        const ctxMood = document.getElementById('weeklyMoodChart').getContext('2d');
        const gradientMood = ctxMood.createLinearGradient(0, 0, 0, 200);
        gradientMood.addColorStop(0, 'rgba(124, 58, 237, 0.35)');
        gradientMood.addColorStop(1, 'rgba(124, 58, 237, 0.0)');

        new Chart(ctxMood, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels_mingguan); ?>,
                datasets: [{
                    label: 'Skala Mood',
                    data: <?php echo json_encode($data_mood_mingguan); ?>, 
                    borderColor: '#7c3aed',
                    borderWidth: 3,
                    backgroundColor: gradientMood,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#7c3aed',
                    pointBorderWidth: 3,
                    pointRadius: 6
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                scales: { 
                    y: { 
                        min: 1, max: 5, 
                        grid: { borderDash: [5, 5], color: '#f1f5f9' },
                        ticks: { 
                            stepSize: 1, 
                            callback: function(v){ 
                                return {1:'😭 Buruk', 2:'🙁 Kurang', 3:'😐 Biasa', 4:'🙂 Baik', 5:'🤩 Sangat Baik'}[v]; 
                            } 
                        } 
                    },
                    x: { grid: { display: false } }
                } 
            }
        });

        // 2. Emosi Dominan
        new Chart(document.getElementById('dominantEmotionChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($labels_dominan); ?>,
                datasets: [{
                    data: <?php echo json_encode($data_dominan); ?>,
                    backgroundColor: ['#a855f7', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 4,
                    borderColor: '#ffffff'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { position: 'right', labels: { usePointStyle: true, pointStyle: 'circle', padding: 15 } } },
                cutout: '70%'
            }
        });

        // 3. Stres Mingguan
        new Chart(document.getElementById('stressLevelChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels_mingguan); ?>,
                datasets: [{
                    label: 'Stres (%)',
                    data: <?php echo json_encode($data_stres_mingguan); ?>,
                    backgroundColor: '#f87171',
                    borderRadius: 10,
                    barThickness: 16
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                scales: { 
                    y: { min: 0, max: 100, grid: { borderDash: [5, 5], color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                } 
            }
        });

        // 4. Energi Harian
        const ctxEnergy = document.getElementById('energyLevelChart').getContext('2d');
        const gradientEnergy = ctxEnergy.createLinearGradient(0, 0, 0, 200);
        gradientEnergy.addColorStop(0, 'rgba(245, 158, 11, 0.3)');
        gradientEnergy.addColorStop(1, 'rgba(245, 158, 11, 0.0)');

        new Chart(ctxEnergy, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels_mingguan); ?>,
                datasets: [{
                    label: 'Energi (%)',
                    data: <?php echo json_encode($data_energi_mingguan); ?>,
                    borderColor: '#f59e0b',
                    backgroundColor: gradientEnergy,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#f59e0b'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                scales: { 
                    y: { min: 0, max: 100, grid: { borderDash: [5, 5], color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                } 
            }
        });

        // 5. Frekuensi Mood
        new Chart(document.getElementById('triggerFactorChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels_dominan); ?>,
                datasets: [{
                    label: 'Jumlah Catatan',
                    data: <?php echo json_encode($data_dominan); ?>,
                    backgroundColor: '#38bdf8',
                    borderRadius: 8,
                    barThickness: 14
                }]
            },
            options: { 
                indexAxis: 'y', 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    x: { grid: { borderDash: [5, 5], color: '#f1f5f9' } },
                    y: { grid: { display: false } }
                }
            }
        });

        // 6. Ringkasan Bulanan
        new Chart(document.getElementById('monthlySummaryChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Minggu 4 Lalu', 'Minggu 3 Lalu', 'Minggu 2 Lalu', 'Minggu Ini'],
                datasets: [
                    { label: 'Positif', data: <?php echo json_encode($positif_minggu); ?>, backgroundColor: '#34d399', borderRadius: 6, barThickness: 20 },
                    { label: 'Rendah/Lelah', data: <?php echo json_encode($negatif_minggu); ?>, backgroundColor: '#fb7185', borderRadius: 6, barThickness: 20 }
                ]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { position: 'top', labels: { usePointStyle: true, pointStyle: 'circle' } } },
                scales: { 
                    x: { stacked: true, grid: { display: false } }, 
                    y: { stacked: true, grid: { borderDash: [5, 5], color: '#f1f5f9' } } 
                } 
            }
        });
    </script>
</body>
</html>