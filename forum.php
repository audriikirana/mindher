<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "mindher_db");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$my_id = 0;
if (isset($_SESSION['id']) && (int)$_SESSION['id'] > 0) {
    $my_id = (int)$_SESSION['id'];
} elseif (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0) {
    $my_id = (int)$_SESSION['user_id'];
} elseif (isset($_SESSION['id_user']) && (int)$_SESSION['id_user'] > 0) {
    $my_id = (int)$_SESSION['id_user'];
}

if ($my_id <= 0) {
    header("Location: auth/login.php");
    exit();
}

$_SESSION['id'] = $my_id;
$_SESSION['user_id'] = $my_id;

$my_nama = "User";
$my_foto = "";

$q_me = mysqli_query($conn, "SELECT * FROM users WHERE id = '$my_id' LIMIT 1");
if ($q_me && mysqli_num_rows($q_me) > 0) {
    $data_me = mysqli_fetch_assoc($q_me);

    $my_nama = !empty($data_me['nama']) ? $data_me['nama'] : 'User';

    foreach (['foto', 'foto_profil', 'avatar', 'gambar', 'profile_pic'] as $col_f) {
        if (!empty($data_me[$col_f]) && $data_me[$col_f] !== 'NULL') {
            $my_foto = $data_me[$col_f];
            break;
        }
    }
}

/* =========================================================
   PEMBUATAN TABEL
========================================================= */

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_postingan_foto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    nama_file VARCHAR(255) NOT NULL
)");

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    nama_user VARCHAR(100) NULL
)");

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_bookmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    nama_user VARCHAR(100) NULL
)");

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    UNIQUE KEY uniq_view (post_id, user_id)
)");

/* =========================================================
   KOMPATIBILITAS TABEL KOMENTAR
   Struktur lama menggunakan kolom: id, post_id, penulis, komentar, tanggal.
   Tambahkan user_id agar komentar dapat dihubungkan ke akun pengirim.
========================================================= */
$cek_user_id_komentar = mysqli_query($conn, "SHOW COLUMNS FROM forum_komentar LIKE 'user_id'");
if ($cek_user_id_komentar && mysqli_num_rows($cek_user_id_komentar) === 0) {
    @mysqli_query($conn, "ALTER TABLE forum_komentar ADD COLUMN user_id INT NULL AFTER post_id");
}

/* =========================================================
   TABEL PESAN ANTAR PENGGUNA
========================================================= */

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengirim_id INT NOT NULL,
    penerima_id INT NOT NULL,
    pesan TEXT NOT NULL,
    reply_comment_id INT NULL,
    post_id INT NULL,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_percakapan (pengirim_id, penerima_id),
    INDEX idx_penerima (penerima_id)
)");

/* Tambahkan kolom relasi komentar untuk tabel pesan lama. */
$cek_kolom_reply = mysqli_query(
    $conn,
    "SHOW COLUMNS FROM forum_pesan LIKE 'reply_comment_id'"
);

if ($cek_kolom_reply && mysqli_num_rows($cek_kolom_reply) === 0) {
    @mysqli_query(
        $conn,
        "ALTER TABLE forum_pesan ADD COLUMN reply_comment_id INT NULL AFTER pesan"
    );
}
$cek_kolom_post_pesan = mysqli_query($conn, "SHOW COLUMNS FROM forum_pesan LIKE 'post_id'");
if ($cek_kolom_post_pesan && mysqli_num_rows($cek_kolom_post_pesan) === 0) {
    @mysqli_query($conn, "ALTER TABLE forum_pesan ADD COLUMN post_id INT NULL AFTER reply_comment_id");
}

/* Status pesan: 0 = belum dibaca, 1 = sudah dibaca. */
$cek_kolom_dibaca = mysqli_query($conn, "SHOW COLUMNS FROM forum_pesan LIKE 'dibaca'");
if ($cek_kolom_dibaca && mysqli_num_rows($cek_kolom_dibaca) === 0) {
    @mysqli_query($conn, "ALTER TABLE forum_pesan ADD COLUMN dibaca TINYINT(1) NOT NULL DEFAULT 0 AFTER post_id");
}

/* =========================================================
   FUNGSI SIMPAN PESAN ANTAR PENGGUNA
========================================================= */

function forumSimpanPesan($conn, $pengirim_id, $penerima_id, $pesan, $reply_comment_id = 0, $post_id = 0) {
    $pengirim_id = (int)$pengirim_id;
    $penerima_id = (int)$penerima_id;
    $reply_comment_id = (int)$reply_comment_id;
    $post_id = (int)$post_id;
    $pesan = trim((string)$pesan);

    if ($pengirim_id <= 0 || $penerima_id <= 0 || $pengirim_id === $penerima_id || $pesan === '') {
        return false;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO forum_pesan
         (pengirim_id, penerima_id, pesan, reply_comment_id, post_id, tanggal)
         VALUES (?, ?, ?, NULLIF(?, 0), NULLIF(?, 0), NOW())"
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iisii",
        $pengirim_id,
        $penerima_id,
        $pesan,
        $reply_comment_id,
        $post_id
    );

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $berhasil;
}

/* =========================================================
   TABEL NOTIFIKASI
========================================================= */

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penerima_id INT NOT NULL,
    pengirim_id INT NOT NULL,
    post_id INT NOT NULL,
    tipe VARCHAR(20) NOT NULL DEFAULT 'bookmark',
    nama_pengirim VARCHAR(150) NOT NULL DEFAULT 'Puan',
    pesan VARCHAR(255) NOT NULL DEFAULT '',
    dibaca TINYINT(1) NOT NULL DEFAULT 0,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_penerima_dibaca (penerima_id, dibaca),
    INDEX idx_post (post_id)
)");

/*
 * PERBAIKAN DATABASE NOTIFIKASI
 *
 * CREATE TABLE IF NOT EXISTS tidak mengubah struktur tabel
 * yang sudah pernah dibuat sebelumnya.
 *
 * Karena itu, kolom yang belum tersedia akan ditambahkan
 * secara otomatis agar tidak muncul:
 * Undefined array key "tipe"
 * Undefined array key "nama_pengirim"
 */

$kolom_notifikasi = [
    'penerima_id'   => "INT NOT NULL DEFAULT 0",
    'pengirim_id'   => "INT NOT NULL DEFAULT 0",
    'post_id'       => "INT NOT NULL DEFAULT 0",
    'tipe'          => "VARCHAR(20) NOT NULL DEFAULT 'bookmark'",
    'nama_pengirim' => "VARCHAR(150) NOT NULL DEFAULT 'Puan'",
    'pesan'         => "VARCHAR(255) NOT NULL DEFAULT ''",
    'dibaca'        => "TINYINT(1) NOT NULL DEFAULT 0",
    'tanggal'       => "DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP"
];

foreach ($kolom_notifikasi as $nama_kolom => $definisi_kolom) {
    $cek_kolom = mysqli_query(
        $conn,
        "SHOW COLUMNS FROM forum_notifikasi LIKE '$nama_kolom'"
    );

    if ($cek_kolom && mysqli_num_rows($cek_kolom) === 0) {
        mysqli_query(
            $conn,
            "ALTER TABLE forum_notifikasi
             ADD COLUMN `$nama_kolom` $definisi_kolom"
        );
    }
}

/* =========================================================
   FUNGSI NOTIFIKASI
========================================================= */

function buatNotifikasiInteraksi($conn, $post_id, $pengirim_id, $nama_pengirim, $tipe) {

    if (!in_array($tipe, ['like', 'bookmark'], true)) {
        return false;
    }

    $post_id = (int)$post_id;
    $pengirim_id = (int)$pengirim_id;

    // Cari pemilik postingan.
    $q_pemilik = mysqli_query(
        $conn,
        "SELECT user_id FROM forum_postingan WHERE id = $post_id LIMIT 1"
    );

    if (!$q_pemilik || mysqli_num_rows($q_pemilik) === 0) {
        return false;
    }

    $data_pemilik = mysqli_fetch_assoc($q_pemilik);
    $penerima_id = (int)$data_pemilik['user_id'];

    // Tidak mengirim notifikasi kepada diri sendiri.
    if ($penerima_id <= 0 || $penerima_id === $pengirim_id) {
        return false;
    }

    if ($tipe === 'like') {
        $pesan = $nama_pengirim . " menyukai postinganmu.";
    } else {
        $pesan = $nama_pengirim . " menyimpan postinganmu.";
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO forum_notifikasi
        (penerima_id, pengirim_id, post_id, tipe, nama_pengirim, pesan, dibaca, tanggal)
        VALUES (?, ?, ?, ?, ?, ?, 0, NOW())"
    );

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iiisss",
        $penerima_id,
        $pengirim_id,
        $post_id,
        $tipe,
        $nama_pengirim,
        $pesan
    );

    $hasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $hasil;
}

/* =========================================================
   FUNGSI KOMPATIBILITAS DATABASE
========================================================= */

function forumKolomAda($conn, $table, $column) {
    $allowed = ['forum_likes', 'forum_bookmarks'];

    if (!in_array($table, $allowed, true)) {
        return false;
    }

    $column = mysqli_real_escape_string($conn, $column);
    $result = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");

    return $result && mysqli_num_rows($result) > 0;
}

function forumInsertInteraksi($conn, $table, $post_id, $user_id, $nama_user) {
    if (!in_array($table, ['forum_likes', 'forum_bookmarks'], true)) {
        return false;
    }

    $columns = ['post_id', 'user_id'];
    $values_sql = [(string)(int)$post_id, (string)(int)$user_id];

    if (forumKolomAda($conn, $table, 'nama_user')) {
        $columns[] = 'nama_user';
        $values_sql[] = "'" . mysqli_real_escape_string($conn, $nama_user) . "'";
    }

    if (forumKolomAda($conn, $table, 'tanggal')) {
        $columns[] = 'tanggal';
        $values_sql[] = "NOW()";
    }

    $quoted_columns = '`' . implode('`,`', $columns) . '`';
    $values_clause = implode(',', $values_sql);

    return mysqli_query(
        $conn,
        "INSERT INTO `$table` ($quoted_columns) VALUES ($values_clause)"
    );
}

