<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
 
    $id_p       = $_POST['id_p']; 
    $nama_p     = $_POST['nama_p'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok       = $_POST['stok'];
    $status     = $_POST['status'];

    
    $stmt = mysqli_prepare($conn, "UPDATE products SET nama_p = ?, harga_beli = ?, harga_jual = ?, stok = ?, status = ? WHERE id_p = ?");
    
   
    mysqli_stmt_bind_param($stmt, "sddisi", $nama_p, $harga_beli, $harga_jual, $stok, $status, $id_p);

   
    if (mysqli_stmt_execute($stmt)) {
        echo "
        <script>
            alert('Data produk berhasil diperbarui!');
            window.location.href = 'product.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal memperbarui data produk: " . mysqli_error($conn) . "');
            window.location.href = 'product.php';
        </script>
        ";
    }

  
    mysqli_stmt_close($stmt);
} else {
    
    header("Location: product.php");
    exit();
}
?>