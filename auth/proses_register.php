<?php
session_start();
include '../koneksi.php'; 

if (isset($_POST['nama']) && isset($_POST['email']) && isset($_POST['password'])) {
    
    // Validasi checkbox persetujuan keanggotaan
    if (!isset($_POST['persetujuan'])) {
        header("Location: register.php?pesan=Kamu harus menyetujui pernyataan keanggotaan terlebih dahulu.");
        exit();
    }

    $nama        = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email       = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password    = $_POST['password'];

    // Enkripsi password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        header("Location: register.php?pesan=Email sudah terdaftar. Silakan gunakan email lain atau login.");
        exit();
    } else {
        // Generate OTP 6 Digit acak & Masa Berlaku (15 Menit ke depan)
        $otp_code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $otp_expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));
        
        // Simpan ke database (is_verified = 0)
        $query = "INSERT INTO users (nama, email, password, is_verified, otp_code, otp_expires_at) 
                  VALUES ('$nama', '$email', '$password_hashed', 0, '$otp_code', '$otp_expires_at')";
        
        if (mysqli_query($koneksi, $query)) {
            // Simpan sesi email dan kode OTP untuk ditampilkan di layar verifikasi
            $_SESSION['verify_email'] = $email;
            $_SESSION['debug_otp'] = $otp_code; 
            
            // Langsung arahkan ke halaman verifikasi OTP
            header("Location: verify_otp.php");
            exit();
        } else {
            header("Location: register.php?pesan=Gagal mendaftarkan akun: " . urlencode(mysqli_error($koneksi)));
            exit();
        }
    }
} else {
    header("Location: register.php");
    exit();
}
?>