/* =========================================================
   RENDER AVATAR
========================================================= */

function renderAvatarModern($nama, $foto_file = '', $size = 'w-10 h-10') {
    $initial = !empty($nama) ? strtoupper(substr($nama, 0, 1)) : 'U';

    if (!empty($foto_file) && trim($foto_file) !== '' && $foto_file !== 'NULL') {
        if (strpos($foto_file, 'http') === 0 || strpos($foto_file, 'data:') === 0) {
            $src = $foto_file;
        } else {
            $clean_file = ltrim(str_replace(['uploads/', 'auth/uploads/'], '', $foto_file), '/');

            if (file_exists('auth/uploads/' . $clean_file)) {
                $src = 'auth/uploads/' . $clean_file;
            } elseif (file_exists('uploads/' . $clean_file)) {
                $src = 'uploads/' . $clean_file;
            } else {
                $src = 'auth/uploads/' . $clean_file;
            }
        }

        return '
        <div class="relative rounded-full overflow-hidden ' . $size . ' border-2 border-white shadow-xs bg-pink-50 flex-shrink-0">
            <img src="' . htmlspecialchars($src) . '" alt="' . htmlspecialchars($nama) . '" class="w-full h-full object-cover">
        </div>';
    }

    return '
    <div class="' . $size . ' rounded-full bg-gradient-to-tr from-pink-200 to-pink-100 text-pink-600 font-bold flex items-center justify-center font-cute text-xs border-2 border-white shadow-xs flex-shrink-0">
        ' . htmlspecialchars($initial) . '
    </div>';
}

/* =========================================================
   AJAX: TANDAI NOTIFIKASI SUDAH DIBACA
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_mark_notifications'])) {
    header('Content-Type: application/json; charset=utf-8');

    $hasil = mysqli_query(
        $conn,
        "UPDATE forum_notifikasi
         SET dibaca = 1
         WHERE penerima_id = $my_id AND dibaca = 0"
    );

    echo json_encode([
        'success' => (bool)$hasil
    ]);
    exit;
}

/* =========================================================
   PROSES UNGGAH POSTINGAN
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['posting'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul_postingan']);
    $konten = mysqli_real_escape_string($conn, $_POST['isi_postingan']);
    $kategori = "Cerita Puan";

    if (!empty(trim($konten)) || !empty($judul)) {
        $stmt_insert = mysqli_prepare(
            $conn,
            "INSERT INTO forum_postingan
            (user_id, kategori, judul, isi, penulis, is_anonim, tanggal, gambar)
            VALUES (?, ?, ?, ?, ?, 0, NOW(), NULL)"
        );

        mysqli_stmt_bind_param(
            $stmt_insert,
            "issss",
            $my_id,
            $kategori,
            $judul,
            $konten,
            $my_nama
        );

        mysqli_stmt_execute($stmt_insert);
        $new_post_id = mysqli_insert_id($conn);

        if (isset($_FILES['gambar_postingan'])) {
            $file_count = count($_FILES['gambar_postingan']['name']);
            $uploaded_count = 0;

            for ($i = 0; $i < $file_count && $uploaded_count < 10; $i++) {
                if ($_FILES['gambar_postingan']['error'][$i] === UPLOAD_ERR_OK) {
                    $file_tmp = $_FILES['gambar_postingan']['tmp_name'][$i];
                    $file_name = $_FILES['gambar_postingan']['name'][$i];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                    if (in_array($file_ext, $allowed_ext)) {
                        $new_file_name = 'user_' . $my_id . '_' . uniqid('img_', true) . '.' . $file_ext;

                        if (!is_dir('uploads')) {
                            mkdir('uploads', 0777, true);
                        }

                        if (move_uploaded_file($file_tmp, 'uploads/' . $new_file_name)) {
                            @mysqli_query(
                                $conn,
                                "INSERT INTO forum_postingan_foto (post_id, nama_file)
                                 VALUES ($new_post_id, '$new_file_name')"
                            );

                            $uploaded_count++;
                        }
                    }
                }
            }
        }
    }

    header("Location: forum.php?tab=my_posts");
    exit;
}

/* =========================================================
   PROSES KOMENTAR PRIVAT KE PESAN PEMILIK POSTINGAN
   Komentar TIDAK disimpan ke forum_komentar dan tidak tampil
   di bawah postingan. Isi komentar hanya dikirim ke inbox
   pemilik postingan melalui forum_pesan.
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['komentar_btn'])) {
    $post_id = (int)($_POST['post_id'] ?? 0);
    $komentar = trim($_POST['isi_komentar'] ?? '');
    $redirect_tab = isset($_POST['redirect_tab']) ? $_POST['redirect_tab'] : 'feed';

    $stmt_post = mysqli_prepare(
        $conn,
        "SELECT user_id, judul FROM forum_postingan WHERE id = ? LIMIT 1"
    );

    $post_data = null;
    if ($stmt_post) {
        mysqli_stmt_bind_param($stmt_post, "i", $post_id);
        mysqli_stmt_execute($stmt_post);
        mysqli_stmt_bind_result($stmt_post, $post_owner_id, $post_title);
        if (mysqli_stmt_fetch($stmt_post)) {
            $post_data = ['user_id' => $post_owner_id, 'judul' => $post_title];
        }
        mysqli_stmt_close($stmt_post);
    }

    if ($post_data && $post_id > 0 && $komentar !== '') {
        $pemilik_post = (int)$post_data['user_id'];
        $judul_post = trim((string)($post_data['judul'] ?? 'Cerita Puan'));

        // Komentar hanya dapat dikirim secara privat kepada pemilik postingan lain.
        if ($pemilik_post > 0 && $pemilik_post !== $my_id) {
            $isi_pesan_komentar = "Mengomentari postinganmu: " . $judul_post . "\n\n" . $komentar;

            $pesan_berhasil = forumSimpanPesan(
                $conn,
                $my_id,
                $pemilik_post,
                $isi_pesan_komentar,
                0,
                $post_id
            );

            // Notifikasi hanya dibuat jika pesan privat berhasil disimpan.
            if ($pesan_berhasil) {
                $stmt_notif_komentar = mysqli_prepare(
                    $conn,
                    "INSERT INTO forum_notifikasi
                     (penerima_id, pengirim_id, post_id, tipe, nama_pengirim, pesan, dibaca, tanggal)
                     VALUES (?, ?, ?, 'comment', ?, ?, 0, NOW())"
                );

                if ($stmt_notif_komentar) {
                    $pesan_notif = $my_nama . " mengirim komentar privat pada postinganmu: " . $judul_post;
                    mysqli_stmt_bind_param(
                        $stmt_notif_komentar,
                        "iiiss",
                        $pemilik_post,
                        $my_id,
                        $post_id,
                        $my_nama,
                        $pesan_notif
                    );
                    mysqli_stmt_execute($stmt_notif_komentar);
                    mysqli_stmt_close($stmt_notif_komentar);
                }
            }
        }
    }

    header("Location: forum.php?tab=" . urlencode($redirect_tab));
    exit;
}

/* =========================================================
   PROSES AJAX LIKE DAN BOOKMARK + NOTIFIKASI
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_toggle'])) {
    header('Content-Type: application/json; charset=utf-8');

    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $p_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

    if (!in_array($action, ['like', 'bookmark'], true) || $p_id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Permintaan tidak valid.'
        ]);
        exit;
    }

    $cek_post = mysqli_query(
        $conn,
        "SELECT id FROM forum_postingan WHERE id = $p_id LIMIT 1"
    );

    if (!$cek_post || mysqli_num_rows($cek_post) === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Postingan tidak ditemukan.'
        ]);
        exit;
    }

    $table = ($action === 'like') ? 'forum_likes' : 'forum_bookmarks';

    $cek = mysqli_query(
        $conn,
        "SELECT id FROM $table
         WHERE post_id = $p_id
         AND user_id = $my_id
         LIMIT 1"
    );

    if (!$cek) {
        echo json_encode([
            'success' => false,
            'message' => 'Tabel interaksi bermasalah: ' . mysqli_error($conn)
        ]);
        exit;
    }

    $is_active = mysqli_num_rows($cek) > 0;

    if ($is_active) {
        $ok = mysqli_query(
            $conn,
            "DELETE FROM $table
             WHERE post_id = $p_id
             AND user_id = $my_id"
        );

        $new_state = false;

    } else {
        $ok = forumInsertInteraksi(
            $conn,
            $table,
            $p_id,
            $my_id,
            $my_nama
        );

        $new_state = true;

        // Buat notifikasi hanya ketika like/bookmark baru ditambahkan.
        if ($ok) {
            buatNotifikasiInteraksi(
                $conn,
                $p_id,
                $my_id,
                $my_nama,
                $action
            );
        }
    }

    if (!$ok) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan perubahan: ' . mysqli_error($conn)
        ]);
        exit;
    }

    $q_count = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM $table WHERE post_id = $p_id"
    );

    $count_row = $q_count
        ? mysqli_fetch_assoc($q_count)
        : ['total' => 0];

    echo json_encode([
        'success' => true,
        'active' => $new_state,
        'count' => (int)$count_row['total'],
        'action' => $action
    ]);

    exit;
}

/* =========================================================
   KOMPATIBILITAS LINK AKSI LAMA
========================================================= */

