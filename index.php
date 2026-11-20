<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: auth/login.php"); // disesuaikan agar tidak over-back-folder jika posisinya di root index
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>
    Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama'] ?? 'User'); ?>
</h2>

<a href="mood/mood_tracker.php">
    Input Mood
</a>

<br><br>

<a href="jurnal/tambah_jurnal.php">
    Tulis Jurnal
</a>

<br><br>

<a href="auth/logout.php">
    Logout
</a>

</body>
</html>