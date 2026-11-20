
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang — Ruang Puan</title>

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

        .login-wrapper {
            height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease, transform 0.8s ease;
            opacity: 1;
        }

        .login-wrapper.fade-out {
            opacity: 0;
            transform: scale(1.02);
            pointer-events: none;
        }

        /* Sisi Kiri */
        .left-section {
            height: 100vh;
            background-image: url('uploads_login/bagroundlogin.jpg');
            background-position: top center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
        }

        /* Sisi Kanan */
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
            overflow: hidden;
        }

        /* Lapisan Blur */
        .right-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(20, 15, 30, 0.4);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            z-index: 1;
        }

        .login-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 36px 30px;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .form-header h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0;
        }

        .form-label {
            font-size: 0.75rem;
            color: #555;
            margin-bottom: 4px;
        }

        .form-control {
            border-radius: 8px;
            padding: 9px 12px;
            border: 1px solid #dcd6e5;
            background-color: #ffffff;
            font-size: 0.8rem;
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
            padding: 10px;
            font-weight: 500;
            font-size: 0.82rem;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(131, 89, 163, 0.3);
        }

        .btn-purple:hover {
            background-color: var(--hover-purple);
            color: #ffffff;
        }

        /* Link Lupa Kata Sandi */
        .forgot-password {
            display: block;
            text-align: right;
            color: var(--primary-purple);
            text-decoration: none;
            font-size: 0.73rem;
            font-weight: 600;
            margin-top: -5px;
            margin-bottom: 16px;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: var(--hover-purple);
            text-decoration: underline;
        }

        .bottom-link-box {
            background: rgba(131, 89, 163, 0.08);
            border: 1px dashed rgba(131, 89, 163, 0.25);
            border-radius: 10px;
            padding: 8px 12px;
            display: inline-block;
            width: 100%;
        }

        .link-register {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.78rem;
        }

        .link-register:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-wrapper" id="loginWrapper">
        <div class="container-fluid p-0 h-100">
            <div class="row g-0 h-100">

                <!-- SISI KIRI -->
                <div class="col-lg-6 col-md-6 left-section"></div>

                <!-- SISI KANAN -->
                <div class="col-lg-6 col-md-6 right-section">

                    <div class="login-card">

                        <div class="form-header text-center mb-3">
                            <h3>Selamat Datang, Puan 💜</h3>
                        </div>

                        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
                            <div class="alert alert-danger border-0 small text-center mb-3 py-1"
                                 style="border-radius:8px; background-color: #fde8e8; color: #9b1c1c; font-size: 0.75rem;">
                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                Email atau password salah!
                            </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'verifikasi_berhasil'): ?>
                            <div class="alert alert-success border-0 small text-center mb-3 py-2"
                                 style="border-radius:8px; font-size:0.75rem;">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                Email berhasil diverifikasi. Silakan login!
                            </div>
                        <?php endif; ?>

                        <form id="loginForm" action="proses_login.php" method="POST">

                            <div class="mb-2 text-start">
                                <label class="form-label fw-semibold">
                                    Alamat Email
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="nama@email.com"
                                       required>
                            </div>

                            <div class="mb-2 text-start">
                                <label class="form-label fw-semibold">
                                    Kata Sandi
                                </label>

                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Masukkan kata sandi"
                                       required>
                            </div>

                            <!-- LINK LUPA KATA SANDI -->
                            <a href="lupa_password.php" class="forgot-password">
                                Lupa Kata Sandi?
                            </a>

                            <button type="submit" class="btn btn-purple mb-3">
                                Masuk ke Ruangmu
                                <i class="fa-solid fa-arrow-right ms-1"></i>
                            </button>

                            <div class="text-center">
                                <div class="bottom-link-box">
                                    <span class="text-muted" style="font-size: 0.75rem;">
                                        Belum menjadi bagian dari Puan?
                                    </span>

                                    <a href="register.php" class="link-register">
                                        Daftar di sini
                                    </a>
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

            const form = document.getElementById("loginForm");
            const wrapper = document.getElementById("loginWrapper");

            form.addEventListener("submit", function (e) {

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
