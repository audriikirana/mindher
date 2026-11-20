<?php
// forum.php
session_start();

// Simulasi Multi-Akun Sederhana untuk Testing
// Ganti nilai session_id ini sesuai akun yang sedang login di browser (misal: 1 atau 2)
if (!isset($_SESSION['user_id'])) {$_SESSION['user_id'] = 1; 
    $_SESSION['nama_user'] = "Puan Hebat";
}

$conn = mysqli_connect("localhost", "root", "", "mindher_db");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

$my_id =$_SESSION['user_id'];
$my_nama =$_SESSION['nama_user'];

// 1. Proses Tambah Postingan Baru (Menyimpan user_id penulis)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['posting'])) {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul_postingan']);$konten  = mysqli_real_escape_string($conn,$_POST['isi_postingan']);
    $kategori= mysqli_real_escape_string($conn, $_POST['kategori_postingan']);$nama_file_db = null;

    if (isset($_FILES['gambar_postingan']) && $_FILES['gambar_postingan']['error'] === UPLOAD_ERR_OK) {$file_tmp  = $_FILES['gambar_postingan']['tmp_name'];$file_name = $_FILES['gambar_postingan']['name'];$file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));$allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($file_ext,$allowed_ext)) {
            $new_file_name = uniqid('img_', true) . '.' .$file_ext;
            if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
            if (move_uploaded_file($file_tmp, 'uploads/' .$new_file_name)) {
                $nama_file_db =$new_file_name;
            }
        }
    }

    if (!empty(trim($konten)) || $nama_file_db) {$gambar_sql = $nama_file_db ? "'$nama_file_db'" : "NULL";
        mysqli_query($conn, "INSERT INTO forum_postingan (user_id, kategori, judul, isi, penulis, is_anonim, tanggal, gambar) VALUES ($my_id, '$kategori', '$judul', '$konten', '$my_nama', 0, NOW(),$gambar_sql)");
    }
    header("Location: forum.php?tab=feed");
    exit;
}

// 2. Proses Tambah Komentar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['komentar_btn'])) {$post_id = (int)$_POST['post_id'];$komentar = mysqli_real_escape_string($conn,$_POST['isi_komentar']);
    if (!empty(trim($komentar))) {
        mysqli_query($conn, "INSERT INTO forum_komentar (post_id, user_id, nama_pengguna, isi_komentar, tanggal) VALUES ($post_id,$my_id, '$my_nama', '$komentar', NOW())");
    }
    header("Location: forum.php?tab=feed");
    exit;
}

// 3. Proses Kirim Pesan Chat Privat Dua Arah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pesan'])) {$pesan_teks = mysqli_real_escape_string($conn,$_POST['pesan']);
    $penerima   = (int)$_POST['penerima_id'];

    if (!empty(trim($pesan_teks)) &&$penerima > 0) {
        mysqli_query($conn, "INSERT INTO forum_pesan (pengirim_id, penerima_id, pesan, tanggal) VALUES ($my_id, $penerima, '$pesan_teks', NOW())");
    }
    header("Location: forum.php?tab=chat&to=" . $penerima);
    exit;
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'feed';$target_id = isset($_GET['to']) ? (int)$_GET['to'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindHer Safe Space 💜</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,400;1,600&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAFAFC; }
        .font-cute { font-family: 'Quicksand', sans-serif; }
        .font-latin { font-family: 'Playfair Display', serif; }
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #E9D5FF; border-radius: 10px; }
    </style>
