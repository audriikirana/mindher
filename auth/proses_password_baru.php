
<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: lupa_password.php");
    exit;
}

$token_id = (int)($_SESSION['reset_token_id'] ?? 0);
$verified = !empty($_SESSION['reset_verified']);

$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

if ($token_id <= 0 || !$verified) {
    header("Location: lupa_password.php");
    exit;
}

if (strlen($password) < 8) {
    header("Location: password_baru.php?status=lemah");
    exit;
}

if ($password !== $konfirmasi) {
    header("Location: password_baru.php?status=tidak_sama");
    exit;
}

// Pastikan token sudah diverifikasi dan belum digunakan.
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT user_id
     FROM password_reset_tokens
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

$user_id = (int)$token['user_id'];
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Perbarui kata sandi pengguna.
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE users SET password = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "si", $password_hash, $user_id);
$success = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$success) {
    header("Location: password_baru.php?status=gagal");
    exit;
}

// Tandai token sudah digunakan.
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE password_reset_tokens
     SET used_at = NOW()
     WHERE id = ? AND used_at IS NULL"
);

mysqli_stmt_bind_param($stmt, "i", $token_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Hapus sesi reset.
unset($_SESSION['reset_token_id'], $_SESSION['reset_verified']);

header("Location: login.php?pesan=password_berhasil");
exit;
?>
