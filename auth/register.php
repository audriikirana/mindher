<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Ruang Puan</title>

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

        .register-wrapper {
            height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease, transform 0.8s ease;
            opacity: 1;
        }

        .register-wrapper.fade-out {
            opacity: 0;
            transform: scale(1.02);
            pointer-events: none;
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
            overflow-y: auto;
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

        .register-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 28px 24px;
            width: 100%;
            max-width: 370px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.8);
            margin: auto;
        }

        .form-header h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0;
        }

        .form-label {
            font-size: 0.73rem;
            color: #555;
            margin-bottom: 3px;
        }

        .form-control {
            border-radius: 8px;
            padding: 7px 10px;
            border: 1px solid #dcd6e5;
            background-color: #ffffff;
            font-size: 0.78rem;
        }

        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(131, 89, 163, 0.15);
        }

        .btn-purple {
            background-color: var(--primary-purple);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px;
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

        .bottom-link-box {
            background: rgba(131, 89, 163, 0.08);
            border: 1px dashed rgba(131, 89, 163, 0.25);
            border-radius: 10px;
            padding: 7px 10px;
            display: inline-block;
            width: 100%;
        }

        .link-login {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .link-login:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="register-wrapper" id="registerWrapper">
        <div class="container-fluid p-0 h-100">
            <div class="row g-0 h-100">

                <!-- SISI KIRI: Gambar Penuh Tajam -->
                <div class="col-lg-6 col-md-6 left-section d-none d-md-block"></div>

                <!-- SISI KANAN: Gambar Penuh Blur + Form Register -->
                <div class="col-lg-6 col-md-6 col-12 right-section">
                    <div class="register-card">

                        <div class="form-header text-center mb-2">
                            <h3>Bergabunglah, Puan 🌸</h3>
                            <p class="text-muted" style="font-size: 0.72rem;">Buat akun aman untuk menjelajah ruang refleksi.</p>
                        </div>

                        <!-- Menangkap Pesan Error dari Backend -->
                        <?php if(isset($_GET['pesan'])): ?>
                            <div class="alert alert-danger border-0 small text-center mb-2 py-1" style="border-radius:8px; background-color: #fde8e8; color: #9b1c1c; font-size: 0.72rem;">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> 
                                <?= htmlspecialchars($_GET['pesan']); ?>
                            </div>
                        <?php endif; ?>

                        <form id="registerForm" action="proses_register.php" method="POST">
                            <div class="mb-2 text-start">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama lengkapmu" required>
                            </div>

                            <div class="mb-2 text-start">
                                <label class="form-label fw-semibold">Alamat Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-2 text-start">
                                <label class="form-label fw-semibold">Kata Sandi</label>
                                <input type="password" name="password" class="form-control" placeholder="Buat kata sandi" required>
                            </div>

                            <!-- Poin 2: Persetujuan Keanggotaan -->
                            <div class="mb-3 text-start form-check">
                                <input type="checkbox" name="persetujuan" class="form-check-input" id="persetujuan" required style="cursor: pointer;">
                                <label class="form-check-label text-muted" for="persetujuan" style="font-size: 0.7rem; line-height: 1.3;">
                                    Saya menyetujui pernyataan keanggotaan & menjaga kerahasiaan ruang aman ini.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-purple mb-2">
                                Daftar & Kirim OTP <i class="fa-solid fa-paper-plane ms-1"></i>
                            </button>

                            <div class="text-center mt-2">
                                <div class="bottom-link-box">
                                    <span class="text-muted" style="font-size: 0.72rem;">Sudah punya akun? </span>
                                    <a href="login.php" class="link-login">Masuk di sini</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("registerForm");
            const wrapper = document.getElementById("registerWrapper");

            form.addEventListener("submit", function (e) {
                // Pastikan checkbox persetujuan tercentang sebelum animasi fade-out
                const checkbox = document.getElementById("persetujuan");
                if (!checkbox.checked) return;

                e.preventDefault();
                wrapper.classList.add("fade-out");

                setTimeout(() => {
                    form.submit();
                }, 700);
            });
        });
    </script>

</body>
</html>