
<?php
session_start();
require_once '../koneksi.php';

$token_id = (int)($_SESSION['reset_token_id'] ?? 0);

if (
    $token_id <= 0 ||
    empty($_SESSION['reset_verified'])
) {
    header("Location: lupa_password.php");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id FROM password_reset_tokens
     WHERE id = ?
     AND verified_at IS NOT NULL
     AND used_at IS NULL
     AND expires_at >= NOW()
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $token_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$token = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$token) {
    unset($_SESSION['reset_token_id'], $_SESSION['reset_verified']);
    header("Location: lupa_password.php?status=gagal");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kata Sandi Baru — Ruang Puan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #eee5f5, #d9c5e9, #f8effb);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .card-reset {
            width: 100%;
            max-width: 410px;
            padding: 35px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 12px 35px rgba(80, 50, 100, .13);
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
            background: #8359a3;
            color: white;
            font-weight: 600;
        }
        .btn-purple:hover {
            background: #6d448c;
            color: white;
        }
    </style>
</head>
<body>

<div class="card-reset">
    <div class="text-center mb-4">
        <div style="font-size:45px;">🔑</div>
        <h4 class="fw-bold mt-2">Buat Kata Sandi Baru</h4>
        <p class="text-muted small">
            OTP berhasil diverifikasi. Silakan buat kata sandi baru untuk akunmu.
        </p>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'tidak_sama'): ?>
        <div class="alert alert-danger small">
            Konfirmasi kata sandi tidak sama.
        </div>
    <?php elseif (isset($_GET['status']) && $_GET['status'] == 'lemah'): ?>
        <div class="alert alert-warning small">
            Kata sandi minimal 8 karakter.
        </div>
    <?php endif; ?>

    <form action="proses_password_baru.php" method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Kata Sandi Baru</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan kata sandi baru"
                   minlength="8"
                   autocomplete="new-password"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold small">Konfirmasi Kata Sandi</label>
            <input type="password"
                   name="konfirmasi_password"
                   class="form-control"
                   placeholder="Ulangi kata sandi baru"
                   minlength="8"
                   autocomplete="new-password"
                   required>
        </div>

        <button type="submit" class="btn btn-purple">
            Simpan Kata Sandi Baru
        </button>
    </form>
</div>

</body>
</html>