if (
    isset($_GET['action']) &&
    in_array($_GET['action'], ['like', 'bookmark'], true) &&
    isset($_GET['id'])
) {
    $p_id = (int)$_GET['id'];
    $action = $_GET['action'];

    $table = ($action === 'like') ? 'forum_likes' : 'forum_bookmarks';

    $cek = mysqli_query(
        $conn,
        "SELECT id FROM $table
         WHERE post_id = $p_id
         AND user_id = $my_id
         LIMIT 1"
    );

    if ($cek && mysqli_num_rows($cek) > 0) {
        mysqli_query(
            $conn,
            "DELETE FROM $table WHERE post_id = $p_id AND user_id = $my_id"
        );
    } else {
        $ok = forumInsertInteraksi($conn, $table, $p_id, $my_id, $my_nama);

        if ($ok) {
            buatNotifikasiInteraksi(
                $conn,
                $p_id,
                $my_id,
                $my_nama,
                $action
            );
        }
    }

    $back_tab = ($action === 'bookmark')
        ? 'saved'
        : (isset($_GET['from']) ? $_GET['from'] : 'feed');

    header("Location: forum.php?tab=" . urlencode($back_tab));
    exit;
}

/* =========================================================
   PROSES PESAN LANGSUNG DAN BALAS KOMENTAR
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pesan'])) {
    $pesan_teks = trim($_POST['pesan'] ?? '');
    $penerima = (int)($_POST['penerima_id'] ?? 0);
    $reply_comment_id = (int)($_POST['reply_comment_id'] ?? 0);

    // Validasi penerima: harus akun terdaftar dan bukan akun sendiri.
    $stmt_penerima = mysqli_prepare(
        $conn,
        "SELECT id FROM users WHERE id = ? AND id <> ? LIMIT 1"
    );

    $penerima_valid = false;

    if ($stmt_penerima) {
        mysqli_stmt_bind_param($stmt_penerima, "ii", $penerima, $my_id);
        mysqli_stmt_execute($stmt_penerima);
        mysqli_stmt_store_result($stmt_penerima);
        $penerima_valid = (mysqli_stmt_num_rows($stmt_penerima) > 0);
        mysqli_stmt_close($stmt_penerima);
    }

    if ($pesan_teks !== '' && $penerima > 0 && $penerima_valid) {
        // Jika pesan membalas komentar, pastikan komentar milik penerima.
        if ($reply_comment_id > 0) {
            $stmt_komentar = mysqli_prepare(
                $conn,
                "SELECT id FROM forum_komentar
                 WHERE id = ? AND user_id = ?
                 LIMIT 1"
            );

            $komentar_valid = false;

            if ($stmt_komentar) {
                mysqli_stmt_bind_param($stmt_komentar, "ii", $reply_comment_id, $penerima);
                mysqli_stmt_execute($stmt_komentar);
                mysqli_stmt_store_result($stmt_komentar);
                $komentar_valid = (mysqli_stmt_num_rows($stmt_komentar) > 0);
                mysqli_stmt_close($stmt_komentar);
            }

            if (!$komentar_valid) {
                $reply_comment_id = 0;
            }
        }

        forumSimpanPesan(
            $conn,
            $my_id,
            $penerima,
            $pesan_teks,
            $reply_comment_id
        );
    }

    header("Location: forum.php?tab=chat&to=" . $penerima . "#section-chat");
    exit;
}

/* =========================================================
   AMBIL DATA NOTIFIKASI UNTUK HEADER
========================================================= */

$q_notifikasi = mysqli_query(
    $conn,
    "SELECT *
     FROM forum_notifikasi
     WHERE penerima_id = $my_id
     ORDER BY tanggal DESC
     LIMIT 20"
);

$daftar_notifikasi = [];

if ($q_notifikasi) {
    while ($notif = mysqli_fetch_assoc($q_notifikasi)) {
        $daftar_notifikasi[] = $notif;
    }
}

$q_unread = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM forum_notifikasi
     WHERE penerima_id = $my_id AND dibaca = 0"
);

$unread_count = 0;

if ($q_unread) {
    $data_unread = mysqli_fetch_assoc($q_unread);
    $unread_count = (int)($data_unread['total'] ?? 0);
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'feed';
$target_id = isset($_GET['to']) ? (int)$_GET['to'] : 0;
$reply_comment_id = isset($_GET['reply_comment']) ? (int)$_GET['reply_comment'] : 0;

// Cegah membuka percakapan dengan ID yang tidak valid atau akun sendiri.
if ($target_id > 0) {
    $cek_target = mysqli_query(
        $conn,
        "SELECT id FROM users WHERE id = $target_id AND id <> $my_id LIMIT 1"
    );

    if (!$cek_target || mysqli_num_rows($cek_target) === 0) {
        $target_id = 0;
        $reply_comment_id = 0;
    }
}

// Saat percakapan dibuka, tandai pesan masuk dari kontak tersebut sebagai sudah dibaca.
if ($active_tab === 'chat' && $target_id > 0) {
    mysqli_query(
        $conn,
        "UPDATE forum_pesan SET dibaca = 1
         WHERE pengirim_id = $target_id AND penerima_id = $my_id AND dibaca = 0"
    );
}

// Total pesan masuk yang belum dibaca untuk badge menu Pesan.
$q_total_pesan_belum_dibaca = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM forum_pesan
     WHERE penerima_id = $my_id AND dibaca = 0"
);
$data_total_pesan_belum_dibaca = $q_total_pesan_belum_dibaca
    ? mysqli_fetch_assoc($q_total_pesan_belum_dibaca)
    : ['total' => 0];
$total_pesan_belum_dibaca = (int)($data_total_pesan_belum_dibaca['total'] ?? 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MindHer Safe Space 🌸</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,400;1,600&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">

<script src="https://unpkg.com/lucide@latest"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #FFF5F7;
}

.font-cute {
    font-family: 'Quicksand', sans-serif;
}

.font-latin {
    font-family: 'Playfair Display', serif;
}

.custom-scroll::-webkit-scrollbar {
    width: 4px;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #FBCFE8;
    border-radius: 10px;
}

.hide-scroll::-webkit-scrollbar {
    display: none;
}

