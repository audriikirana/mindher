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
}

if ($id_user <= 0) {
    header("Location: auth/login.php");
    exit();
}

// ==========================================
// 2. PASTIKAN REQUEST BERASAL DARI FORM
// ==========================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: edit_profil.php");
    exit();
}

// ==========================================
// 3. AMBIL DATA FORM
// ==========================================
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$bio = trim($_POST['bio'] ?? '');

if ($nama === '' || $email === '') {
    die("Nama dan email wajib diisi.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

// ==========================================
// 4. AMBIL DATA USER LAMA
// ==========================================
$stmt_lama = mysqli_prepare(
    $koneksi,
    "SELECT * FROM users WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt_lama, "i", $id_user);
mysqli_stmt_execute($stmt_lama);

$result_lama = mysqli_stmt_get_result($stmt_lama);
$data_lama = mysqli_fetch_assoc($result_lama);

if (!$data_lama) {
    die("Data pengguna tidak ditemukan.");
}

// ==========================================
// 5. DETEKSI KOLOM FOTO & BIO DATABASE
// ==========================================
$kolom_tersedia = [];
$cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM users");

if (!$cek_kolom) {
    die("Gagal memeriksa struktur tabel users.");
}

while ($kolom = mysqli_fetch_assoc($cek_kolom)) {
    $kolom_tersedia[] = $kolom['Field'];
}

// Cek apakah kolom 'bio' ada, jika tidak abaikan atau tangani
$ada_bio = in_array('bio', $kolom_tersedia, true);

// Deteksi kolom foto
$daftar_kolom_foto = ['foto', 'foto_profil', 'avatar', 'gambar', 'profile_pic'];
$kolom_foto_db = '';

foreach ($daftar_kolom_foto as $kolom) {
    if (in_array($kolom, $kolom_tersedia, true)) {
        if (!empty($data_lama[$kolom])) {
            $kolom_foto_db = $kolom;
            break;
        }
        if ($kolom_foto_db === '') {
            $kolom_foto_db = $kolom;
        }
    }
}

if ($kolom_foto_db === '') {
    die("Kolom foto belum tersedia di tabel users.");
}

$nama_foto_lama = $data_lama[$kolom_foto_db] ?? '';
$nama_foto = $nama_foto_lama;

// ==========================================
// 6. LOKASI FOLDER UPLOAD
// ==========================================
$folder_upload = __DIR__ . '/auth/uploads/';

if (!is_dir($folder_upload)) {
    if (!mkdir($folder_upload, 0755, true)) {
        die("Folder penyimpanan foto gagal dibuat.");
    }
}

$foto_baru_terunggah = false;
$lokasi_foto_baru = '';

// ==========================================
// 7. PROSES UPLOAD FOTO BARU
// ==========================================
if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    $error_upload = $_FILES['foto']['error'];

    if ($error_upload !== UPLOAD_ERR_OK) {
        die("Upload foto gagal. Silakan coba kembali.");
    }

    $file_tmp = $_FILES['foto']['tmp_name'];
    $file_size = $_FILES['foto']['size'];
    $file_name = $_FILES['foto']['name'];

    // PERBAIKAN: Validasi ukuran maksimal 2 MB (2 * 1024 * 1024)
    $maksimal_ukuran = 2 * 1024 * 1024;

    if ($file_size > $maksimal_ukuran) {
        die("Ukuran foto terlalu besar. Maksimal 2 MB.");
    }

    $ekstensi = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $ekstensi_diizinkan, true)) {
        die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);

    $mime_diizinkan = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp'
    ];

    if (!isset($mime_diizinkan[$ekstensi]) || $mime !== $mime_diizinkan[$ekstensi]) {
        die("Isi file tidak sesuai dengan format gambar.");
    }

    if (!is_uploaded_file($file_tmp)) {
        die("File upload tidak valid.");
    }

    try {
        $nama_foto_baru = 'user_' . $id_user . '_' . bin2hex(random_bytes(8)) . '.' . $ekstensi;
    } catch (Exception $e) {
        die("Gagal membuat nama file foto.");
    }

    $lokasi_foto_baru = $folder_upload . $nama_foto_baru;

    if (!move_uploaded_file($file_tmp, $lokasi_foto_baru)) {
        die("Foto gagal disimpan ke folder auth/uploads.");
    }

    $nama_foto = $nama_foto_baru;
    $foto_baru_terunggah = true;
}

// ==========================================
// 8. UPDATE DATA PROFIL KE DATABASE
// ==========================================
// Buat query dinamis berdasarkan ketersediaan kolom bio
if ($ada_bio) {
    $query_update = "UPDATE users SET nama = ?, email = ?, bio = ?, `$kolom_foto_db` = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt_update, "ssssi", $nama, $email, $bio, $nama_foto, $id_user);
} else {
    $query_update = "UPDATE users SET nama = ?, email = ?, `$kolom_foto_db` = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt_update, "sssi", $nama, $email, $nama_foto, $id_user);
}

if (!$stmt_update) {
    if ($foto_baru_terunggah && file_exists($lokasi_foto_baru)) {
        unlink($lokasi_foto_baru);
    }
    die("Gagal menyiapkan query update: " . mysqli_error($koneksi));
}

if (mysqli_stmt_execute($stmt_update)) {

    // Hapus foto lama jika ada foto baru yang berhasil disimpan
    if ($foto_baru_terunggah && !empty($nama_foto_lama)) {
        $foto_lama = basename(str_replace('\\', '/', $nama_foto_lama));
        $lokasi_foto_lama = $folder_upload . $foto_lama;

        if ($foto_lama !== $nama_foto && is_file($lokasi_foto_lama)) {
            unlink($lokasi_foto_lama);
        }
    }

    // Perbarui Session
    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;
    if ($ada_bio) {
        $_SESSION['bio'] = $bio;
    }
    $_SESSION[$kolom_foto_db] = $nama_foto;

    header("Location: edit_profil.php?status=sukses");
    exit();

} else {
    if ($foto_baru_terunggah && file_exists($lokasi_foto_baru)) {
        unlink($lokasi_foto_baru);
    }
    die("Gagal memperbarui profil: " . mysqli_stmt_error($stmt_update));
}
?>