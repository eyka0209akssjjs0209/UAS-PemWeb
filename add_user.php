<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $username     = $_POST['username'];
    $password     = md5($_POST['password']); // Menggunakan md5, sesuaikan jika databasemu pakai plain text
    $nama_lengkap = $_POST['nama_lengkap'];
    $status       = $_POST['status'];

    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Gagal: Username sudah terdaftar!'); window.location.href = 'user.php';</script>";
        exit();
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, nama_lengkap, status) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $username, $password, $nama_lengkap, $status);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('User baru berhasil ditambahkan!'); window.location.href = 'user.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah user: " . mysqli_error($conn) . "'); window.location.href = 'user.php';</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    header("Location: user.php");
    exit();
}
?>