<?php
session_start();
include '../koneksi.php'; // Hubungkan ke file koneksi (pastikan jalurnya benar keluar 1 folder ke back-end utama)

// Proteksi halaman: Pastikan user sudah login dan mengakses lewat tombol submit form (POST)
if (!isset($_SESSION['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id'];
// Bersihkan input teks dari karakter berbahaya (mencegah SQL Injection & XSS)
$pesan_refleksi = mysqli_real_escape_string($koneksi, htmlspecialchars(trim($_POST['pesan_refleksi'])));
$tanggal_hari_ini = date('Y-m-d');

if (!empty($pesan_refleksi)) {
    
    // 1. Cek terlebih dahulu apakah user sudah menginput sesuatu di tabel mood_tracker hari ini
    // Diperbarui dengan ORDER BY id DESC agar selalu mendapatkan baris inputan paling terakhir milik user hari ini
    $cek_hari_ini = mysqli_query($koneksi, "SELECT id FROM mood_tracker 
                                           WHERE id_user = '$id_user' AND tanggal = '$tanggal_hari_ini' 
                                           ORDER BY id DESC LIMIT 1");
    
    if (mysqli_num_rows($cek_hari_ini) > 0) {
        // SKENARIO A: Jika hari ini SUDAH ADA data mood/jurnal, kita lakukan UPDATE pada kolom refleksi saja
        $data = mysqli_fetch_assoc($cek_hari_ini);
        $id_tracker = $data['id'];
        
        $query_save = "UPDATE mood_tracker SET refleksi = '$pesan_refleksi' WHERE id = '$id_tracker'";
    } else {
        // SKENARIO B: Jika hari ini BELUM ADA data sama sekali, kita buat baris BARU (INSERT)
        // Kita beri nilai default 'Biasa Saja' pada kolom mood agar tidak eror jika kolom mood bersifat NOT NULL
        $query_save = "INSERT INTO mood_tracker (id_user, tanggal, mood, refleksi) 
                       VALUES ('$id_user', '$tanggal_hari_ini', 'Biasa Saja', '$pesan_refleksi')";
    }

    // 2. Eksekusi query ke database
    if (mysqli_query($koneksi, $query_save)) {
        // Jika berhasil disimpan, redirect kembali ke dashboard dengan alert sukses
        header("Location: ../dashboard.php?status=success");
        exit();
    } else {
        // Jika terjadi kesalahan sistem database
        echo "Gagal menyimpan refleksi: " . mysqli_error($koneksi);
    }

} else {
    // Jika pengguna menekan tombol simpan tetapi teksnya kosong/hanya spasi
    header("Location: ../dashboard.php");
    exit();
}
?>