</head>
<body class="text-slate-700 min-h-screen flex flex-col justify-between pb-24 md:pb-12">

    <!-- HEADER -->
    <header class="bg-white/90 backdrop-blur-md border-b border-purple-100/40 sticky top-0 z-30">
        <div class="max-w-xl mx-auto px-5 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-sm border border-purple-100/60">🌸</div>
                <h1 class="text-base font-bold text-slate-800 tracking-tight font-cute">MindHer <span class="text-purple-600 font-medium">SafeSpace</span></h1>
            </div>
            <div class="flex items-center gap-2 bg-purple-50/50 px-3.5 py-1.5 rounded-full border border-purple-100/40">
                <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                <span class="text-xs font-semibold text-purple-900"><?= htmlspecialchars($my_nama); ?> (ID: <?=$my_id; ?>)</span>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="max-w-xl w-full mx-auto p-4 md:p-5 flex-1 space-y-4">

        <!-- ================= SLIDE 1: UNGGAH POSTINGAN ================= -->
        <div id="section-create" class="tab-content <?= ($active_tab === 'create') ? '' : 'hidden'; ?> space-y-4">
            <div class="bg-white border border-purple-100/60 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
                <div class="space-y-1.5 text-center sm:text-left">
                    <h2 class="font-latin italic font-semibold text-2xl text-slate-800 tracking-wide">
                        Tuangkan <span class="text-purple-600">Ceritamu</span> Hari Ini
                    </h2>
                    <p class="text-xs text-slate-400 font-medium">Ruang aman untuk berbagi inspirasi dan rasa bersama sesama Puan.</p>
                </div>

                <form action="forum.php?tab=create" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <input type="text" name="judul_postingan" required placeholder="Judul cerita atau topik..." class="w-full bg-slate-50/60 border border-slate-200/60 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-purple-400 focus:bg-white transition-all font-medium placeholder-slate-400">
                    </div>
                    <div>
                        <select name="kategori_postingan" class="w-full bg-slate-50/60 border border-slate-200/60 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-purple-400 focus:bg-white transition-all font-medium text-slate-700">
                            <option value="Inspirasi">Inspirasi Puan</option>
                            <option value="Curhat">Ruang Curhat</option>
                            <option value="Edukasi">Edukasi & Tips</option>
                        </select>
                    </div>
                    <div>
                        <textarea name="isi_postingan" rows="4" required placeholder="Bagikan cerita atau perjalanan positifmu..." class="w-full bg-slate-50/60 border border-slate-200/60 rounded-2xl p-4 text-sm focus:outline-none focus:border-purple-400 focus:bg-white transition-all text-slate-700 resize-none font-medium placeholder-slate-400 leading-relaxed"></textarea>
                    </div>
                    <button type="submit" name="posting" class="w-full bg-slate-900 hover:bg-purple-700 text-white py-3.5 rounded-2xl text-xs transition-all flex items-center justify-center gap-2 shadow-sm">
                        <i data-lucide="sparkles" class="w-4 h-4 text-purple-300"></i>
                        <span class="font-latin italic text-sm tracking-wide font-medium">Unggah ke Jelajahi</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- ================= SLIDE 2: FEED POSTINGAN ( JELAJAHI ) ================= -->
        <div id="section-feed" class="tab-content <?= ($active_tab === 'feed' \vert{}\vert{}$active_tab === '') ? '' : 'hidden'; ?> space-y-4">
            <div class="flex items-center justify-between px-1">
                <div>
                    <h2 class="font-latin italic font-semibold text-base text-slate-800">Eksplorasi Cerita ✨</h2>
                    <p class="text-[11px] text-slate-400">Inspirasi & dukungan hangat dari sesama Puan</p>
                </div>
                <span class="text-[10px] bg-purple-50 text-purple-600 font-bold px-3 py-1 rounded-full border border-purple-100 font-latin italic">Live Feed</span>
            </div>

            <?php
            $query_posts = mysqli_query($conn, "SELECT * FROM forum_postingan ORDER BY tanggal DESC");
            if ($query_posts && mysqli_num_rows($query_posts) > 0):
                while ($post = mysqli_fetch_assoc($query_posts)):$post_id = $post['id'];$author_id = isset($post['user_id']) ?$post['user_id'] : 1; 
            ?>
                <div class="bg-white border border-purple-100/60 rounded-3xl p-5 shadow-sm space-y-4 transition-all hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-100 to-indigo-50 text-purple-700 font-bold flex items-center justify-center font-cute text-xs border border-purple-100/60 shadow-2xs">
                                <?= strtoupper(substr($post['penulis'], 0, 1)); ?>
                            </div>
                            <div>
                                <h3 class="font-bold text-xs md:text-sm text-slate-800"><?= htmlspecialchars($post['penulis']); ?></h3>
                                <p class="text-[10px] text-purple-600 font-semibold"><?= htmlspecialchars($post['kategori']); ?></p>
                            </div>
                        </div>

                        <!-- TOMBOL CHAT: Sekarang mengirim `to=author_id` (ID asli akun pembuat postingan) -->
                        <?php if ($author_id !=$my_id): ?>
                            <a href="forum.php?tab=chat&to=<?= $author_id; ?>" class="bg-purple-50/80 hover:bg-purple-600 text-purple-600 hover:text-white px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 border border-purple-100/60 shadow-2xs">
                                <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                                <span>Kirim Pesan</span>
                            </a>
                        <?php else: ?>
                            <span class="text-[10px] bg-slate-100 text-slate-400 font-medium px-2.5 py-1 rounded-lg">Postingan Sendiri</span>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-1">
                        <h4 class="font-bold text-sm text-slate-800 font-cute"><?= htmlspecialchars($post['judul']); ?></h4>
                        <?php if (!empty($post['isi'])): ?>
                            <div class="text-xs md:text-sm text-slate-700 leading-relaxed font-medium">
                                <?= nl2br(htmlspecialchars($post['isi'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="border-t border-slate-100 pt-3 space-y-3">
                        <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium px-1">
                            <span class="flex items-center gap-1 font-latin italic text-purple-600 text-xs">
                                <i data-lucide="heart" class="w-3.5 h-3.5 fill-purple-100 text-purple-500"></i> <?= date('d M Y, H:i', strtotime($post['tanggal'])); ?>
                            </span>
                            <span class="font-latin italic">Aman & Terjaga 💜</span>
                        </div>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <div class="bg-white border border-purple-100/60 rounded-3xl p-12 text-center text-slate-400 space-y-3 shadow-sm">
                    <div class="text-4xl">🌿</div>
                    <h3 class="font-bold text-xs text-slate-700 font-cute">Belum Ada Cerita</h3>
                </div>
            <?php endif; ?>
        </div>

        <!-- ================= SLIDE 3: CHAT PRIVAT DUA ARAH ================= -->
        <div id="section-chat" class="tab-content <?= ($active_tab === 'chat') ? '' : 'hidden'; ?> h-[75vh] flex flex-col">
            <?php 
            $target_user = null;
            if ($target_id > 0) {
                // Cari nama berdasarkan user_id pemilik akun
                $q_t = mysqli_query($conn, "SELECT penulis as nama FROM forum_postingan WHERE user_id = $target_id LIMIT 1");
                if ($q_t && mysqli_num_rows($q_t) > 0) { 
                    $target_user = mysqli_fetch_assoc($q_t); 
                } else {
                    $target_user = ['nama' => 'Puan ID #' . $target_id];
                }
            }
            ?>
            
            <?php if ($target_id > 0): ?>
                <div class="bg-white border border-purple-100/60 rounded-3xl p-4 md:p-5 flex-1 flex flex-col shadow-sm overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-purple-50 pb-3 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 font-bold flex items-center justify-center font-cute text-xs border border-purple-100">🌸</div>
                        <div>
                            <h3 class="font-bold text-xs md:text-sm text-slate-800">
                                <?= $target_user ? htmlspecialchars($target_user['nama']) : "Puan Privat"; ?>
                            </h3>
                            <p class="text-[10px] text-purple-600 font-medium">Obrolan Privat Aman 💜</p>
                        </div>
                    </div>

                    <!-- Riwayat Pesan Dua Arah -->
                    <div class="flex-1 overflow-y-auto custom-scroll space-y-3 pr-1 flex flex-col">
                        <?php
                        $q_chat = mysqli_query($conn, "SELECT * FROM forum_pesan WHERE (pengirim_id = $my_id AND penerima_id =$target_id) OR (pengirim_id = $target_id AND penerima_id =$my_id) ORDER BY tanggal ASC");
                        
                        if ($q_chat && mysqli_num_rows($q_chat) > 0):
                            while ($ch = mysqli_fetch_assoc($q_chat)):$is_me = ($ch['pengirim_id'] ==$my_id);
                        ?>
                            <div class="flex flex-col <?= $is_me ? 'items-end' : 'items-start'; ?>">
                                <div class="max-w-[78%] px-3.5 py-2.5 rounded-2xl text-xs md:text-sm font-medium <?= $is_me ? 'bg-slate-900 text-white rounded-br-xs' : 'bg-slate-100 text-slate-700 rounded-bl-xs'; ?>">
                                    <?= nl2br(htmlspecialchars($ch['pesan'])); ?>
                                </div>
                                <span class="text-[9px] text-slate-400 mt-0.5 px-1"><?= date('H:i', strtotime($ch['tanggal'])); ?></span>
                            </div>
                        <?php endwhile; else: ?>
                            <div class="flex-1 flex flex-col items-center justify-center text-center text-slate-400 p-6">
                                <p class="text-xs">Belum ada percakapan. Mulai obrolan hangat sekarang.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Form Kirim -->
                    <form action="forum.php?tab=chat&to=<?= $target_id; ?>" method="POST" class="mt-3 flex gap-2 pt-3 border-t border-slate-100">
                        <input type="hidden" name="penerima_id" value="<?= $target_id; ?>">
                        <input type="text" name="pesan" required autocomplete="off" placeholder="Tulis pesan..." class="flex-1 bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-purple-400 focus:bg-white transition-all">
                        <button type="submit" name="kirim_pesan" class="bg-slate-900 hover:bg-purple-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-2xs">
                            Kirim
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-white border border-purple-100/60 rounded-3xl p-10 flex-1 flex flex-col items-center justify-center text-center shadow-sm">
                    <div class="text-3xl mb-2">🌿</div>
                    <h3 class="font-bold text-xs text-slate-800 mb-1 font-cute">Belum Ada Obrolan Dipilih</h3>
                    <p class="text-[11px] text-slate-400">Pilih opsi <b class="text-purple-600">Kirim Pesan</b> pada postingan di tab Jelajahi.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- NAVBAR BAWAH -->
    <nav class="fixed bottom-4 left-4 right-4 max-w-md mx-auto bg-white/90 backdrop-blur-md border border-purple-100/80 py-2.5 px-6 rounded-3xl shadow-lg z-40">
        <div class="flex items-center justify-around">
            <a href="forum.php?tab=create" class="flex flex-col items-center gap-1 transition-all <?= ($active_tab === 'create') ? 'text-purple-600 scale-105 font-bold' : 'text-slate-400 hover:text-purple-600'; ?>">
                <i data-lucide="plus-square" class="w-5 h-5"></i>
                <span class="text-[10px] font-cute">Unggah</span>
            </a>
            <a href="forum.php?tab=feed" class="flex flex-col items-center gap-1 transition-all <?= ($active_tab === 'feed' \vert{}\vert{}$active_tab === '') ? 'text-purple-600 scale-105 font-bold' : 'text-slate-400 hover:text-purple-600'; ?>">
                <i data-lucide="compass" class="w-5 h-5"></i>
                <span class="text-[10px] font-cute">Jelajahi</span>
            </a>
            <a href="forum.php?tab=chat" class="flex flex-col items-center gap-1 transition-all <?= ($active_tab === 'chat') ? 'text-purple-600 scale-105 font-bold' : 'text-slate-400 hover:text-purple-600'; ?>">
                <i data-lucide="message-square" class="w-5 h-5"></i>
                <span class="text-[10px] font-cute">Pesan</span>
            </a>
        </div>
    </nav>

    <script>
        document.addEventListener("DOMContentLoaded", function() { lucide.createIcons(); });
    </script>
</body>
</html>