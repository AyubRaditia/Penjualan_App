<?php
session_start();

// --- Ubah username & password sesuai keinginanmu ---
 $admin_username = "admin";
 $admin_password = "12345";
// ----------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek login
    if ($username === $admin_username && $password === $admin_password) {

        $_SESSION['admin_logged_in'] = true;

        // Redirect ke halaman dashboard (ubah dari admin.html)
        header("Location: api/admin.php");
        exit();
    } else {
        // Anda bisa menggunakan cara yang lebih modern untuk menampilkan error,
        // tapi alert JavaScript ini masih berfungsi.
        echo "<script>alert('Username atau password salah!'); window.location='login.html';</script>";
        exit();
    }
}
?>