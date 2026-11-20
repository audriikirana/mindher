<?php
session_start();
include '../koneksi.php';

// Jika sesi email verifikasi tidak ada, kembalikan ke halaman registrasi
if (!isset($_SESSION['verify_email'])) {
    header("Location: register.php");
    exit();
}

$email = $_SESSION['verify_email'];
$pesan_error = '';
$pesan_sukses = '';

// Proses Verifikasi OTP saat form disubmit
if (isset($_POST['verify_otp'])) {
    $input_otp = mysqli_real_escape_string($koneksi, $_POST['otp_code']);
    $now = date('Y-m-d H:i:s');

    // Cek data user berdasarkan email dan kode OTP
    $query = "SELECT * FROM users WHERE email = '$email' AND otp_code = '$input_otp'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Periksa apakah masa berlaku OTP masih aktif
        if ($user['otp_expires_at'] >= $now) {
            // Update status akun menjadi aktif (is_verified = 1) dan bersihkan kolom OTP
            $update = "UPDATE users SET is_verified = 1, otp_code = NULL, otp_expires_at = NULL WHERE email = '$email'";
            
            if (mysqli_query($koneksi, $update)) {
                unset($_SESSION['verify_email']); // Hapus session verifikasi
                unset($_SESSION['debug_otp']);    // Hapus juga session debug OTP
                header("Location: login.php?pesan=verifikasi_berhasil");
                exit();
            } else {
                $pesan_error = "Terjadi kesalahan sistem saat memverifikasi akun.";
            }
        } else {
            $pesan_error = "Kode OTP sudah kedaluwarsa. Silakan minta kode baru.";
        }
    } else {
        $pesan_error = "Kode OTP yang kamu masukkan tidak valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP — Ruang Puan</title>

    <!-- Google Fonts & Bootstrap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-purple: #8359a3;
            --hover-purple: #6d448c;
            --text-dark: #2d2636;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100vh;
            width: 100vw;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden;
            font-size: 13px;
            background-color: #1e1627;
        }

        .verify-wrapper {
            height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .left-section {
            height: 100vh;
            background-image: url('uploads_login/bagroundlogin.jpg');
            background-position: top center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
        }

        .right-section {
            height: 100vh;
            background-image: url('uploads_login/bagroundlogin.jpg');
            background-position: top center;
            background-repeat: no-repeat;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        .right-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(20, 15, 30, 0.4);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            z-index: 1;
        }

        .verify-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px 25px;
            width: 100%;
            max-width: 370px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .form-header h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0;
        }

        .otp-input {
            letter-spacing: 8px;
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            border-radius: 10px;
            border: 1px solid #dcd6e5;
            padding: 10px;
        }

        .otp-input:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(131, 89, 163, 0.15);
        }

        .btn-purple {
            background-color: var(--primary-purple);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-weight: 500;
            font-size: 0.8rem;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(131, 89, 163, 0.3);
        }

        .btn-purple:hover {
            background-color: var(--hover-purple);
            color: #ffffff;
        }

        .resend-box {
            background: rgba(131, 89, 163, 0.08);
            border: 1px dashed rgba(131, 89, 163, 0.25);
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 0.73rem;
        }

        .link-resend {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
        }

        .link-resend:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="verify-wrapper">
        <div class="container-fluid p-0 h-100">
            <div class="row g-0 h-100">

                <!-- SISI KIRI -->
                <div class="col-lg-6 col-md-6 left-section d-none d-md-block"></div>

                <!-- SISI KANAN -->
                <div class="col-lg-6 col-md-6 col-12 right-section">
                    <div class="verify-card text-center">

                        <div class="form-header mb-2">
                            <h3>Verifikasi Kode OTP 🌸</h3>
                            <p class="text-muted mt-1" style="font-size: 0.72rem; line-height: 1.4;">
                                Kami telah mengirimkan 6 digit kode OTP ke email:<br>
                                <span class="fw-semibold text-purple"><?= htmlspecialchars($email); ?></span>
                            </p>
                        </div>

                        <!-- 🌸 KOTAK UNGU UNTUK MUNCULKAN KODE OTP DI LAYAR -->
                        <?php if (isset($_SESSION['debug_otp'])): ?>
                            <div class="alert border-0 py-2 mb-3 text-center" style="background-color: #FAF5FF; border: 1px dashed #D8B4FE !important; border-radius: 10px; color: #8359a3; font-size: 0.75rem;">
                                <strong>Mode Lokal:</strong> Kode OTP kamu adalah <br>
                                <span style="font-size: 1.1rem; font-weight: bold; letter-spacing: 3px;"><?= $_SESSION['debug_otp']; ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if(!empty($pesan_error)): ?>
                            <div class="alert alert-danger border-0 small text-center mb-2 py-2" style="border-radius:8px; background-color: #fde8e8; color: #9b1c1c; font-size: 0.72rem;">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $pesan_error; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <input type="text" name="otp_code" class="form-control otp-input" maxlength="6" placeholder="------" required autocomplete="off">
                            </div>

                            <button type="submit" name="verify_otp" class="btn btn-purple mb-3">
                                Verifikasi Akun <i class="fa-solid fa-shield-check ms-1"></i>
                            </button>

                            <div class="resend-box">
                                <span class="text-muted">Tidak menerima kode? </span>
                                <a href="resend_otp.php" class="link-resend">Kirim Ulang</a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>