.hide-scroll {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* STYLE NOTIFIKASI */
.notification-panel {
    display: none;
}

.notification-panel.show {
    display: block;
}

.notification-item:last-child {
    border-bottom: none;
}
</style>
</head>

<body class="text-slate-700 min-h-screen flex flex-col justify-between pb-24 md:pb-16">

<header class="bg-white/90 backdrop-blur-md border-b border-pink-100/60 sticky top-0 z-30 shadow-2xs">
    <div class="max-w-xl mx-auto px-4 py-3 flex items-center justify-between">

        <div class="flex items-center gap-2">
            <!-- TOMBOL KEMBALI KE BERANDA -->
            <a href="dashboard.php"
               class="w-9 h-9 rounded-full bg-pink-50 hover:bg-pink-100 border border-pink-100 text-pink-500 flex items-center justify-center transition-all"
               title="Kembali ke Beranda"
               aria-label="Kembali ke Beranda">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>

            <div class="w-8 h-8 rounded-xl bg-pink-100 text-pink-500 flex items-center justify-center font-bold text-xs border border-pink-200">
                🌸
            </div>

            <h1 class="text-sm md:text-base font-bold text-slate-800 tracking-tight font-cute">
                MindHer <span class="text-pink-500 font-medium">SafeSpace</span>
            </h1>
        </div>

        <div class="flex items-center gap-3">

            <!-- TOMBOL NOTIFIKASI -->
            <div class="relative">
                <button type="button"
                        id="notification-toggle"
                        aria-label="Buka notifikasi"
                        aria-expanded="false"
                        class="relative w-9 h-9 rounded-full bg-pink-50 hover:bg-pink-100 border border-pink-100 text-pink-500 flex items-center justify-center transition-all">

                    <i data-lucide="bell" class="w-4 h-4"></i>

                    <span id="notification-badge"
                          class="<?= $unread_count > 0 ? '' : 'hidden'; ?> absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-pink-500 text-white text-[9px] font-bold flex items-center justify-center border-2 border-white">
                        <?= $unread_count > 99 ? '99+' : $unread_count; ?>
                    </span>
                </button>

                <!-- PANEL DAFTAR NOTIFIKASI -->
                <div id="notification-panel"
                     class="notification-panel absolute right-0 top-12 w-[min(320px,calc(100vw-32px))] bg-white border border-pink-100 rounded-2xl shadow-xl overflow-hidden z-50">

                    <div class="flex items-center justify-between px-4 py-3 border-b border-pink-50">
                        <div>
                            <h3 class="font-bold text-xs text-slate-800 font-cute">
                                Notifikasi 🌸
                            </h3>
                            <p class="text-[9px] text-slate-400 mt-0.5">
                                Aktivitas pada postinganmu
                            </p>
                        </div>

                        <span class="text-[9px] font-bold text-pink-500 bg-pink-50 px-2 py-1 rounded-full">
                            Terbaru
                        </span>
                    </div>

                    <div id="notification-list" class="max-h-[350px] overflow-y-auto custom-scroll">

                        <?php if (!empty($daftar_notifikasi)): ?>

                            <?php foreach ($daftar_notifikasi as $notif): ?>

                                <?php
                                /*
                                 * PERBAIKAN:
                                 * Gunakan null coalescing agar data notifikasi
                                 * lama yang belum memiliki nilai tetap aman.
                                 */

                                $notif_unread = ((int)($notif['dibaca'] ?? 0) === 0);

                                $notif_tipe = $notif['tipe'] ?? 'bookmark';
                                $notif_nama = $notif['nama_pengirim'] ?? 'Puan';
                                $notif_post_id = (int)($notif['post_id'] ?? 0);

                                // Tampilkan notifikasi like, bookmark, dan komentar.
                                if (!in_array($notif_tipe, ['like', 'bookmark', 'comment'], true)) { $notif_tipe = 'bookmark'; }
                                $notif_icon = ($notif_tipe === 'like') ? 'heart' : (($notif_tipe === 'comment') ? 'message-circle' : 'bookmark');
                                $notif_icon_color = ($notif_tipe === 'like') ? 'text-pink-500 bg-pink-100' : (($notif_tipe === 'comment') ? 'text-purple-600 bg-purple-100' : 'text-amber-600 bg-amber-100');
                                $notif_link = ($notif_tipe === 'comment') ? 'forum.php?tab=chat&to=' . (int)($notif['pengirim_id'] ?? 0) : 'forum.php?tab=feed#post-' . $notif_post_id;

                                $notif_tanggal = !empty($notif['tanggal'])
                                    ? date('d M Y, H:i', strtotime($notif['tanggal']))
                                    : '-';
                                ?>

                                <a href="<?= htmlspecialchars($notif_link, ENT_QUOTES, 'UTF-8'); ?>"
                                   class="notification-item flex items-start gap-3 px-4 py-3 border-b border-pink-50 hover:bg-pink-50/70 transition-colors <?= $notif_unread ? 'bg-pink-50/60' : 'bg-white'; ?>">

                                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 <?= $notif_icon_color; ?>">
                                        <i data-lucide="<?= $notif_icon; ?>" class="w-4 h-4"></i>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <p class="text-[11px] text-slate-700 leading-relaxed">
                                            <span class="font-bold text-slate-800">
                                                <?= htmlspecialchars($notif_nama, ENT_QUOTES, 'UTF-8'); ?>
                                            </span>

                                            <?= $notif_tipe === 'like' ? 'menyukai postinganmu.' : ($notif_tipe === 'comment' ? 'mengomentari postinganmu.' : 'menyimpan postinganmu.'); ?>
                                        </p>

                                        <p class="text-[9px] text-slate-400 mt-1">
                                            <?= htmlspecialchars($notif_tanggal, ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    </div>

                                    <?php if ($notif_unread): ?>
                                        <span class="w-2 h-2 rounded-full bg-pink-500 flex-shrink-0 mt-1.5 notification-unread-dot"></span>
                                    <?php endif; ?>

                                </a>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div id="notification-empty" class="px-5 py-8 text-center">
                                <div class="w-11 h-11 mx-auto rounded-full bg-pink-50 flex items-center justify-center mb-2">
                                    <i data-lucide="bell-off" class="w-5 h-5 text-pink-300"></i>
                                </div>

                                <p class="text-xs font-bold text-slate-600">
                                    Belum Ada Notifikasi
                                </p>

                                <p class="text-[10px] text-slate-400 mt-1">
                                    Aktivitas pada postinganmu akan muncul di sini.
                                </p>
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="px-4 py-2 bg-pink-50/50 border-t border-pink-50">
                        <p class="text-[9px] text-center text-slate-400">
                            MindHer SafeSpace · Ruang Aman Puan 💗
                        </p>
                    </div>
                </div>
            </div>
            <!-- AKHIR NOTIFIKASI -->

            <div class="text-right">
                <h2 class="text-xs font-bold text-slate-800 leading-tight">
                    <?= htmlspecialchars($my_nama, ENT_QUOTES, 'UTF-8'); ?>
                </h2>

                <a href="edit_profil.php" class="text-[10px] text-pink-400 hover:text-pink-600 font-medium transition-colors">
                    Lihat Profil
                </a>
            </div>

            <a href="edit_profil.php" class="hover:scale-105 transition-transform">
                <?= renderAvatarModern($my_nama, $my_foto, 'w-8 h-8'); ?>
            </a>

        </div>
    </div>
</header>

<main class="max-w-xl w-full mx-auto p-3 md:p-4 flex-1 space-y-4">

<div id="section-create" class="tab-content <?= ($active_tab === 'create') ? '' : 'hidden'; ?>">
    <form id="form-posting"
          action="forum.php?tab=create"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white border border-pink-100 rounded-[2rem] p-4 md:p-5 shadow-xs space-y-3 relative">

        <div class="flex items-center justify-between border-b border-pink-50 pb-2.5">
            <div class="flex items-center gap-2">
                <span class="text-base">🌸</span>
                <h2 class="font-cute font-bold text-xs md:text-sm text-slate-800">
                    Cerita Puan Hari Ini
                </h2>
            </div>

            <button type="submit"
                    name="posting"
                    title="Unggah Cerita"
                    class="w-9 h-9 rounded-full bg-gradient-to-r from-pink-400 to-pink-500 hover:from-pink-500 hover:to-pink-600 text-white flex items-center justify-center shadow-md hover:shadow-pink-200 transition-all cursor-pointer">
                <i data-lucide="send" class="w-4 h-4 ml-0.5"></i>
            </button>
        </div>

        <input type="text"
               name="judul_postingan"
               required
               placeholder="Judul ceritamu..."
               class="w-full bg-pink-50/50 border border-pink-100 rounded-xl px-3.5 py-2 text-xs md:text-sm font-semibold text-slate-800 focus:outline-none focus:border-pink-300 focus:bg-white transition-all placeholder-slate-400">

        <textarea name="isi_postingan"
                  rows="3"
                  required
                  placeholder="Tuliskan cerita manismu di sini..."
                  class="w-full bg-pink-50/30 border border-pink-100/70 rounded-xl p-3 text-xs md:text-sm focus:outline-none focus:border-pink-300 focus:bg-white transition-all text-slate-700 resize-none font-medium placeholder-slate-400 leading-relaxed custom-scroll"></textarea>

        <div class="space-y-2">
            <label class="text-[11px] font-bold text-slate-600 font-cute flex items-center gap-1">
                📷 Lampirkan Foto
                <span class="text-pink-400 font-normal">(Maks. 10)</span>
            </label>

            <div class="flex items-center gap-2 overflow-x-auto custom-scroll pb-1">
                <div class="relative w-16 h-16 rounded-xl border-2 border-dashed border-pink-200 hover:border-pink-400 bg-pink-50/60 flex flex-col items-center justify-center text-pink-400 cursor-pointer flex-shrink-0 transition-all">
                    <input type="file"
                           name="gambar_postingan[]"
                           id="input-file-foto"
                           accept="image/*"
                           multiple
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                    <i data-lucide="image-plus" class="w-5 h-5"></i>
                    <span class="text-[9px] font-bold mt-0.5 font-cute">+Foto</span>
                </div>

                <div id="preview-container" class="flex items-center gap-2"></div>
            </div>
        </div>
    </form>
</div>

<div id="cropper-modal" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-5 shadow-2xl space-y-3 border border-pink-100">
        <div class="flex items-center justify-between border-b border-pink-50 pb-2">
            <h3 class="font-bold text-xs text-slate-800 font-cute flex items-center gap-1.5">
                ✨ Edit / Pangkas Foto (1:1)
            </h3>

            <button type="button" id="btn-close-modal" class="text-slate-400 hover:text-slate-600 font-bold text-xs">
                &times;
            </button>
        </div>

        <div class="max-h-[50vh] overflow-hidden flex items-center justify-center bg-slate-900 rounded-xl">
            <img id="image-to-crop" src="" alt="Crop" class="max-h-[45vh]">
        </div>

        <button type="button"
                id="btn-crop-save"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white font-bold py-2 rounded-xl text-xs shadow-xs transition-all">
            Simpan ✨
        </button>
    </div>
</div>

<?php
function renderPostinganList($conn, $my_id, $my_foto, $current_tab, $mode = 'feed') {

    $where_clause = "";
    $detail_id = isset($_GET['detail']) ? (int)$_GET['detail'] : 0;

    if ($mode === 'my_posts') {
        $where_clause = ($detail_id > 0)
            ? "WHERE p.user_id = $my_id AND p.id = $detail_id"
            : "WHERE p.user_id = $my_id";

    } elseif ($mode === 'saved') {
        $where_clause = "JOIN forum_bookmarks bm ON p.id = bm.post_id WHERE bm.user_id = $my_id";
    }

    $query_posts = @mysqli_query($conn, "
        SELECT DISTINCT p.*,
               COALESCE(u.foto, u.foto_profil, u2.foto, u2.foto_profil) AS user_foto_final,
               COALESCE(NULLIF(u.nama, ''), NULLIF(u2.nama, ''), p.penulis) AS real_penulis
        FROM forum_postingan p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN users u2 ON LOWER(p.penulis) = LOWER(u2.nama)
        $where_clause
        ORDER BY p.tanggal DESC
    ");

    if (!$query_posts) {
        if ($mode === 'saved') {
            $query_posts = @mysqli_query(
                $conn,
                "SELECT p.* FROM forum_postingan p
                 INNER JOIN forum_bookmarks bm ON p.id = bm.post_id
                 WHERE bm.user_id = $my_id
                 ORDER BY p.tanggal DESC"
            );

        } elseif ($mode === 'my_posts') {
            $query_posts = @mysqli_query(
                $conn,
                "SELECT * FROM forum_postingan
                 WHERE user_id = $my_id
                 ORDER BY tanggal DESC"
            );

        } else {
            $query_posts = @mysqli_query(
                $conn,
                "SELECT * FROM forum_postingan
                 ORDER BY tanggal DESC"
            );
        }
    }

    if ($query_posts && mysqli_num_rows($query_posts) > 0):
        while ($post = mysqli_fetch_assoc($query_posts)):

            $post_id = $post['id'];
            $author_id = isset($post['user_id']) ? (int)$post['user_id'] : 0;

            $author_nama = isset($post['real_penulis']) && !empty($post['real_penulis'])
                ? $post['real_penulis']
                : $post['penulis'];

            $author_foto = isset($post['user_foto_final'])
                ? $post['user_foto_final']
                : '';

            if (empty($author_foto) && ($author_id == $my_id || $author_nama === $GLOBALS['my_nama'])) {
                $author_foto = $my_foto;
            }

            @mysqli_query(
                $conn,
                "INSERT IGNORE INTO forum_views (post_id, user_id)
                 VALUES ($post_id, $my_id)"
            );

            $q_views = @mysqli_query(
                $conn,
                "SELECT COUNT(*) AS total FROM forum_views WHERE post_id = $post_id"
            );

            $view_count = $q_views
                ? mysqli_fetch_assoc($q_views)['total']
                : 0;

            $q_likes = @mysqli_query(
                $conn,
                "SELECT COUNT(*) AS total FROM forum_likes WHERE post_id = $post_id"
            );

            $like_count = $q_likes
                ? mysqli_fetch_assoc($q_likes)['total']
                : 0;

            $q_my_like = @mysqli_query(
                $conn,
                "SELECT id FROM forum_likes
                 WHERE post_id = $post_id AND user_id = $my_id"
            );

            $is_liked = ($q_my_like && mysqli_num_rows($q_my_like) > 0);

            $q_bm = @mysqli_query(
                $conn,
                "SELECT COUNT(*) AS total FROM forum_bookmarks WHERE post_id = $post_id"
            );

            $bm_count = $q_bm
                ? mysqli_fetch_assoc($q_bm)['total']
                : 0;

            $q_my_bm = @mysqli_query(
                $conn,
                "SELECT id FROM forum_bookmarks
                 WHERE post_id = $post_id AND user_id = $my_id"
            );

            $is_bookmarked = ($q_my_bm && mysqli_num_rows($q_my_bm) > 0);

            $photos = [];

            $selected_photo = (
                $mode === 'my_posts' &&
                $detail_id > 0 &&
                isset($_GET['foto'])
            ) ? basename($_GET['foto']) : '';

            if ($selected_photo !== '') {
                $safe_selected_photo = mysqli_real_escape_string($conn, $selected_photo);

                $q_photos = @mysqli_query(
                    $conn,
                    "SELECT nama_file FROM forum_postingan_foto
                     WHERE post_id = $post_id
                     AND nama_file = '$safe_selected_photo'
                     LIMIT 1"
                );

            } else {
                $q_photos = @mysqli_query(
                    $conn,
                    "SELECT nama_file FROM forum_postingan_foto
                     WHERE post_id = $post_id
                     ORDER BY id ASC"
                );
            }

            if ($q_photos && mysqli_num_rows($q_photos) > 0) {
                while ($p_row = mysqli_fetch_assoc($q_photos)) {
                    $photos[] = $p_row['nama_file'];
                }

            } elseif (!empty($post['gambar'])) {
                $photos[] = $post['gambar'];
            }

            $photo_count = count($photos);
?>

<div id="post-<?= $post_id; ?>" class="bg-white border border-pink-100/85 rounded-3xl p-4 shadow-xs space-y-3 transition-all mb-4">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <?= renderAvatarModern($author_nama, $author_foto, 'w-9 h-9'); ?>

            <div>
                <h3 class="font-bold text-xs text-slate-800 leading-tight">
                    <?= htmlspecialchars($author_nama); ?>
                </h3>

                <p class="text-[9px] text-pink-400 font-semibold">
                    Cerita Puan
                </p>
            </div>
        </div>

        <?php if ($author_id != $my_id && $author_id > 0): ?>
            <a href="forum.php?tab=chat&to=<?= $author_id; ?>"
               class="bg-pink-50 hover:bg-pink-500 text-pink-500 hover:text-white px-2.5 py-1 rounded-xl text-[11px] font-bold transition-all flex items-center gap-1 border border-pink-100">
                <i data-lucide="message-circle" class="w-3 h-3"></i>
                <span>Pesan</span>
            </a>
        <?php else: ?>
            <span class="text-[9px] bg-pink-50/60 text-pink-400 font-semibold px-2 py-0.5 rounded-md">
                Unggahan Saya
            </span>
        <?php endif; ?>
    </div>

    <div class="space-y-1.5">
        <h4 class="font-bold text-xs md:text-sm text-slate-800 font-cute">
            <?= htmlspecialchars($post['judul']); ?>
        </h4>

        <?php if (!empty($post['isi'])): ?>
            <div class="text-xs text-slate-600 leading-relaxed font-medium">
                <?= nl2br(htmlspecialchars($post['isi'])); ?>
            </div>
        <?php endif; ?>

        <?php if ($photo_count > 0): ?>
            <div class="pt-1 relative group/slider">

                <div id="slider-container-<?= $post_id; ?>"
                     class="flex overflow-x-auto snap-x snap-mandatory hide-scroll rounded-2xl border border-pink-100 aspect-square bg-pink-50/20 relative">

                    <?php foreach ($photos as $idx => $ph): ?>
                        <div class="w-full flex-shrink-0 snap-center relative aspect-square">
                            <img src="uploads/<?= htmlspecialchars($ph); ?>"
                                 alt="Foto Postingan"
                                 class="w-full h-full object-cover">

                            <div class="absolute bottom-2 right-2 bg-black/50 backdrop-blur-xs text-white text-[9px] px-2 py-0.5 rounded-full font-bold">
                                <?= ($idx + 1); ?> / <?= $photo_count; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>

                <?php if ($photo_count > 1): ?>
                    <button type="button"
                            onclick="scrollSlider('slider-container-<?= $post_id; ?>', 'prev')"
                            class="absolute left-2 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-opacity">
                        <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                    </button>

                    <button type="button"
                            onclick="scrollSlider('slider-container-<?= $post_id; ?>', 'next')"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-opacity">
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </button>
                <?php endif; ?>

            </div>
        <?php endif; ?>
    </div>

    <div class="border-t border-pink-50 pt-2.5 space-y-2">

        <div class="flex items-center justify-between text-[10px] text-slate-400 font-medium px-0.5">
            <span class="flex items-center gap-1 text-pink-400 font-latin italic">
                <i data-lucide="clock" class="w-3 h-3"></i>
                <?= date('d M Y, H:i', strtotime($post['tanggal'])); ?>
            </span>

            <span class="flex items-center gap-1 text-slate-500 font-bold bg-pink-50/60 px-2 py-0.5 rounded-full border border-pink-100">
                <i data-lucide="eye" class="w-3 h-3 text-pink-400"></i>
                <?= $view_count; ?> Dilihat Umum
            </span>
        </div>

        <div class="flex items-center gap-2 pt-0.5">

            <button type="button"
                    data-toggle-action="like"
                    data-post-id="<?= (int)$post_id; ?>"
                    aria-pressed="<?= $is_liked ? 'true' : 'false'; ?>"
                    class="js-toggle-action flex items-center gap-1.5 text-[11px] font-bold transition-all px-3 py-1.5 rounded-xl border <?= $is_liked ? 'bg-pink-50 text-pink-600 border-pink-300 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-100 hover:border-pink-200'; ?>">

                <i data-lucide="heart"
                   class="w-3.5 h-3.5 <?= $is_liked ? 'fill-pink-500 text-pink-500' : 'text-pink-400'; ?>"></i>

                <span class="js-action-label">
                    <?= (int)$like_count; ?> Menyukai
                </span>
            </button>

            <button type="button"
                    data-toggle-action="bookmark"
                    data-post-id="<?= (int)$post_id; ?>"
                    aria-pressed="<?= $is_bookmarked ? 'true' : 'false'; ?>"
                    class="js-toggle-action flex items-center gap-1.5 text-[11px] font-bold transition-all px-3 py-1.5 rounded-xl border <?= $is_bookmarked ? 'bg-amber-50 text-amber-600 border-amber-300 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-100 hover:border-pink-200'; ?>">

                <i data-lucide="bookmark"
                   class="w-3.5 h-3.5 <?= $is_bookmarked ? 'fill-amber-400 text-amber-500' : 'text-pink-400'; ?>"></i>

                <span class="js-action-label">
                    <?= $is_bookmarked ? 'Tersimpan' : 'Simpan'; ?>
                </span>
            </button>

        </div>

        <div class="bg-purple-50/70 border border-purple-100 rounded-xl px-3 py-2.5 text-[10px] text-purple-600 leading-relaxed">
            <div class="flex items-center gap-1.5 font-bold mb-1">
                <i data-lucide="lock-keyhole" class="w-3.5 h-3.5"></i>
                Komentar Privat
            </div>
            Pesan yang kamu kirim hanya akan diterima oleh pemilik postingan melalui Pesan Privat dan tidak ditampilkan secara umum di bawah postingan.
        </div>

        <form action="forum.php?tab=<?= htmlspecialchars($current_tab); ?>"
              method="POST"
              class="flex gap-1.5 pt-0.5">

            <input type="hidden" name="post_id" value="<?= $post_id; ?>">
            <input type="hidden" name="redirect_tab" value="<?= htmlspecialchars($current_tab); ?>">

            <input type="text"
                   name="isi_komentar"
                   required
                   autocomplete="off"
                   placeholder="Tulis komentar..."
                   class="flex-1 bg-pink-50/40 border border-pink-100 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:border-pink-300 focus:bg-white transition-all">

            <button type="submit"
                    name="komentar_btn"
                    class="bg-pink-500 hover:bg-pink-600 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition-all">
                Balas
            </button>
        </form>

    </div>
</div>

<?php
        endwhile;
    else:
?>

<div class="bg-white border border-pink-100 rounded-3xl p-10 text-center text-slate-400 space-y-2 shadow-xs">
    <div class="text-3xl">🌸</div>
    <h3 class="font-bold text-xs text-slate-600 font-cute">
        Belum Ada Cerita
    </h3>
</div>

<?php
    endif;
}
?>

<div id="section-feed"
     class="tab-content <?= ($active_tab === 'feed' || $active_tab === '') ? '' : 'hidden'; ?> space-y-3">

    <div class="flex items-center justify-between px-1">
        <div>
            <h2 class="font-latin italic font-semibold text-sm md:text-base text-slate-800">
                Eksplorasi Cerita ✨
            </h2>

            <p class="text-[10px] text-slate-400">
                Inspirasi & dukungan hangat dari sesama Puan
            </p>
        </div>

        <span class="text-[9px] bg-pink-100/80 text-pink-600 font-bold px-2.5 py-0.5 rounded-full border border-pink-200 font-latin italic">
            Live Feed
        </span>
    </div>

    <?php renderPostinganList($conn, $my_id, $my_foto, 'feed', 'feed'); ?>

</div>

<div id="section-my-posts"
     class="tab-content <?= ($active_tab === 'my_posts') ? '' : 'hidden'; ?> space-y-3">

    <?php
    $detail_gallery = isset($_GET['detail']) ? (int)$_GET['detail'] : 0;

    if ($detail_gallery > 0):
    ?>

        <div class="flex items-center gap-2 mb-3">
            <a href="forum.php?tab=my_posts"
               class="w-9 h-9 rounded-full bg-white border border-pink-100 flex items-center justify-center text-pink-500 hover:bg-pink-50">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>

            <div>
                <h2 class="font-bold text-sm text-slate-800">Detail Postingan</h2>
                <p class="text-[10px] text-slate-400">Galeri Saya</p>
            </div>
        </div>

        <?php renderPostinganList($conn, $my_id, $my_foto, 'my_posts', 'my_posts'); ?>

    <?php else:

        $q_gallery_count = mysqli_query(
            $conn,
            "SELECT COUNT(*) AS total FROM forum_postingan WHERE user_id = $my_id"
        );

        $gallery_count = $q_gallery_count
            ? (int)mysqli_fetch_assoc($q_gallery_count)['total']
            : 0;

        $q_gallery = mysqli_query($conn, "
            SELECT p.id, p.judul, p.gambar,
                   (
                       SELECT f.nama_file
                       FROM forum_postingan_foto f
                       WHERE f.post_id = p.id
                       ORDER BY f.id ASC
                       LIMIT 1
                   ) AS foto_grid
            FROM forum_postingan p
            WHERE p.user_id = $my_id
            ORDER BY p.tanggal DESC
        ");
    ?>

        <section class="bg-white border border-pink-100 rounded-3xl p-4 shadow-xs">
            <div class="flex items-center gap-4">
                <?= renderAvatarModern($my_nama, $my_foto, 'w-16 h-16'); ?>

                <div class="flex-1">
                    <h2 class="font-bold text-sm text-slate-800">
                        <?= htmlspecialchars($my_nama); ?>
                    </h2>

                    <div class="flex items-center gap-5 mt-2 text-center">
                        <div>
                            <p class="font-bold text-sm text-slate-800">
                                <?= $gallery_count; ?>
                            </p>
                            <p class="text-[10px] text-slate-400">Postingan</p>
                        </div>

                        <div>
                            <p class="font-bold text-sm text-slate-800">MindHer</p>
                            <p class="text-[10px] text-slate-400">Safe Space</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-[11px] text-slate-500 mt-3">
                Ruang kecil untuk menyimpan cerita dan momenmu, Puan. 🌷
            </p>
        </section>

        <section class="bg-white border border-pink-100 rounded-3xl p-3 shadow-xs">
            <div class="flex items-center justify-between px-1 mb-3">
                <h3 class="font-cute font-bold text-xs text-slate-700">
                    Galeri Foto
                </h3>

                <span class="text-[10px] text-pink-400">
                    <?= $gallery_count; ?> unggahan
                </span>
            </div>

            <?php if ($q_gallery && mysqli_num_rows($q_gallery) > 0): ?>

                <div class="grid grid-cols-3 gap-1.5">

                    <?php while ($gallery_item = mysqli_fetch_assoc($q_gallery)):

                        $grid_photo = !empty($gallery_item['foto_grid'])
                            ? $gallery_item['foto_grid']
                            : $gallery_item['gambar'];

                    ?>

                        <a href="forum.php?tab=my_posts&detail=<?= (int)$gallery_item['id']; ?>&foto=<?= urlencode($grid_photo); ?>"
                           class="relative block aspect-square overflow-hidden rounded-lg bg-pink-50 group"
                           aria-label="Lihat detail <?= htmlspecialchars($gallery_item['judul'], ENT_QUOTES); ?>">

                            <?php if (!empty($grid_photo)): ?>

                                <img src="uploads/<?= htmlspecialchars($grid_photo); ?>"
                                     alt="Foto galeri"
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

                            <?php else: ?>

                                <div class="w-full h-full flex items-center justify-center p-2 bg-gradient-to-br from-pink-100 to-purple-100 text-center">
                                    <span class="text-[10px] font-bold text-pink-600 line-clamp-4">
                                        <?= htmlspecialchars($gallery_item['judul']); ?>
                                    </span>
                                </div>

                            <?php endif; ?>

                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition-colors flex items-center justify-center">
                                <i data-lucide="zoom-in" class="w-6 h-6 text-white opacity-0 group-hover:opacity-100"></i>
                            </div>

                        </a>

                    <?php endwhile; ?>

                </div>

            <?php else: ?>

                <div class="py-10 text-center text-slate-400">
                    <i data-lucide="image" class="w-8 h-8 mx-auto mb-2 text-pink-300"></i>

                    <p class="text-xs font-semibold">
                        Galeri kamu masih kosong.
                    </p>

                    <p class="text-[10px] mt-1">
                        Unggah cerita pertamamu untuk mengisi galeri.
                    </p>
                </div>

            <?php endif; ?>
        </section>

    <?php endif; ?>

</div>

<div id="section-saved"
     class="tab-content <?= ($active_tab === 'saved') ? '' : 'hidden'; ?> space-y-3">

    <div class="flex items-center justify-between px-1">
        <div>
            <h2 class="font-latin italic font-semibold text-sm md:text-base text-slate-800">
                Tersimpan Pribadi 🔖
            </h2>

            <p class="text-[10px] text-slate-400">
                Kumpulan cerita inspiratif yang kamu simpan sendiri
            </p>
        </div>

        <span class="text-[9px] bg-pink-100/80 text-pink-600 font-bold px-2.5 py-0.5 rounded-full border border-pink-200 font-latin italic">
            Bookmark
        </span>
    </div>

    <?php renderPostinganList($conn, $my_id, $my_foto, 'saved', 'saved'); ?>

</div>

<div id="section-chat"
     class="tab-content <?= ($active_tab === 'chat') ? '' : 'hidden'; ?> h-[75vh] flex flex-col">

    <?php
    $target_user = null;
    $reply_context = null;

    if ($target_id > 0) {
        $q_t = @mysqli_query(
            $conn,
            "SELECT id, nama FROM users WHERE id = $target_id LIMIT 1"
        );

        if ($q_t && mysqli_num_rows($q_t) > 0) {
            $u_fetch = mysqli_fetch_assoc($q_t);

            $target_user = [
                'nama' => !empty($u_fetch['nama']) ? $u_fetch['nama'] : 'Puan'
            ];
        } else {
            $target_id = 0;
        }
    }

    // Ambil komentar yang sedang dibalas, jika halaman dibuka dari tombol balas komentar.
    if ($target_id > 0 && $reply_comment_id > 0) {
        $q_reply_context = @mysqli_query(
            $conn,
            "SELECT id, user_id, penulis, komentar
             FROM forum_komentar
             WHERE id = $reply_comment_id
               AND user_id = $target_id
             LIMIT 1"
        );

        if ($q_reply_context && mysqli_num_rows($q_reply_context) > 0) {
            $reply_context = mysqli_fetch_assoc($q_reply_context);
        } else {
            $reply_comment_id = 0;
        }
    }
    ?>

    <?php if ($target_id > 0 && $target_user): ?>

        <div class="bg-white border border-pink-100 rounded-3xl p-4 flex-1 flex flex-col shadow-xs overflow-hidden">

            <div class="flex items-center gap-2.5 border-b border-pink-50 pb-2.5 mb-3">
                <a href="forum.php?tab=chat"
                   class="w-8 h-8 rounded-xl bg-pink-50 text-pink-500 flex items-center justify-center border border-pink-100 hover:bg-pink-100"
                   title="Kembali ke daftar pesan">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                </a>

                <div class="w-8 h-8 rounded-xl bg-pink-100 text-pink-500 font-bold flex items-center justify-center font-cute text-xs border border-pink-200">
                    🌸
                </div>

                <div class="min-w-0">
                    <h3 class="font-bold text-xs text-slate-800">
                        <?= htmlspecialchars($target_user['nama'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>
                    <p class="text-[9px] text-pink-400 font-medium">
                        Obrolan Privat Aman 💗
                    </p>
                </div>
            </div>

            <div id="chat-messages" class="flex-1 overflow-y-auto custom-scroll space-y-2.5 pr-1 flex flex-col">

                <?php
                $q_chat = @mysqli_query(
                    $conn,
                    "SELECT m.*, k.komentar AS reply_text, p.judul AS post_judul, p.isi AS post_isi
                     FROM forum_pesan m
                     LEFT JOIN forum_komentar k ON k.id = m.reply_comment_id
                     LEFT JOIN forum_postingan p ON p.id = m.post_id
                     WHERE (m.pengirim_id = $my_id AND m.penerima_id = $target_id)
                        OR (m.pengirim_id = $target_id AND m.penerima_id = $my_id)
                     ORDER BY m.tanggal ASC, m.id ASC"
                );

                if ($q_chat && mysqli_num_rows($q_chat) > 0):
                    while ($ch = mysqli_fetch_assoc($q_chat)):
                        $is_me = ((int)$ch['pengirim_id'] === (int)$my_id);
                ?>

                    <div class="flex flex-col <?= $is_me ? 'items-end' : 'items-start'; ?>">
                        <?php if (!empty($ch['post_id'])): ?>
                            <div class="max-w-[80%] mb-1 px-2.5 py-1.5 rounded-xl bg-purple-50 border border-purple-100 text-[9px] text-slate-500">
                                <span class="font-bold text-purple-500 block mb-0.5">Komentar pada postingan</span>
                                <span class="font-semibold"><?= htmlspecialchars($ch['post_judul'] ?? 'Postingan forum', ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php if (!empty($ch['post_isi'])): ?><span class="block line-clamp-2 mt-0.5"><?= htmlspecialchars($ch['post_isi'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($ch['reply_text'])): ?>
                            <div class="max-w-[80%] mb-1 px-2.5 py-1.5 rounded-xl bg-purple-50 border border-purple-100 text-[9px] text-slate-500">
                                <span class="font-bold text-purple-500 block mb-0.5">Membalas komentar</span>
                                <span class="line-clamp-2"><?= htmlspecialchars($ch['reply_text'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="max-w-[80%] px-3 py-2 rounded-2xl text-xs font-medium <?= $is_me ? 'bg-pink-500 text-white rounded-br-xs' : 'bg-pink-50 text-slate-700 rounded-bl-xs border border-pink-100'; ?>">
                            <?= nl2br(htmlspecialchars($ch['pesan'], ENT_QUOTES, 'UTF-8')); ?>
                        </div>

                        <span class="text-[8px] text-slate-400 mt-0.5 px-1">
                            <?= !empty($ch['tanggal']) ? date('d M, H:i', strtotime($ch['tanggal'])) : ''; ?>
                        </span>
                    </div>

                <?php
                    endwhile;
                else:
                ?>
                    <div class="flex-1 flex flex-col items-center justify-center text-center text-slate-400 p-6">
                        <div class="text-2xl mb-2">💌</div>
                        <p class="text-xs">
                            Belum ada percakapan. Mulai obrolan hangat sekarang.
                        </p>
                    </div>
                <?php endif; ?>

            </div>

            <?php if ($reply_context): ?>
                <div class="mt-2 p-2.5 rounded-xl bg-purple-50 border border-purple-100">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-purple-600">Membalas komentar</p>
                        <a href="forum.php?tab=chat&to=<?= $target_id; ?>"
                           class="text-[9px] text-slate-400 hover:text-pink-500">Batal</a>
                    </div>
                    <p class="text-[10px] text-slate-600 mt-1 line-clamp-2">
                        <?= nl2br(htmlspecialchars($reply_context['komentar'], ENT_QUOTES, 'UTF-8')); ?>
                    </p>
                </div>
            <?php endif; ?>

            <form action="forum.php?tab=chat&to=<?= $target_id; ?>#section-chat"
                  method="POST"
                  class="mt-2.5 flex gap-1.5 pt-2 border-t border-pink-50">

                <input type="hidden" name="penerima_id" value="<?= $target_id; ?>">
                <?php if ($reply_context): ?>
                    <input type="hidden" name="reply_comment_id" value="<?= (int)$reply_context['id']; ?>">
                <?php endif; ?>

                <input type="text"
                       name="pesan"
                       required
                       maxlength="5000"
                       autocomplete="off"
                       placeholder="<?= $reply_context ? 'Tulis balasan untuk komentar...' : 'Tulis pesan...'; ?>"
                       class="flex-1 min-w-0 bg-pink-50/40 border border-pink-100 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-pink-300 focus:bg-white transition-all">

                <button type="submit"
                        name="kirim_pesan"
                        class="bg-pink-500 hover:bg-pink-600 text-white font-bold px-3.5 py-2 rounded-xl text-xs transition-all shadow-xs">
                    Kirim
                </button>
            </form>

        </div>

    <?php else: ?>

        <div class="bg-white border border-pink-100 rounded-3xl p-4 flex-1 flex flex-col shadow-xs overflow-hidden">
            <div class="flex items-center justify-between border-b border-pink-50 pb-3 mb-3">
                <div>
                    <h3 class="font-bold text-sm text-slate-800 font-cute">Pesan Privat 💌</h3>
                    <p class="text-[10px] text-slate-400 mt-0.5">Percakapan dengan sesama Puan</p>
                </div>
                <span class="text-[9px] bg-pink-50 text-pink-500 px-2 py-1 rounded-full font-bold">MindHer</span>
            </div>

            <div class="flex-1 overflow-y-auto custom-scroll space-y-2">
                <?php
                $q_daftar_chat = @mysqli_query(
                    $conn,
                    "SELECT
                        u.id,
                        COALESCE(NULLIF(u.nama, ''), 'Puan') AS nama_tujuan,
                        (
                            SELECT m.pesan
                            FROM forum_pesan m
                            WHERE (m.pengirim_id = u.id AND m.penerima_id = $my_id)
                               OR (m.pengirim_id = $my_id AND m.penerima_id = u.id)
                            ORDER BY m.tanggal DESC, m.id DESC
                            LIMIT 1
                        ) AS pesan_terakhir,
                        (
                            SELECT MAX(m.tanggal)
                            FROM forum_pesan m
                            WHERE (m.pengirim_id = u.id AND m.penerima_id = $my_id)
                               OR (m.pengirim_id = $my_id AND m.penerima_id = u.id)
                        ) AS waktu_terakhir,
                        (
                            SELECT COUNT(*)
                            FROM forum_pesan m
                            WHERE m.pengirim_id = u.id
                              AND m.penerima_id = $my_id
                              AND m.dibaca = 0
                        ) AS pesan_belum_dibaca
                     FROM users u
                     WHERE u.id <> $my_id
                       AND EXISTS (
                            SELECT 1
                            FROM forum_pesan m
                            WHERE (m.pengirim_id = u.id AND m.penerima_id = $my_id)
                               OR (m.pengirim_id = $my_id AND m.penerima_id = u.id)
                       )
                     ORDER BY waktu_terakhir DESC"
                );

                if ($q_daftar_chat && mysqli_num_rows($q_daftar_chat) > 0):
                    while ($kontak = mysqli_fetch_assoc($q_daftar_chat)):
                ?>
                    <a href="forum.php?tab=chat&to=<?= (int)$kontak['id']; ?>"
                       class="flex items-center gap-3 p-3 rounded-2xl border border-pink-50 hover:bg-pink-50/70 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-pink-200 to-pink-100 text-pink-600 font-bold flex items-center justify-center flex-shrink-0">
                            <?= htmlspecialchars(strtoupper(substr($kontak['nama_tujuan'], 0, 1)), ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-800">
                                <?= htmlspecialchars($kontak['nama_tujuan'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            <p class="text-[10px] text-slate-400 truncate mt-0.5">
                                <?= htmlspecialchars($kontak['pesan_terakhir'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1 flex-shrink-0">
                            <span class="text-[9px] text-slate-400">
                                <?= !empty($kontak['waktu_terakhir']) ? date('d/m H:i', strtotime($kontak['waktu_terakhir'])) : ''; ?>
                            </span>
                            <?php if ((int)($kontak['pesan_belum_dibaca'] ?? 0) > 0): ?>
                                <span class="min-w-[18px] h-[18px] px-1 rounded-full bg-pink-500 text-white text-[9px] font-bold flex items-center justify-center shadow-sm">
                                    <?= (int)$kontak['pesan_belum_dibaca'] > 99 ? '99+' : (int)$kontak['pesan_belum_dibaca']; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php
                    endwhile;
                else:
                ?>
                    <div class="h-full flex flex-col items-center justify-center text-center text-slate-400 p-6">
                        <div class="text-3xl mb-2">🌿</div>
                        <h3 class="font-bold text-xs text-slate-700 mb-1 font-cute">
                            Belum Ada Obrolan
                        </h3>
                        <p class="text-[10px] leading-relaxed">
                            Pilih tombol <b class="text-pink-500">Pesan</b> pada cerita Puan di Jelajahi atau tombol <b class="text-pink-500">Balas melalui Pesan</b> di komentar.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <?php endif; ?>

</div>

</main>

<nav class="fixed bottom-4 left-1/2 -translate-x-1/2 w-[94%] max-w-md bg-white/90 backdrop-blur-md border border-pink-100 p-1.5 rounded-full shadow-[0_8px_25px_rgba(244,114,182,0.12)] z-40">

    <div class="grid grid-cols-5 gap-0.5">

        <a href="forum.php?tab=create"
           class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-full transition-all duration-300 <?= ($active_tab === 'create') ? 'bg-gradient-to-r from-pink-400 to-pink-500 text-white font-bold shadow-xs scale-102' : 'text-slate-400 hover:text-pink-500 hover:bg-pink-50/50'; ?>">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
            <span class="text-[9px] font-cute tracking-tight mt-0.5">Unggah</span>
        </a>

        <a href="forum.php?tab=feed"
           class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-full transition-all duration-300 <?= ($active_tab === 'feed' || $active_tab === '') ? 'bg-gradient-to-r from-pink-400 to-pink-500 text-white font-bold shadow-xs scale-102' : 'text-slate-400 hover:text-pink-500 hover:bg-pink-50/50'; ?>">
            <i data-lucide="compass" class="w-3.5 h-3.5"></i>
            <span class="text-[9px] font-cute tracking-tight mt-0.5">Jelajahi</span>
        </a>

        <a href="forum.php?tab=my_posts"
           class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-full transition-all duration-300 <?= ($active_tab === 'my_posts') ? 'bg-gradient-to-r from-pink-400 to-pink-500 text-white font-bold shadow-xs scale-102' : 'text-slate-400 hover:text-pink-500 hover:bg-pink-50/50'; ?>">
            <i data-lucide="grid" class="w-3.5 h-3.5"></i>
            <span class="text-[9px] font-cute tracking-tight mt-0.5">Galeri</span>
        </a>

        <a href="forum.php?tab=saved"
           class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-full transition-all duration-300 <?= ($active_tab === 'saved') ? 'bg-gradient-to-r from-pink-400 to-pink-500 text-white font-bold shadow-xs scale-102' : 'text-slate-400 hover:text-pink-500 hover:bg-pink-50/50'; ?>">
            <i data-lucide="bookmark" class="w-3.5 h-3.5"></i>
            <span class="text-[9px] font-cute tracking-tight mt-0.5">Tersimpan</span>
        </a>

        <a href="forum.php?tab=chat"
           class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-full transition-all duration-300 <?= ($active_tab === 'chat') ? 'bg-gradient-to-r from-pink-400 to-pink-500 text-white font-bold shadow-xs scale-102' : 'text-slate-400 hover:text-pink-500 hover:bg-pink-50/50'; ?>">
            <span class="relative inline-flex">
                <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                <?php if ($total_pesan_belum_dibaca > 0): ?>
                    <span class="absolute -top-2 -right-3 min-w-[15px] h-[15px] px-1 rounded-full bg-pink-500 text-white text-[8px] font-bold flex items-center justify-center border border-white shadow-sm">
                        <?= $total_pesan_belum_dibaca > 99 ? '99+' : $total_pesan_belum_dibaca; ?>
                    </span>
                <?php endif; ?>
            </span>
            <span class="text-[9px] font-cute tracking-tight mt-0.5">Pesan</span>
        </a>

    </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function() {

    lucide.createIcons();

    // Pertahankan posisi pengguna di area percakapan setelah mengirim pesan.
    // Pesan terbaru tetap terlihat di bagian paling bawah seperti aplikasi chat.
    const chatMessages = document.getElementById('chat-messages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    /* =====================================================
       JAVASCRIPT NOTIFIKASI
    ===================================================== */

    const notificationToggle = document.getElementById('notification-toggle');
    const notificationPanel = document.getElementById('notification-panel');
    const notificationBadge = document.getElementById('notification-badge');

    let notificationMarked = false;

    if (notificationToggle && notificationPanel) {

        notificationToggle.addEventListener('click', async function(event) {
            event.stopPropagation();

            const isOpening = !notificationPanel.classList.contains('show');

            notificationPanel.classList.toggle('show', isOpening);
            notificationToggle.setAttribute('aria-expanded', isOpening ? 'true' : 'false');

            if (isOpening && notificationBadge && !notificationMarked) {

                try {
                    const body = new URLSearchParams();
                    body.append('ajax_mark_notifications', '1');

                    const response = await fetch('forum.php?tab=<?= htmlspecialchars($active_tab, ENT_QUOTES, 'UTF-8'); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: body.toString()
                    });

                    const result = await response.json();

                    if (result.success) {
                        notificationMarked = true;

                        notificationBadge.classList.add('hidden');
                        notificationBadge.textContent = '0';

                        document.querySelectorAll('.notification-unread-dot').forEach(function(dot) {
                            dot.remove();
                        });

                        document.querySelectorAll('.notification-item').forEach(function(item) {
                            item.classList.remove('bg-pink-50/60');
                            item.classList.add('bg-white');
                        });
                    }

                } catch (error) {
                    console.error('Gagal memperbarui notifikasi:', error);
                }
            }
        });

        notificationPanel.addEventListener('click', function(event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function(event) {
            if (
                !notificationPanel.contains(event.target) &&
                !notificationToggle.contains(event.target)
            ) {
                notificationPanel.classList.remove('show');
                notificationToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* =====================================================
       AJAX LIKE DAN SIMPAN
    ===================================================== */

    document.addEventListener('click', async function(event) {

        const button = event.target.closest('.js-toggle-action');

        if (!button || button.disabled) return;

        event.preventDefault();

        const action = button.dataset.toggleAction;
        const postId = button.dataset.postId;

        if (!action || !postId) return;

        button.disabled = true;
        button.classList.add('opacity-60');

        try {
            const body = new URLSearchParams();

            body.append('ajax_toggle', '1');
            body.append('action', action);
            body.append('post_id', postId);

            const response = await fetch(
                'forum.php?tab=<?= htmlspecialchars($active_tab, ENT_QUOTES, 'UTF-8'); ?>',
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: body.toString()
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                alert(result.message || 'Perubahan belum berhasil disimpan.');
                return;
            }

            const active = Boolean(result.active);

            button.setAttribute('aria-pressed', active ? 'true' : 'false');

            const icon = button.querySelector('svg');
            const label = button.querySelector('.js-action-label');

            if (action === 'like') {

                button.classList.toggle('bg-pink-50', active);
                button.classList.toggle('text-pink-600', active);
                button.classList.toggle('border-pink-300', active);
                button.classList.toggle('shadow-xs', active);

                button.classList.toggle('bg-slate-50', !active);
                button.classList.toggle('text-slate-600', !active);
                button.classList.toggle('border-slate-100', !active);

                if (icon) {
                    icon.setAttribute('fill', active ? 'currentColor' : 'none');
                    icon.classList.toggle('text-pink-500', active);
                    icon.classList.toggle('text-pink-400', !active);
                }

                if (label) {
                    label.textContent = result.count + ' Menyukai';
                }

            } else if (action === 'bookmark') {

                button.classList.toggle('bg-amber-50', active);
                button.classList.toggle('text-amber-600', active);
                button.classList.toggle('border-amber-300', active);
                button.classList.toggle('shadow-xs', active);

                button.classList.toggle('bg-slate-50', !active);
                button.classList.toggle('text-slate-600', !active);
                button.classList.toggle('border-slate-100', !active);

                if (icon) {
                    icon.setAttribute('fill', active ? 'currentColor' : 'none');
                    icon.classList.toggle('text-amber-500', active);
                    icon.classList.toggle('text-pink-400', !active);
                }

                if (label) {
                    label.textContent = active ? 'Tersimpan' : 'Simpan';
                }

                window.location.href = 'forum.php?tab=saved';
                return;
            }

        } catch (error) {
            console.error(error);
            alert('Tidak dapat menghubungi server. Periksa koneksi dan konfigurasi PHP/MySQL.');

        } finally {
            button.disabled = false;
            button.classList.remove('opacity-60');
        }
    });

    /* =====================================================
       PREVIEW DAN CROPPER FOTO
    ===================================================== */

    const inputFiles = document.getElementById('input-file-foto');
    const previewContainer = document.getElementById('preview-container');
    const cropperModal = document.getElementById('cropper-modal');
    const imageToCrop = document.getElementById('image-to-crop');
    const btnCloseModal = document.getElementById('btn-close-modal');
    const btnCropSave = document.getElementById('btn-crop-save');
    const formPosting = document.getElementById('form-posting');

    let selectedPhotos = [];
    let cropper = null;
    let currentEditIndex = null;

    if (inputFiles) {
        inputFiles.addEventListener('change', function(e) {

            const files = Array.from(e.target.files);

            if (files.length === 0) return;

            if (selectedPhotos.length + files.length > 10) {
                alert('Maksimal hanya dapat memilih 10 foto!');
                inputFiles.value = '';
                return;
            }

            files.forEach(function(file) {
                selectedPhotos.push({
                    file: file,
                    url: URL.createObjectURL(file)
                });
            });

            renderPreviews();
            inputFiles.value = '';
        });
    }

    function renderPreviews() {
        if (!previewContainer) return;

        previewContainer.innerHTML = '';

        selectedPhotos.forEach(function(item, index) {

            const div = document.createElement('div');

            div.className = 'relative w-16 h-16 rounded-xl overflow-hidden border border-pink-200 aspect-square bg-slate-100 group flex-shrink-0 cursor-pointer';

            div.innerHTML = `
                <img src="${item.url}" class="w-full h-full object-cover">

                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <span class="text-[8px] text-white font-bold bg-pink-500/80 px-1 py-0.5 rounded">
                        Crop ✏️
                    </span>
                </div>

                <button type="button"
                        data-index="${index}"
                        class="btn-remove-foto absolute top-1 right-1 bg-black/60 hover:bg-red-500 text-white w-4 h-4 rounded-full flex items-center justify-center text-[10px] leading-none transition-colors z-20">
                    &times;
                </button>
            `;

            div.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-remove-foto')) return;
                openCropperModal(index);
            });

            previewContainer.appendChild(div);
        });

        document.querySelectorAll('.btn-remove-foto').forEach(function(btn) {
            btn.addEventListener('click', function(e) {

                e.stopPropagation();

                const idx = parseInt(this.getAttribute('data-index'), 10);

                selectedPhotos.splice(idx, 1);
                renderPreviews();
            });
        });
    }

    function openCropperModal(index) {

        if (!imageToCrop || !cropperModal) return;

        currentEditIndex = index;

        const photoItem = selectedPhotos[index];

        imageToCrop.src = photoItem.url;
        cropperModal.classList.remove('hidden');

        if (cropper) {
            cropper.destroy();
        }

        cropper = new Cropper(imageToCrop, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1,
            responsive: true
        });
    }

    if (btnCloseModal) {
        btnCloseModal.addEventListener('click', function() {

            cropperModal.classList.add('hidden');

            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });
    }

    if (btnCropSave) {
        btnCropSave.addEventListener('click', function() {

            if (!cropper || currentEditIndex === null) return;

            cropper.getCroppedCanvas({
                width: 1080,
                height: 1080
            }).toBlob(function(blob) {

                if (!blob) {
                    alert('Foto gagal diproses. Silakan coba lagi.');
                    return;
                }

                const uniqueName = 'cropped_' + Date.now() + '.jpg';

                const croppedFile = new File(
                    [blob],
                    uniqueName,
                    { type: 'image/jpeg' }
                );

                selectedPhotos[currentEditIndex] = {
                    file: croppedFile,
                    url: URL.createObjectURL(blob)
                };

                renderPreviews();

                cropperModal.classList.add('hidden');
                cropper.destroy();
                cropper = null;

            }, 'image/jpeg', 0.90);
        });
    }

    if (formPosting) {
        formPosting.addEventListener('submit', function() {

            const dataTransfer = new DataTransfer();

            selectedPhotos.forEach(function(item) {
                dataTransfer.items.add(item.file);
            });

            inputFiles.files = dataTransfer.files;
        });
    }

});

function scrollSlider(containerId, direction) {
    const container = document.getElementById(containerId);

    if (container) {
        const scrollAmount = container.clientWidth;

        if (direction === 'next') {
            container.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        } else {
            container.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        }
    }
}
</script>

</body>
</html>