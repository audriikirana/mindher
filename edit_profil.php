```php
<?php
session_start();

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
// 2. KONEKSI DATABASE
// ==========================================

include 'koneksi.php';

if (!$koneksi) {
    die("Koneksi database gagal.");
}

// ==========================================
// 3. AMBIL DATA USER
// ==========================================

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM users WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pengguna tidak ditemukan.");
}

// ==========================================
// 4. INFORMASI PROFIL
// ==========================================

$nama = $data['nama']
    ?? $data['nama_lengkap']
    ?? '';

$email = $data['email'] ?? '';
$bio = $data['bio'] ?? '';

// Mencari kolom foto dalam database
$nama_foto_db = '';

foreach (
    ['foto', 'foto_profil', 'avatar', 'gambar', 'profile_pic']
    as $kolom
) {
    if (!empty($data[$kolom])) {
        $nama_foto_db = $data[$kolom];
        break;
    }
}

// ==========================================
// 5. LOKASI PENYIMPANAN FOTO
// ==========================================

$folder_fisik = __DIR__ . '/auth/uploads/';
$folder_url = 'auth/uploads/';

$nama_file = '';

if (!empty($nama_foto_db)) {
    $nama_file = basename(
        str_replace('\\', '/', $nama_foto_db)
    );
}

// ==========================================
// 6. FOTO DEFAULT
// ==========================================

$foto_default = 'data:image/svg+xml,' . rawurlencode('
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 150 150">
    <circle cx="75" cy="75" r="75" fill="#d3d3d3"/>
    <circle cx="75" cy="68" r="26" fill="#ffffff"/>
    <path d="M25 140 C32 108 52 95 75 95 C98 95 118 108 125 140 Z" fill="#ffffff"/>
</svg>
');

$foto_lama = $foto_default;

if (!empty($nama_file)) {

    $lokasi_foto = $folder_fisik . $nama_file;

    if (is_file($lokasi_foto)) {

        $versi_foto = filemtime($lokasi_foto);

        $foto_lama = $folder_url .
                     rawurlencode($nama_file) .
                     '?v=' . $versi_foto;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Profil - Ruang Puan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body {
            background: #fcfaff;
            font-family: 'Segoe UI', Roboto, sans-serif;
            color: #333;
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
        }

        .logo-title {
            color: #6366f1;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 30px;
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
        }

        .menu a:hover,
        .menu .active {
            background: #f3e8ff;
            color: #7c3aed;
            font-weight: 600;
        }

        /* MAIN CONTENT */

        .main-wrapper {
            margin-left: 260px;
            padding: 40px;
        }

        .profile-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(124, 58, 237, 0.04);
            max-width: 700px;
        }

        /* FOTO PROFIL */

        .profile-avatar-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 20px auto;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f3e8ff;
            background: #d3d3d3;
        }

        .upload-btn-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #7c3aed;
            color: white;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid white;
            transition: 0.2s;
        }

        .upload-btn-badge:hover {
            background: #6d28d9;
            transform: scale(1.1);
        }

        /* FORM */

        .form-control:focus {
            border-color: #a78bfa;
            box-shadow: 0 0 0 0.25rem rgba(139, 92, 246, 0.15);
        }

        /* BUTTON */

        .btn-save {
            background: #7c3aed;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #6d28d9;
            color: white;
        }

        .btn-cancel {
            background: #f3f4f6;
            color: #4b5563;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-cancel:hover {
            background: #e5e7eb;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .sidebar {
                display: none;
            }

            .main-wrapper {
                margin-left: 0;
                padding: 20px 15px;
            }

            .profile-card {
                padding: 25px 18px;
            }

        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo-title">
            💜 Ruang Puan
        </div>

        <div class="menu">

            <!-- BERANDA -->

            <a href="dashboard.php">
                <i class="bi bi-house-door"></i>
                Beranda
            </a>

            <!-- LOGOUT -->

            <a href="auth/logout.php" class="text-danger">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-wrapper">

        <div class="container-fluid p-0">

            <!-- HEADER -->

            <div class="mb-4">

                <h3 class="fw-bold m-0">
                    Pengaturan Profil
                </h3>

                <p class="text-muted small">
                    Perbarui foto profil dan informasi pribadi kamu di sini.
                </p>

            </div>


            <!-- NOTIFIKASI BERHASIL -->

            <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>

                <div class="alert alert-success alert-dismissible fade show border-0 rounded-3"
                     role="alert"
                     style="max-width:700px; background-color:#f0fdf4; color:#166534;">

                    <i class="bi bi-check-circle-fill me-2"></i>
                    Profil berhasil diperbarui!

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            <?php endif; ?>


            <!-- FORM PROFIL -->

            <form action="proses_edit_profil.php"
                  method="POST"
                  enctype="multipart/form-data"
                  class="profile-card">


                <!-- FOTO PROFIL -->

                <div class="text-center mb-4">

                    <div class="profile-avatar-wrapper">

                        <img
                            src="<?php echo htmlspecialchars($foto_lama); ?>"
                            id="avatar-preview"
                            class="profile-avatar"
                            alt="Foto Profil"
                        >

                        <label for="foto-input"
                               class="upload-btn-badge"
                               title="Ganti foto profil">

                            <i class="bi bi-camera-fill"
                               style="font-size:14px;">
                            </i>

                        </label>

                        <input
                            type="file"
                            name="foto"
                            id="foto-input"
                            class="d-none"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                    </div>

                    <div class="text-muted" style="font-size:12px;">
                        Format: JPG, JPEG, PNG, WEBP (Maks 2MB)
                    </div>

                    <div id="file-error"
                         class="text-danger mt-2"
                         style="font-size:12px;">
                    </div>

                </div>


                <!-- NAMA LENGKAP -->

                <div class="mb-3">

                    <label class="form-label fw-semibold small">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control form-control-lg fs-6"
                        value="<?php echo htmlspecialchars($nama); ?>"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="form-label fw-semibold small">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control form-control-lg fs-6"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >

                </div>


                <!-- BIO -->

                <div class="mb-4">

                    <label class="form-label fw-semibold small">
                        Bio Singkat
                    </label>

                    <textarea
                        name="bio"
                        class="form-control form-control-lg fs-6"
                        rows="3"
                    ><?php echo htmlspecialchars($bio); ?></textarea>

                </div>


                <!-- TOMBOL -->

                <div class="d-flex gap-2 justify-content-end">

                    <a href="dashboard.php" class="btn btn-cancel">
                        Batal
                    </a>

                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-save shadow-sm">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- BOOTSTRAP JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <!-- PREVIEW FOTO -->

    <script>

        const fotoInput = document.getElementById('foto-input');

        const avatarPreview = document.getElementById('avatar-preview');

        const fileError = document.getElementById('file-error');

        fotoInput.addEventListener('change', function () {

            const file = this.files[0];

            fileError.textContent = '';

            if (!file) {
                return;
            }

            // Validasi format

            const formatDiizinkan = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!formatDiizinkan.includes(file.type)) {

                fileError.textContent =
                    'Format foto harus JPG, JPEG, PNG, atau WEBP.';

                this.value = '';

                return;
            }

            // Validasi ukuran maksimal 2MB

            if (file.size > 2 * 1024 * 1024) {

                fileError.textContent =
                    'Ukuran foto maksimal 2 MB.';

                this.value = '';

                return;
            }

            // Menampilkan preview foto baru

            const reader = new FileReader();

            reader.onload = function (e) {
                avatarPreview.src = e.target.result;
            };

            reader.readAsDataURL(file);

        });

    </script>

</body>

</html>
```