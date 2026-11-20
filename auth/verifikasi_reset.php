
<?php
session_start();
require_once '../koneksi.php';

$token_id = (int)($_SESSION['reset_token_id'] ?? 0);

if ($token_id <= 0) {
    header("Location: lupa_password.php");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id FROM password_reset_tokens
     WHERE id = ? AND used_at IS NULL
     AND verified_at IS NULL AND expires_at >= NOW()
     AND attempts < 5"
);
mysqli_stmt_bind_param($stmt, "i", $token_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$token = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$token) {
    unset($_SESSION['reset_token_id']);
    header("Location: lupa_password.php?status=gagal");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP — Ruang Puan</title>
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
        .form-control {
            padding: 13px;
            text-align: center;
            letter-spacing: 8px;
            font-size: 22px;
            font-weight: 700;
        }
        a { color: #8359a3; text-decoration: none; }
    </style>
</head>
<body>

<div class="card-reset">
    <div class="text-center mb-4">
        <div style="font-size:45px;">📩</div>
        <h4 class="fw-bold mt-2">Verifikasi Kode OTP</h4>
        <p class="text-muted small">
            Masukkan kode 6 digit yang telah dikirim ke email kamu.
            Kode berlaku selama 5 menit.
        </p>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'salah'): ?>
        <div class="alert alert-danger small">
            Kode OTP salah atau sudah tidak berlaku.
        </div>
    <?php endif; ?>

    <form action="proses_verifikasi_reset.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-semibold">Kode OTP</label>
            <input type="text"
                   name="otp"
                   class="form-control"
                   maxlength="6"
                   pattern="[0-9]{6}"
                   inputmode="numeric"
                   placeholder="000000"
                   autocomplete="one-time-code"
                   required>
        </div>

        <button type="submit" class="btn btn-purple">
            Verifikasi OTP
        </button>
    </form>

    <div class="text-center mt-4 small">
        <a href="lupa_password.php">Kembali</a>
    </div>
</div>

</body>
</html>
