<?php
session_start();
require_once "koneksi.php";


if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}


if (isset($_POST['submit'])) {
   
    $nama_p     = $_POST['nama_p'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok       = $_POST['stok'];
    $status     = $_POST['status'];

    
    $query_id = mysqli_query($conn, "SELECT MAX(id_p) AS max_id FROM products");
    $data_id  = mysqli_fetch_assoc($query_id);
    $id_baru  = $data_id['max_id'] + 1;

    
    $stmt = mysqli_prepare($conn, "INSERT INTO products (id_p, nama_p, harga_beli, harga_jual, stok, status) VALUES (?, ?, ?, ?, ?, ?)");
    
    
    mysqli_stmt_bind_param($stmt, "isddis", $id_baru, $nama_p, $harga_beli, $harga_jual, $stok, $status);

   
    if (mysqli_stmt_execute($stmt)) {
        echo "
        <script>
            alert('Data produk berhasil ditambahkan!');
            window.location.href = 'product.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal menambahkan data produk: " . mysqli_error($conn) . "');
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