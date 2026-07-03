<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $id_user      = $_POST['id_user'];
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $status       = $_POST['status'];

    if (empty($password)) {
      
        $stmt = mysqli_prepare($conn, "UPDATE users SET username = ?, nama_lengkap = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $username, $nama_lengkap, $status, $id_user);
    } else {
        $password_hashed = md5($password); 
        $stmt = mysqli_prepare($conn, "UPDATE users SET username = ?, password = ?, nama_lengkap = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssssi", $username, $password_hashed, $nama_lengkap, $status, $id_user);
    }

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data User berhasil diperbarui!'); window.location.href = 'user.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "'); window.location.href = 'user.php';</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    header("Location: user.php");
    exit();
}
?>