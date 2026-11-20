
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — Ruang Puan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #eee5f5, #d9c5e9, #f8effb);
        }
        .card-reset {
            width: 100%;
            max-width: 410px;
            padding: 35px;
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 12px 35px rgba(80, 50, 100, .13);
        }
        .icon-reset {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #f0e6f7;
            color: #8359a3;
            font-size: 27px;
        }
        .form-control {
            padding: 12px;
            border-radius: 9px;
            font-size: 14px;
        }
        .btn-purple {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 9px;
            color: white;
            background: #8359a3;
            font-weight: 600;
        }
        .btn-purple:hover {
            background: #6d448c;
            color: white;
        }
        a { color: #8359a3; text-decoration: none; }
    </style>
</head>
<body>

<div class="card-reset">
    <div class="icon-reset">🔐</div>

    <h4 class="text-center fw-bold mb-2">Lupa Kata Sandi?</h4>
    <p class="text-center text-muted small mb-4">
        Jangan khawatir, Puan. Masukkan email yang terdaftar
        untuk menerima kode verifikasi.
    </p>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'gagal'): ?>
        <div class="alert alert-danger small">
            Permintaan belum dapat diproses. Silakan coba kembali.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'kirim'): ?>
        <div class="alert alert-success small">
            Jika email terdaftar dan dapat menerima pesan, kode verifikasi akan dikirimkan.
        </div>
    <?php endif; ?>

    <form action="proses_lupa_password.php" method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Alamat Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="nama@email.com"
                   required>
        </div>

        <button type="submit" class="btn btn-purple">
            Kirim Kode Verifikasi
        </button>
    </form>

    <div class="text-center mt-4 small">
        <a href="login.php">← Kembali ke halaman login</a>
    </div>
</div>

</body>
</html>
