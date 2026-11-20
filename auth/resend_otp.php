<?php
session_start();
include '../koneksi.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Pemanggilan Manual PHPMailer (Sesuai struktur folder vendor/phpmailer)
require_once __DIR__ . '/../vendor/phpmailer/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/SMTP.php';

if (!isset($_SESSION['verify_email'])) {
    header("Location: register.php");
    exit();
}

$email = $_SESSION['verify_email'];

// Ambil nama user
$query_user = mysqli_query($koneksi, "SELECT nama FROM users WHERE email = '$email'");
$data_user = mysqli_fetch_assoc($query_user);
$nama = $data_user['nama'] ?? 'Puan';

// Generate OTP Baru
$otp_code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
$otp_expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

// Update database dengan OTP baru
$update = mysqli_query($koneksi, "UPDATE users SET otp_code = '$otp_code', otp_expires_at = '$otp_expires_at' WHERE email = '$email'");

if ($update) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'email_pengirim@gmail.com'; // <-- Jangan lupa ganti dengan email Gmail kamu
        $mail->Password   = 'app_password_gmailmu';     // <-- Jangan lupa ganti dengan App Password Google
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('noreply@ruangpuandigital.id', 'Ruang Puan Digital');
        $mail->addAddress($email, $nama);

        $mail->isHTML(true);
        $mail->Subject = 'Kirim Ulang Kode OTP — Ruang Puan Digital';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; padding: 25px; background-color: #FAF5FF; border-radius: 12px; max-width: 500px; margin: auto; border: 1px solid #E9D5FF;'>
                <h2 style='color: #8359a3; margin-top: 0;'>Halo, {$nama}! 🌸</h2>
                <p style='color: #4B5563; font-size: 14px;'>Berikut adalah permintaan kode OTP baru untuk verifikasi akun Ruang Puan Digital kamu:</p>
                <div style='text-align: center; margin: 25px 0;'>
                    <span style='font-size: 32px; font-weight: bold; letter-spacing: 6px; color: #8359a3; background: #FFFFFF; padding: 12px 24px; border-radius: 8px; border: 1px dashed #D8B4FE; display: inline-block;'>{$otp_code}</span>
                </div>
                <p style='color: #6B7280; font-size: 13px;'>Kode ini berlaku selama <strong>15 menit</strong>.</p>
            </div>
        ";

        $mail->send();
        header("Location: verify_otp.php?pesan=resend_sukses");
        exit();
    } catch (Exception $e) {
        header("Location: verify_otp.php?pesan=resend_gagal");
        exit();
    }
}
?>