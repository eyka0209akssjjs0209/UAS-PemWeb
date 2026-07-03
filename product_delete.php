<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_p = $_GET['id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id_p = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_p);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data produk berhasil dihapus!'); window.location.href = 'product.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus produk: " . mysqli_error($conn) . "'); window.location.href = 'product.php';</script>";
    }
    
    mysqli_stmt_close($stmt);
} else {
    header("Location: product.php");
    exit();
}
?>