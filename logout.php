<?php
// Memulai sesi
session_start();

// Hancurkan semua data sesi
 $_SESSION = array();

// Hapus cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan sesi itu sendiri
session_destroy();

// Arahkan pengguna ke halaman login
header("Location: ../index.html");
exit();
?>