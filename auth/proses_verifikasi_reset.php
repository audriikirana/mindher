
<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: verifikasi_reset.php");
    exit;
}

$token_id = (int)($_SESSION['reset_token_id'] ?? 0);
$otp = trim($_POST['otp'] ?? '');

if ($token_id <= 0 || !preg_match('/^[0-9]{6}$/', $otp)) {
    header("Location: verifikasi_reset.php?status=salah");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id, otp_hash, attempts
     FROM password_reset_tokens
     WHERE id = ?
     AND used_at IS NULL
     AND verified_at IS NULL
     AND expires_at >= NOW()
     AND attempts < 5
     LIMIT 1"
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

if (!password_verify($otp, $token['otp_hash'])) {

    // Tambahkan jumlah percobaan OTP.
    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE password_reset_tokens
         SET attempts = attempts + 1
         WHERE id = ? AND verified_at IS NULL AND used_at IS NULL"
    );

    mysqli_stmt_bind_param($stmt, "i", $token_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: verifikasi_reset.php?status=salah");
    exit;
}

// OTP benar, tandai sudah terverifikasi.
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE password_reset_tokens
     SET verified_at = NOW()
     WHERE id = ?
     AND used_at IS NULL
     AND verified_at IS NULL
     AND expires_at >= NOW()
     AND attempts < 5"
);

mysqli_stmt_bind_param($stmt, "i", $token_id);
mysqli_stmt_execute($stmt);

$updated = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($updated !== 1) {
    header("Location: lupa_password.php?status=gagal");
    exit;
}

$_SESSION['reset_verified'] = true;

header("Location: password_baru.php");
exit;
?>
