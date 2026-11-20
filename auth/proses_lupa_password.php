
<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: lupa_password.php");
    exit;
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: lupa_password.php?status=gagal");
    exit;
}

// Bersihkan sesi reset sebelumnya.
unset($_SESSION['reset_token_id'], $_SESSION['reset_verified']);

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id, email FROM users WHERE email = ? AND is_verified = 1 LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Pesan tetap sama untuk email terdaftar maupun tidak.
if (!$user) {
    header("Location: lupa_password.php?status=kirim");
    exit;
}

$user_id = (int)$user['id'];
$otp = (string)random_int(100000, 999999);
$otp_hash = password_hash($otp, PASSWORD_DEFAULT);
$expires_at = date('Y-m-d H:i:s', time() + 300);

// Batasi satu permintaan aktif terbaru per pengguna.
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE password_reset_tokens
     SET used_at = NOW()
     WHERE user_id = ? AND used_at IS NULL"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Simpan OTP baru.
$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO password_reset_tokens
     (user_id, otp_hash, expires_at)
     VALUES (?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "iss", $user_id, $otp_hash, $expires_at);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: lupa_password.php?status=gagal");
    exit;
}

$token_id = mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt);

// Konfigurasi email.
$subject = "Kode Reset Kata Sandi - Ruang Puan Digital";

$message = "
<html>
<body style='font-family:Arial,sans-serif;color:#333;'>
    <div style='max-width:500px;margin:auto;padding:25px;border:1px solid #eee;border-radius:12px;'>
        <h2 style='color:#8359a3;'>Ruang Puan Digital 💜</h2>
        <p>Halo, Puan.</p>
        <p>Berikut adalah kode verifikasi untuk mengatur ulang kata sandi akunmu:</p>
        <h1 style='letter-spacing:8px;color:#8359a3;'>$otp</h1>
        <p>Kode berlaku selama <b>5 menit</b>.</p>
        <p>Jika kamu tidak meminta reset kata sandi, abaikan email ini.</p>
    </div>
</body>
</html>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: Ruang Puan Digital <no-reply@ruangpuan.local>\r\n";

$sent = mail($email, $subject, $message, $headers);

if (!$sent) {
    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $token_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: lupa_password.php?status=gagal");
    exit;
}

$_SESSION['reset_token_id'] = $token_id;

header("Location: verifikasi_reset.php");
exit;
?>
