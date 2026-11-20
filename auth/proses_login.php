<?php
// Bersihkan session lama secara total sebelum memulai yang baru agar tidak tercampur
if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset();
    session_destroy();
}

session_start();

include '../koneksi.php'; 

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        if (password_verify($password, $row['password'])) {
            
            // 🔒 PERBAIKAN: Cek apakah akun sudah verifikasi OTP atau belum
            if (isset($row['is_verified']) && $row['is_verified'] == 0) {
                // Jika belum diverifikasi, simpan email ke session verifikasi & arahkan ke halaman OTP
                $_SESSION['verify_email'] = $row['email'];
                header("Location: verify_otp.php?pesan=belum_verifikasi");
                exit();
            }

            // Regenerasi ID Session agar cookie browser fresh untuk akun ini
            session_regenerate_id(true);

            // Simpan data session spesifik milik user yang login
            $_SESSION['id']      = $row['id'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama']    = $row['nama'];
            $_SESSION['email']   = $row['email'];
            
            header("Location: ../dashboard.php");
            exit();
        }
    }
    
    header("Location: login.php?pesan=gagal");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>