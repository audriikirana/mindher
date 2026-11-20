<?php
// Pastikan session dimulai sebelum dihancurkan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Kosongkan semua variabel session
$_SESSION = array();

// 2. Hapus cookie session jika ada (ini membuat logout jauh lebih bersih dan aman)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Hancurkan session di server
session_unset();
session_destroy();

// 4. Alihkan ke login.php yang berada di folder yang sama (auth/)
// Menggunakan "./login.php" memastikan browser mencari di folder aktif saat ini
header("Location: ./login.php?pesan=logout");
exit();
?>